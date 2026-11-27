<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\UnitKerjaModel;

class UnitKerja extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new UnitKerjaModel();
    }

    public function index()
    {
        $kelompok = $this->request->getGet('kelompok');

        $builder = $this->model;
        if ($kelompok) {
            $builder->where('kelompok', $kelompok);
        }

        $data['unitKerja'] = $builder
            ->orderBy('nama', 'ASC')
            ->paginate(10, 'unitKerja');

        $data['pager'] = $this->model->pager;
        $data['kelompok'] = $kelompok;

        return view('Modules\Kepegawaian\Views\unit_kerja', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');

        $data = [
            'nama'       => $this->request->getPost('nama'),
            'singkatan'  => $this->request->getPost('singkatan') ?: null,
            'jenis'      => $this->request->getPost('jenis'),
            'kelompok'   => $this->request->getPost('kelompok'),
        ];

        if ($id) {
            $this->model->update($id, $data);
            return redirect()->back()->with('success', 'Unit kerja berhasil diperbarui.');
        } else {
            $this->model->insert($data);
            return redirect()->back()->with('success', 'Unit kerja berhasil ditambahkan.');
        }
    }

    public function delete($id)
    {
        $unit = $this->model->find($id);
        if (!$unit) {
            return redirect()->back()->with('error', 'Unit kerja tidak ditemukan.');
        }

        $pegawaiTerkait = $this->getPegawaiTerkait((int) $id);

        if (!empty($pegawaiTerkait)) {
            $namaPegawai = array_map(static fn(array $row): string => (string) ($row['nama'] ?? '-'), $pegawaiTerkait);
            $preview = array_slice($namaPegawai, 0, 12);
            $lebih = max(count($namaPegawai) - count($preview), 0);
            $detailNama = implode(', ', $preview) . ($lebih > 0 ? " dan {$lebih} pegawai lainnya" : '');

            return redirect()->back()->with(
                'error',
                'Unit kerja {' . ($unit['nama'] ?? '-') . '} tidak dapat dihapus karena masih dipakai oleh '
                . count($namaPegawai) . ' pegawai: ' . $detailNama . '.'
            );
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'Unit kerja berhasil dihapus.');
    }

    public function relasi(int $id)
    {
        $unit = $this->model->find($id);
        if (!$unit) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unit kerja tidak ditemukan.',
            ]);
        }

        $pegawaiTerkait = $this->getPegawaiTerkait($id);
        $namaPegawai = array_map(static fn(array $row): string => (string) ($row['nama'] ?? '-'), $pegawaiTerkait);

        return $this->response->setJSON([
            'status' => 'ok',
            'can_delete' => empty($namaPegawai),
            'unit_nama' => (string) ($unit['nama'] ?? '-'),
            'jumlah_pegawai' => count($namaPegawai),
            'pegawai' => $namaPegawai,
        ]);
    }

    private function getPegawaiTerkait(int $unitId): array
    {
        $db = \Config\Database::connect();

        return $db->table('pegawai')
            ->select('nama')
            ->where('unit_id', $unitId)
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
    }
}
