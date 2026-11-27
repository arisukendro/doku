<?php

namespace Modules\WebsiteTools\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\WebsiteTools\Models\WtArticleImageModel;
use Modules\WebsiteTools\Models\WtArticleModel;

class WebsiteTools extends BaseController
{
    protected WtArticleModel $articleModel;
    protected WtArticleImageModel $imageModel;

    public function __construct()
    {
        $this->articleModel = new WtArticleModel();
        $this->imageModel = new WtArticleImageModel();
        helper(['form', 'url', 'text']);
    }

    public function index()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $q = trim((string) $this->request->getGet('q'));

        $builder = $this->articleModel
            ->select('wt_article.*, p.nama AS created_by_nama')
            ->join('pegawai AS p', 'p.id = wt_article.created_by', 'left');

        if ($q !== '') {
            $builder = $builder->like('wt_article.judul', $q);
        }

        $items = $builder
            ->orderBy('wt_article.created_at', 'DESC')
            ->findAll();

        return view('Modules\\WebsiteTools\\Views\\index', [
            'title' => 'Website Tools - Artikel',
            'q' => $q,
            'items' => $items,
        ]);
    }

    public function form($id = null)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $id = $id !== null ? (int) $id : 0;
        $isEdit = $id > 0;

        $item = null;
        $images = [];
        if ($isEdit) {
            $item = $this->articleModel->find($id);
            if (!$item) {
                return redirect()->to(site_url('website-tools'))->with('error', 'Artikel tidak ditemukan.');
            }

            $images = $this->imageModel
                ->where('article_id', $id)
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return view('Modules\\WebsiteTools\\Views\\form', [
            'title' => $isEdit ? 'Edit Artikel Website Tools' : 'Tambah Artikel Website Tools',
            'isEdit' => $isEdit,
            'item' => $item,
            'images' => $images,
        ]);
    }

    public function store()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $rules = [
            'judul' => 'required|max_length[255]',
            'isi_teks' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi judul dan isi artikel.');
        }

        $judul = trim((string) $this->request->getPost('judul'));
        $isiTeks = (string) $this->request->getPost('isi_teks');

        $this->articleModel->insert([
            'judul' => $judul,
            'isi_teks' => $isiTeks,
            'created_by' => (int) (session('pegawai_id') ?? 0) ?: null,
        ]);

        $newId = (int) $this->articleModel->getInsertID();
        if ($newId <= 0) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan artikel.');
        }

        return redirect()->to(site_url('website-tools/form/' . $newId))
            ->with('success', 'Artikel tersimpan. Anda bisa lanjut upload gambar dan sisipkan ke editor.');
    }

    public function update($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $id = (int) $id;
        $item = $this->articleModel->find($id);
        if (!$item) {
            return redirect()->to(site_url('website-tools'))->with('error', 'Artikel tidak ditemukan.');
        }

        $rules = [
            'judul' => 'required|max_length[255]',
            'isi_teks' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi judul dan isi artikel.');
        }

        $this->articleModel->update($id, [
            'judul' => trim((string) $this->request->getPost('judul')),
            'isi_teks' => (string) $this->request->getPost('isi_teks'),
        ]);

        return redirect()->back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $id = (int) $id;
        $item = $this->articleModel->find($id);
        if (!$item) {
            return redirect()->to(site_url('website-tools'))->with('error', 'Artikel tidak ditemukan.');
        }

        $images = $this->imageModel->where('article_id', $id)->findAll();
        foreach ($images as $img) {
            $this->deleteImageFileByPath((string) ($img['file_path'] ?? ''));
        }

        $this->articleModel->delete($id);

        return redirect()->to(site_url('website-tools'))->with('success', 'Artikel berhasil dihapus.');
    }

    public function uploadImage($articleId)
    {
        if (!$this->canManage()) {
            return $this->jsonError('Akses ditolak.', 403);
        }

        $articleId = (int) $articleId;
        $article = $this->articleModel->find($articleId);
        if (!$article) {
            return $this->jsonError('Artikel tidak ditemukan.', 404);
        }

        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->jsonError('File tidak valid.', 422);
        }

        $ext = strtolower((string) $file->getExtension());
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed, true)) {
            return $this->jsonError('Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.', 422);
        }

        $sizeBytes = (int) $file->getSize();
        if ($sizeBytes > 5 * 1024 * 1024) {
            return $this->jsonError('Ukuran gambar maksimal 5MB.', 422);
        }

        $year = date('Y');
        $month = date('m');
        $relativeDir = 'uploads/website-tools/' . $year . '/' . $month . '/' . $articleId;
        $targetDir = FCPATH . trim($relativeDir, '/\\');
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return $this->jsonError('Folder upload tidak dapat dibuat.', 500);
        }

        $safeBase = url_title(pathinfo((string) $file->getClientName(), PATHINFO_FILENAME), '-', true);
        if ($safeBase === '') {
            $safeBase = 'image';
        }
        try {
            $rand = bin2hex(random_bytes(3));
        } catch (\Throwable $e) {
            $rand = substr(sha1((string) microtime(true)), 0, 6);
        }
        $newName = $safeBase . '-' . date('YmdHis') . '-' . $rand . '.' . $ext;

        try {
            $file->move($targetDir, $newName);
        } catch (\Throwable $e) {
            return $this->jsonError('Upload gambar gagal disimpan.', 500);
        }

        $relativePath = $relativeDir . '/' . $newName;

        $this->imageModel->insert([
            'article_id' => $articleId,
            'file_path' => $relativePath,
            'original_name' => (string) $file->getClientName(),
            'mime_type' => (string) $file->getClientMimeType(),
            'size_bytes' => $sizeBytes > 0 ? $sizeBytes : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $imageId = (int) $this->imageModel->getInsertID();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Gambar berhasil diupload.',
            'image' => [
                'id' => $imageId,
                'url' => base_url(ltrim($relativePath, '/\\')),
                'file_path' => $relativePath,
                'original_name' => (string) $file->getClientName(),
            ],
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function deleteImage($imageId)
    {
        if (!$this->canManage()) {
            return $this->jsonError('Akses ditolak.', 403);
        }

        $imageId = (int) $imageId;
        $image = $this->imageModel->find($imageId);
        if (!$image) {
            return $this->jsonError('Gambar tidak ditemukan.', 404);
        }

        $this->deleteImageFileByPath((string) ($image['file_path'] ?? ''));
        $this->imageModel->delete($imageId);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Gambar berhasil dihapus.',
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }

    private function deleteImageFileByPath(string $relativePath): void
    {
        if ($relativePath === '') {
            return;
        }

        $fullPath = FCPATH . ltrim($relativePath, '/\\');
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    private function jsonError(string $message, int $status = 400)
    {
        return $this->response
            ->setStatusCode($status)
            ->setJSON([
                'success' => false,
                'message' => $message,
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
    }

    private function canManage(): bool
    {
        return (bool) (session('logged_in') ?? false);
    }
}
