<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use App\Models\PengaturanModel;
use App\Models\SuratTugas\SuratTugasModel;
use App\Models\SuratTugas\SuratTugasPegawaiModel;
use App\Models\SuratTugas\LokasiModel;
use App\Models\SuratTugas\MenimbangModel;

class SuratTugas extends BaseController
{
    protected $suratModel;
    protected $pegawaiModel;
    protected $lokasiModel;
    protected $menimbangModel;

    public function __construct()
    {
        $this->suratModel = new SuratTugasModel();
        $this->pegawaiModel = new PegawaiModel(); // Pegawai full
        $this->pegawaiRelasiModel = new SuratTugasPegawaiModel(); // Untuk insert ke surat_tugas_pegawai
        $this->lokasiModel = new LokasiModel();
        $this->menimbangModel = new MenimbangModel();
    }

    public function index()
    {
        $data['suratTugas'] = $this->suratModel->getAllWithLokasi();
        return view('surat_tugas/index', $data);
    }

    public function getPenandatanganOptions($jenis)
    {
        $pengaturan = new PengaturanModel();
        $pegawai = new PegawaiModel();

        $opsi = [];

        if ($jenis === 'ketua') {
            $mapping = [
                'Ketua' => $pengaturan->get('ketua_id'),
                'Plt Ketua' => $pengaturan->get('plt_ketua_id'),
                'Plh Ketua' => $pengaturan->get('plh_ketua_id'),
            ];
        } elseif ($jenis === 'sekretaris') {
            $mapping = [
                'Sekretaris' => $pengaturan->get('sekretaris_id'),
                'Plt Sekretaris' => $pengaturan->get('plt_sekretaris_id'),
                'Plh Sekretaris' => $pengaturan->get('plh_sekretaris_id'),
            ];
        } else {
            return $this->response->setJSON([]);
        }

        foreach ($mapping as $label => $id) {
            if ($id) {
                $pegawaiData = $pegawai->find($id);
                if ($pegawaiData) {
                    $opsi[] = [
                        'label' => $label,
                        'nama'  => $pegawaiData['nama']
                    ];
                }
            }
        }

        return $this->response->setJSON($opsi);
    }

    public function generateNomor($jenis, $opsi)
    {
        $pengaturan = new \App\Models\PengaturanSuratTugasModel();
        $suratModel = new \App\Models\SuratTugas\SuratTugasModel();

        $pengaturanData = $pengaturan->find(1);

        // Ambil kode ST berdasarkan jenis dan opsi
        $kode = '';
        if ($jenis === 'ketua') {
            if ($opsi === 'Ketua') {
                $kode = $pengaturanData['kode_st_ketua'] ?? 'ST-KETUA';
            } elseif ($opsi === 'Plt Ketua') {
                $kode = 'PLT-' . ($pengaturanData['kode_st_ketua'] ?? 'ST-KETUA');
            } elseif ($opsi === 'Plh Ketua') {
                $kode = 'PLH-' . ($pengaturanData['kode_st_ketua'] ?? 'ST-KETUA');
            }
        } elseif ($jenis === 'sekretaris') {
            if ($opsi === 'Sekretaris') {
                $kode = $pengaturanData['kode_st_sekretaris'] ?? 'ST-SEKRETARIS';
            } elseif ($opsi === 'Plt Sekretaris') {
                $kode = 'PLT-' . ($pengaturanData['kode_st_sekretaris'] ?? 'ST-SEKRETARIS');
            } elseif ($opsi === 'Plh Sekretaris') {
                $kode = 'PLH-' . ($pengaturanData['kode_st_sekretaris'] ?? 'ST-SEKRETARIS');
            }
        }

        // Bulan dan tahun
        $tampilkanBulan = $pengaturanData['tampilkan_bulan_romawi'] ?? 0;
        $bulanRomawi = $this->toRomawi((int)date('m'));
        $tahun = date('Y');

        // Cari nomor urut terakhir
        $last = $suratModel
            ->like('nomor', '/' . $kode . '/', 'both')
            ->orderBy('id', 'DESC')
            ->first();

        $nomorUrut = 1;
        if ($last && preg_match('/^(\d{1,3})\//', $last['nomor'], $match)) {
            $nomorUrut = (int)$match[1] + 1;
        }

        $nomorUrutFormatted = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);
        $format = $nomorUrutFormatted . '/' . $kode;
        if ($tampilkanBulan) {
            $format .= '/' . $bulanRomawi;
        }
        $format .= '/' . $tahun;

