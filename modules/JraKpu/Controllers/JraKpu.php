<?php

namespace Modules\JraKpu\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\JraKpu\Models\JraKpuModel;

class JraKpu extends BaseController
{
    protected JraKpuModel $jraKpuModel;

    public function __construct()
    {
        $this->jraKpuModel = new JraKpuModel();
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $kodeLevel1 = trim((string) $this->request->getGet('kode_level_1'));
        $nasibAkhir = trim((string) $this->request->getGet('nasib_akhir'));

        $builder = $this->jraKpuModel;

        if ($q !== '') {
            $builder->groupStart()
                ->like('kode_level_1', $q)
                ->orLike('kode_level_2', $q)
                ->orLike('kode_level_3', $q)
                ->orLike('kode_level_4', $q)
                ->orLike('uraian', $q)
                ->orLike('retensi_aktif', $q)
                ->orLike('retensi_inaktif', $q)
                ->orLike('nasib_akhir', $q)
                ->groupEnd();
        }

        if ($kodeLevel1 !== '') {
            $builder->where('kode_level_1', $kodeLevel1);
        }

        if ($nasibAkhir !== '') {
            $builder->like('nasib_akhir', $nasibAkhir);
        }

        $data['title'] = 'Data JRA KPU';
        $data['jra'] = $builder
            ->orderBy('id', 'ASC')
            ->paginate(20, 'jra');
        $data['pager'] = $this->jraKpuModel->pager;
        $data['q'] = $q;
        $data['kode_level_1'] = $kodeLevel1;
        $data['nasib_akhir'] = $nasibAkhir;

        return view('Modules\JraKpu\Views\index', $data);
    }

    public function store()
    {
        $id = (int) ($this->request->getPost('id') ?? 0);

        $data = [
            'kode_level_1' => $this->normalizeInput($this->request->getPost('kode_level_1')),
            'kode_level_2' => $this->normalizeInput($this->request->getPost('kode_level_2')),
            'kode_level_3' => $this->normalizeInput($this->request->getPost('kode_level_3')),
            'kode_level_4' => $this->normalizeInput($this->request->getPost('kode_level_4')),
            'uraian' => $this->normalizeInput($this->request->getPost('uraian')),
            'retensi_aktif' => $this->normalizeInput($this->request->getPost('retensi_aktif')),
            'retensi_inaktif' => $this->normalizeInput($this->request->getPost('retensi_inaktif')),
            'nasib_akhir' => $this->normalizeInput($this->request->getPost('nasib_akhir')),
            'sumber' => $this->normalizeInput($this->request->getPost('sumber')) ?: 'Peraturan KPU No 17 Tahun 2023',
        ];

        if (($data['kode_level_1'] === null || $data['kode_level_1'] === '') && ($data['uraian'] === null || $data['uraian'] === '')) {
            return redirect()->back()->withInput()->with('error', 'Isi minimal Kode Level 1 atau Uraian.');
        }

        if ($id > 0) {
            $this->jraKpuModel->update($id, $data);
            return redirect()->back()->with('success', 'Data JRA KPU berhasil diperbarui.');
        }

        $this->jraKpuModel->insert($data);
        return redirect()->back()->with('success', 'Data JRA KPU berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $this->jraKpuModel->delete((int) $id);
        return redirect()->back()->with('success', 'Data JRA KPU berhasil dihapus.');
    }

    private function normalizeInput($value): ?string
    {
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }
}
