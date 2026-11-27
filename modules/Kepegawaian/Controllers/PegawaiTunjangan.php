<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\PegawaiTunjanganModel;
use Modules\Kepegawaian\Models\PegawaiTunjanganRiwayatModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class PegawaiTunjangan extends BaseController
{
    protected $tunjanganModel;
    protected $riwayatModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->tunjanganModel = new PegawaiTunjanganModel();
        $this->riwayatModel   = new PegawaiTunjanganRiwayatModel();
        $this->pegawaiModel   = new PegawaiModel();
    }

    public function index()
    {
        $pegawaiId = $this->request->getGet('pegawai_id');
        $nama      = trim($this->request->getGet('nama'));

        $builder = $this->tunjanganModel
            ->select('pegawai_tunjangan.*, pegawai.nama, unit_kerja.nama AS unit_kerja')
            ->join('pegawai', 'pegawai.id = pegawai_tunjangan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif');

        // ======================
        // FILTER: PEGAWAI ID
        // ======================
        if ($pegawaiId) {
            $builder->where('pegawai_tunjangan.pegawai_id', $pegawaiId);
        }

        // ======================
        // FILTER: NAMA PEGAWAI
        // ======================
        if ($nama !== '') {
            $builder->like('pegawai.nama', $nama);
        }

        // ======================
        // LIST PEGAWAI DROPDOWN
        // ======================
        $pegawaiList = $this->pegawaiModel
            ->select('
                pegawai.id,
                pegawai.nama,
                jabatan.nama AS nama_jabatan,
                unit_kerja.singkatan AS unit_kerja
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->where('pegawai.kelompok', 'sekretariat')
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $data['pegawaiList'] = $pegawaiList;

        // ======================
        // DATA TUNJANGAN
        // ======================
        $data['tunjangan'] = $builder
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->paginate(10, 'tunjangan');

        $data['pager']      = $this->tunjanganModel->pager;
        $data['pegawaiId']  = $pegawaiId;
        $data['filterNama'] = $nama;
        $data['title']      = 'Tunjangan Pegawai';
        $data['kelasJabatanMap'] = PegawaiTunjanganModel::KELAS_JABATAN_MAP;

        return view('Modules\Kepegawaian\Views\pegawai\pegawai_tunjangan', $data);
    }

    public function store()
    {
        $id        = $this->request->getPost('id');
        $pegawaiId = (int) $this->request->getPost('pegawai_id');

        $isPlt = (int) ($this->request->getPost('is_plt') ? 1 : 0);
        $pltTipe = $isPlt ? (string) ($this->request->getPost('plt_tipe') ?: 'none') : 'none';
        $pltKelasJabatan = ($isPlt && $this->request->getPost('plt_kelas_jabatan'))
            ? (int) $this->request->getPost('plt_kelas_jabatan')
            : null;
        $statusTugasBelajar = (string) ($this->request->getPost('status_tugas_belajar') ?: 'none');

        $pokokTukin = (int) $this->request->getPost('pokok_tukin');
        // Pastikan tunjangan prestasi terisi 50% dari pokok jika kosong
        $tunjanganPrestasi = (int) ($this->request->getPost('tunjangan_prestasi') ?: round($pokokTukin * 0.5));

        $data = [
            'pegawai_id'          => $pegawaiId,
            'kelas_jabatan'       => (int) $this->request->getPost('kelas_jabatan'),
            'pokok_tukin'         => $pokokTukin,
            'tunjangan_prestasi'  => $tunjanganPrestasi,
            'uang_makan_perhari'  => (int) $this->request->getPost('uang_makan_perhari'),
            'pajak_persen'        => (float) $this->request->getPost('pajak_persen'),
            'is_plt'              => $isPlt,
            'plt_tipe'            => $pltTipe,
            'plt_kelas_jabatan'   => $pltKelasJabatan,
            'status_tugas_belajar'=> $statusTugasBelajar,
        ];

        if (empty($data['pegawai_id']) || empty($data['kelas_jabatan'])) {
            return redirect()->back()->withInput()->with('error', 'Pegawai dan kelas jabatan wajib diisi.');
        }

        $tmtMulai   = $this->request->getPost('tmt_mulai') ?: date('Y-m-01');
        $noSk       = trim((string) $this->request->getPost('no_sk')) ?: null;
        $keterangan = trim((string) $this->request->getPost('keterangan')) ?: null;

        // 1. Simpan atau perbarui data master aktif
        if ($id) {
            $this->tunjanganModel->update($id, $data);
        } else {
            $existing = $this->tunjanganModel->where('pegawai_id', $pegawaiId)->first();
            if ($existing) {
                $this->tunjanganModel->update($existing['id'], $data);
            } else {
                $this->tunjanganModel->insert($data);
            }
        }

        // 2. Kelola riwayat TMT
        // Tutup riwayat aktif lama yang TMT-nya lebih awal dari TMT baru
        $riwayatAktifLama = $this->riwayatModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tmt_selesai IS NULL', null, false)
            ->where('tmt_mulai <', $tmtMulai)
            ->findAll();

        $tmtSelesaiLama = date('Y-m-d', strtotime($tmtMulai . ' -1 day'));
        foreach ($riwayatAktifLama as $rLama) {
            $this->riwayatModel->update($rLama['id'], [
                'tmt_selesai' => $tmtSelesaiLama,
                'is_aktif'    => 0,
            ]);
        }

        // Cek apakah riwayat dengan TMT mulai yang sama sudah ada untuk pegawai ini
        $riwayatSama = $this->riwayatModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tmt_mulai', $tmtMulai)
            ->first();

        if ($riwayatSama) {
            $this->riwayatModel->update($riwayatSama['id'], [
                'kelas_jabatan'       => $data['kelas_jabatan'],
                'pokok_tukin'         => $data['pokok_tukin'],
                'tunjangan_prestasi'  => $data['tunjangan_prestasi'],
                'uang_makan_perhari'  => $data['uang_makan_perhari'],
                'pajak_persen'        => $data['pajak_persen'],
                'is_plt'              => $isPlt,
                'plt_tipe'            => $pltTipe,
                'plt_kelas_jabatan'   => $pltKelasJabatan,
                'status_tugas_belajar'=> $statusTugasBelajar,
                'no_sk'               => $noSk ?? $riwayatSama['no_sk'],
                'keterangan'          => $keterangan ?? $riwayatSama['keterangan'],
                'is_aktif'            => 1,
            ]);
        } else {
            $this->riwayatModel->insert([
                'pegawai_id'          => $pegawaiId,
                'tmt_mulai'           => $tmtMulai,
                'tmt_selesai'         => null,
                'kelas_jabatan'       => $data['kelas_jabatan'],
                'pokok_tukin'         => $data['pokok_tukin'],
                'tunjangan_prestasi'  => $data['tunjangan_prestasi'],
                'uang_makan_perhari'  => $data['uang_makan_perhari'],
                'pajak_persen'        => $data['pajak_persen'],
                'is_plt'              => $isPlt,
                'plt_tipe'            => $pltTipe,
                'plt_kelas_jabatan'   => $pltKelasJabatan,
                'status_tugas_belajar'=> $statusTugasBelajar,
                'no_sk'               => $noSk,
                'keterangan'          => $keterangan,
                'is_aktif'            => 1,
            ]);
        }

        return redirect()->back()->with('success', 'Data tunjangan dan riwayat TMT berhasil disimpan.');
    }

    public function delete($id)
    {
        $this->tunjanganModel->delete($id);
        return redirect()->back()->with('success', 'Tunjangan berhasil dihapus.');
    }

    /**
     * Endpoint JSON untuk mengambil riwayat tunjangan pegawai
     */
    public function riwayat(int $pegawaiId)
    {
        $riwayat = $this->riwayatModel
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('tmt_mulai', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $riwayat,
        ]);
    }

    /**
     * Hapus satu entri riwayat tunjangan
     */
    public function deleteRiwayat(int $riwayatId)
    {
        $this->riwayatModel->delete($riwayatId);
        return redirect()->back()->with('success', 'Riwayat tunjangan berhasil dihapus.');
    }
}