        return $this->response->setJSON(['format' => $format]);
    }

    private function toRomawi($bulan)
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romawi[$bulan] ?? '';
    }


    public function create()
    {
        $pengaturanModel = new \App\Models\PengaturanModel();
        $pegawaiModel = new \App\Models\PegawaiModel();

        $penandatangan = [
            'ketua' => $pegawaiModel->find($pengaturanModel->get('ketua_id')),
            'plt_ketua' => $pegawaiModel->find($pengaturanModel->get('plt_ketua_id')),
            'plh_ketua' => $pegawaiModel->find($pengaturanModel->get('plh_ketua_id')),
            'sekretaris' => $pegawaiModel->find($pengaturanModel->get('sekretaris_id')),
            'plt_sekretaris' => $pegawaiModel->find($pengaturanModel->get('plt_sekretaris')),
            'plh_sekretaris' => $pegawaiModel->find($pengaturanModel->get('plh_sekretaris_id')),
        ];

        $data['penandatangan'] = $penandatangan;

        $semuaPegawai = $this->pegawaiModel
            ->orderBy('kelompok', 'asc')
            ->orderBy('nama', 'asc')
            ->findAll();

        $pegawaiByKelompok = [];
        foreach ($semuaPegawai as $p) {
            $kelompok = strtolower($p['kelompok'] ?? 'lainnya');
            $pegawaiByKelompok[$kelompok][] = $p;
        }

        $data = [
            'pegawai' => $pegawaiByKelompok,
            'menimbang' => $this->menimbangModel->findAll()
        ];

        return view('surat_tugas/form', $data);
    }

    public function store()
    {
        $data = $this->request->getPost();

        $this->suratModel->insert([
            'nomor'               => $data['nomor'],
            'jenis_penandatangan' => $data['jenis_penandatangan'],
            'nama_penandatangan'  => $data['nama_penandatangan'],
            'tanggal_ditandatangani' => $data['tanggal_ditandatangani'],
            'tempat_ttd'          => $data['tempat_ttd'],
            'dasar'               => $data['dasar'],
            'keperluan'           => $data['keperluan'],
            'tanggal_berangkat'   => $data['tanggal_berangkat'],
            'tanggal_pulang'      => $data['tanggal_pulang']
        ]);

        $idSurat = $this->suratModel->getInsertID();
        // Simpan pegawai
        if (!empty($data['pegawai_ids'])) {
            foreach ($data['pegawai_ids'] as $pegawaiId) {
                $this->pegawaiRelasiModel->insert([
                    'surat_tugas_id' => $idSurat,    
                    'pegawai_id'     => $pegawaiId
                ]);
            }
        }

        // Simpan lokasi
        if (!empty($data['lokasi']['nama_lokasi'])) {
            $namaList   = $data['lokasi']['nama_lokasi'];
            $alamatList = $data['lokasi']['alamat_lokasi'];
            $kotaList   = $data['lokasi']['kota_lokasi'];

            foreach ($namaList as $i => $nama) {
                $this->lokasiModel->insert([
                    'surat_tugas_id' => $idSurat,
                    'nama_lokasi'    => $nama,
                    'alamat_lokasi'  => $alamatList[$i] ?? null,
                    'kota_lokasi'    => $kotaList[$i] ?? null
                ]);
            }
        }

        return redirect()->to('/surattugas')->with('success', 'Surat Tugas berhasil disimpan.');
    }
}
