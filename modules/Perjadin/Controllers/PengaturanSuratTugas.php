<?php
namespace Modules\Perjadin\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Perjadin\Models\PengaturanSuratTugasModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class PengaturanSuratTugas extends BaseController
{
    private function canManagePerjadin(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator', 'super'], true);
    }

    private function denyPerjadinWrite()
    {
        return redirect()->to('/perjadin')->with('error', 'Akses ditolak. Anda hanya memiliki hak baca pada modul Perjadin.');
    }

    public function index()
    {
        $model = new PengaturanSuratTugasModel();

        $pegawaiModel = new PegawaiModel();

        $data = [
            'title'              => 'Pengaturan Surat Tugas Perjadin',
            'pengaturan'         => $model->find(1),
            'pegawai_komisioner' => $pegawaiModel
                ->select('pegawai.*')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.kelompok', 'komisioner')
                ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll(),
            'pegawai_sekretariat'=> $pegawaiModel
                ->select('pegawai.*')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.kelompok', 'sekretariat')
                ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll()
        ];

        return view('Modules\Perjadin\Views\pengaturan', $data);
    }

    public function simpan()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $model = new PengaturanSuratTugasModel();
        $data = $this->request->getPost();

        $id = 1;
        $data['id'] = $id;

        // Tangani checkbox jika tidak dicentang (default ke 0)
        $data['kode_bulan_apbn']       = isset($data['kode_bulan_apbn']) ? 1 : 0;
        $data['kode_bulan_pilgub']     = isset($data['kode_bulan_pilgub']) ? 1 : 0;
        $data['kode_bulan_pilbup']     = isset($data['kode_bulan_pilbup']) ? 1 : 0;
        $data['kode_bulan_spd_apbn']   = isset($data['kode_bulan_spd_apbn']) ? 1 : 0;
        $data['kode_bulan_spd_pilgub'] = isset($data['kode_bulan_spd_pilgub']) ? 1 : 0;
        $data['kode_bulan_spd_pilbup'] = isset($data['kode_bulan_spd_pilbup']) ? 1 : 0;
        $data['kode_bulan_lk_apbn']    = isset($data['kode_bulan_lk_apbn']) ? 1 : 0;
        $data['kode_bulan_lk_pilgub']  = isset($data['kode_bulan_lk_pilgub']) ? 1 : 0;
        $data['kode_bulan_lk_pilbup']  = isset($data['kode_bulan_lk_pilbup']) ? 1 : 0;

        $existing = $model->find($id);

        if ($existing) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/pengaturan-surattugas')->with('success', 'Pengaturan berhasil disimpan.');
    }


}
