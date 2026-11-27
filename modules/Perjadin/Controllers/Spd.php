<?php
namespace Modules\Perjadin\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Perjadin\Models\SpdModel;
use Modules\Perjadin\Models\SuratTugasModel;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;
use Modules\Perjadin\Models\PengaturanSuratTugasModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Perjadin\Models\SpdPengeluaranModel;

use Modules\Kepegawaian\Models\JabatanModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;

use TCPDF;
use CodeIgniter\Exceptions\PageNotFoundException;

class Spd extends BaseController
{
    protected $spdModel;
    protected $suratTugasModel;
    protected $pegawaiModel;
    protected $pengaturanAplikasiModel;
    protected $pengaturanSTModel;

public function __construct()
{
    $this->spdModel = new SpdModel();
    $this->suratTugasModel = new SuratTugasModel();
    $this->pegawaiModel = new PegawaiModel();
    $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
    $this->pengaturanSTModel = new PengaturanSuratTugasModel();
    $this->pengeluaranModel = new SpdPengeluaranModel();
    $this->jabatanModel = new JabatanModel();
    $this->unitKerjaModel = new UnitKerjaModel();
}

    private function canManagePerjadin(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator', 'super'], true);
    }

    private function canManageKuitansi(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator'], true);
    }

    private function denyPerjadinWrite(bool $ajax = false)
    {
        $message = 'Akses ditolak. Anda hanya memiliki hak baca pada modul Perjadin.';

        if ($ajax || $this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON(['error' => $message, 'message' => $message]);
        }

        return redirect()->to('/perjadin')->with('error', $message);
    }


    public function form($suratId, $pegawaiId)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $surat = $this->suratTugasModel->find($suratId);
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        $spd = $this->spdModel->getBySuratAndPegawai($suratId, $pegawaiId);

        $jenis_st = $surat['jenis_st']; // apbn/pilgub/pilbup
        $nomorBaru = null;

        if (!$spd) {
            $nomorBaru = $this->spdModel->generateNomor('spd', $jenis_st);
        }

        return view('Modules\SuratTugas\Views\form_spd', [
            'surat_tugas_id' => $suratId,
            'pegawai_id'     => $pegawaiId,
            'pegawai_nama'   => $pegawai['nama'],
            'keperluan'      => $surat['keperluan'],
            'spd'            => $spd,
            'nomor'          => $nomorBaru,
            'isEdit'         => $spd ? true : false,
            'jenis_st'       => $jenis_st
        ]);
    }

    public function ajaxGenerateNomor()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite(true);
        }

        helper('tanggal');

        $jenisFormulir = $this->request->getGet('jenis');
        $suratId       = $this->request->getGet('surat');

        if (!$jenisFormulir || !$suratId) {
            return $this->response->setJSON(['error' => 'Parameter tidak lengkap'])->setStatusCode(400);
        }

        $suratTugasModel =$this->suratTugasModel;
        $surat = $suratTugasModel->find($suratId);

        if (!$surat) {
            return $this->response->setJSON(['error' => 'Surat tidak ditemukan'])->setStatusCode(404);
        }

        $jenisSt = $surat['jenis_st'];

        $spdModel = $this->spdModel;
        $nomor = $spdModel->generateNomor($jenisFormulir, $jenisSt);

        return $this->response->setJSON(['nomor' => $nomor]);
    }

    public function save()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $data = $this->request->getPost();
        
        $rules = [
            'surat_tugas_id' => 'required|integer',
            'pegawai_id'     => 'required|integer',
            'tingkat_biaya'  => 'permit_empty|string',
            'jenis_formulir' => 'required|in_list[SPD,LK]',
            'kendaraan'      => 'permit_empty|string',
            'akun'           => 'permit_empty|string',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $surat = $this->suratTugasModel->find($data['surat_tugas_id']);
        if (!$surat) {
            return redirect()->back()->with('error', 'Surat tugas tidak ditemukan.');
        }

        $existing = $this->spdModel->getBySuratAndPegawai($data['surat_tugas_id'], $data['pegawai_id']);

        $insertData = [
            'surat_tugas_id' => $data['surat_tugas_id'],
            'pegawai_id'     => $data['pegawai_id'],
            'tingkat_biaya'  => $data['tingkat_biaya'],
            'jenis_formulir' => strtoupper($data['jenis_formulir']),
            'kendaraan'      => $data['kendaraan'],
            'akun'           => $data['akun'],
        ];

        // Ambil nomor_spd dari input
        $nomorInput = $data['nomor'] ?? null;

        if (!$existing) {
            $insertData['nomor_spd'] = $nomorInput ?: $this->spdModel->generateNomor(
                strtolower($data['jenis_formulir']),
                strtolower($surat['jenis_st'])
            );
            $this->spdModel->insert($insertData);
        } else {
            if ($nomorInput) {
                $insertData['nomor_spd'] = $nomorInput;
            }
            $this->spdModel->update($existing['id'], $insertData);
        }


        return redirect()->back()->with('success', 'Data SPD berhasil disimpan.');
    }

    public function delete()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $id = $this->request->getPost('spd_id');
        if (!$id) {
            return redirect()->back()->with('error', 'ID tidak valid.');
        }

        $spd = $this->spdModel->find($id);
        if (!$spd) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $this->spdModel->delete($id);
        return redirect()->back()->with('success', 'Formulir SPD berhasil dihapus.');
    }

    public function simpanPengeluaran()
    {
        if (!$this->canManageKuitansi()) {
            return $this->denyPerjadinWrite();
        }

        $data = $this->request->getPost();

        $spd = $this->spdModel->find($data['spd_id']);
        if (!$spd) {
            return redirect()->back()->with('error', 'SPD tidak ditemukan.');
        }

        $surat = $this->suratTugasModel->find($spd['surat_tugas_id']);
        $jenisSt = strtolower($surat['jenis_st']);

        $pengaturan = $this->pengaturanSTModel->find(1);

        // otomatis ambil pejabat sesuai jenis ST
        $data['ppkom_id'] = $pengaturan["ppkom_{$jenisSt}_id"] ?? null;
        $data['bendahara_id'] = $pengaturan["bendahara_{$jenisSt}_id"] ?? null;

        $existing = $this->pengeluaranModel
                        ->where('spd_id', $data['spd_id'])
                        ->first();

        if ($existing) {
            $this->pengeluaranModel->update($existing['id'], $data);
        } else {
            $this->pengeluaranModel->insert($data);
        }

        return redirect()->back()->with('success', 'Pengeluaran berhasil disimpan.');
    }


    public function getPengeluaran($spdId)
    {
        if (!$this->canManageKuitansi()) {
            return $this->denyPerjadinWrite(true);
        }

        $data = $this->pengeluaranModel
                    ->where('spd_id', $spdId)
                    ->first();

        return $this->response->setJSON($data ?? []);
    }


    public function cetakSpd($suratId, $pegawaiId)
    {
        helper(['tanggal', 'Modules\Core\Helpers\text']);

        $suratTugasModel     = $this->suratTugasModel;
        $spdModel            = $this->spdModel;
        $pengaturanSTModel   = $this->pengaturanSTModel;
        $pegawaiModel        = $this->pegawaiModel;
        $pengaturanAplikasi  = $this->pengaturanAplikasiModel;

        // Ambil surat tugas + relasi
        $surat = $suratTugasModel->getByIdWithRelations($suratId);
        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Surat tugas tidak ditemukan");
        }

        // Ambil SPD
        $spd = $spdModel->getBySuratAndPegawai($suratId, $pegawaiId);
        if (!$spd) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("SPD belum dibuat untuk pegawai ini");
        }

        // Member hanya boleh mencetak formulir atas namanya sendiri.
        if (!$this->canManagePerjadin()) {
            $sessionPegawaiId = (int) (session('pegawai_id') ?? 0);
            if ($sessionPegawaiId <= 0 || $sessionPegawaiId !== (int) $pegawaiId) {
                return $this->denyPerjadinWrite();
            }
        }

        $jenisFormulir = strtoupper($spd['jenis_formulir'] ?? 'SPD'); // SPD / LK

        // Ambil data pegawai dari daftar dalam surat
        $pegawai = null;
        foreach ($surat['pegawai'] as $p) {
            if ($p['id'] == $pegawaiId) {
                $pegawai = $p;
                break;
            }
        }
        if (!$pegawai) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pegawai tidak ditemukan dalam surat tugas");
        }

        // Ambil lokasi tujuan
        $lokasi = $surat['lokasi'] ?? [];

        // Ambil penandatangan (ketua atau sekretaris)
        $penandatangan = [
            'nama' => $surat['nama_penandatangan'] ?? '-',
            'nip'  => $surat['nip_penandatangan'] ?? '-',
        ];

        // Instansi default
        $pengaturanApp = $pengaturanAplikasi->find(1);
        $instansi = 'Komisi Pemilihan Umum '.$pengaturanApp['kabkota'] ;

        // ==============================
        // AMBIL PPKOM & SEKRETARIS
        // ==============================
        $pengaturan = $pengaturanSTModel->find(1);
        $jenisSt    = strtolower($surat['jenis_st']); // apbn / pilgub / pilbup

        // Ambil PPKOM sesuai jenis ST
        $ppkomId = $pengaturan["ppkom_{$jenisSt}_id"] ?? null;
        $ppkom   = $ppkomId ? $pegawaiModel->find($ppkomId) : ['nama' => '-', 'nip' => '-'];

        // Ambil Sekretaris dari sekretaris_id
        $sekretarisId = $pengaturan['sekretaris_id'] ?? null;
        $sekretaris   = $sekretarisId ? $pegawaiModel->find($sekretarisId) : ['nama' => '-', 'nip' => '-'];

        
        if (!empty($pegawai['nama_jabatan_fungsional'])) {
            $pegawai['jabatan_final'] = $pegawai['nama_jabatan'] . ' (' . $pegawai['nama_jabatan_fungsional'] . ')';
        } else {
            $pegawai['jabatan_final'] = $pegawai['nama_jabatan'] . ' (' . $pegawai['nama_unit'] . ')';
        }

        // ==============================
        // RENDER PDF
        // ==============================
        require_once APPPATH . 'Libraries/PDFSpd.php';
        $pdf = new \PDFSpd('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(15, 10, 10, true);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 10);
        $pdf->setCellHeightRatio(1.25);

        $jenisTtd = strtolower((string) ($this->request->getGet('ttd') ?? 'manual'));
        $ttdDigital = ($jenisTtd === 'digital');

        // Siapkan variabel untuk view
        extract([
            'pegawai'       => $pegawai,
            'spd'           => $spd,
            'lokasi'        => $lokasi,
            'penandatangan' => $penandatangan,
            'surat'         => $surat,
            'instansi'      => $instansi,
            'ppkom'         => $ppkom,
            'pengaturan'    => $pengaturan,
            'pengaturanApp' => $pengaturanApp,
            'sekretaris'    => $sekretaris,
            'ttdDigital'    => $ttdDigital,
        ]);

        // Render view HTML
        $viewFile = match ($jenisFormulir) {
            'LK'  => 'cetak_lk.php',
            default => 'cetak_spd.php',
        };

        ob_start();
        include(ROOTPATH . "modules/Perjadin/Views/{$viewFile}");
        $html = ob_get_clean();


        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, true, '');

        if (ob_get_length()) {
            ob_end_clean();
        }

        $filename = $jenisFormulir . '_' . slugify($pegawai['nama']) . '_' . str_replace('/', '-', $surat['nomor']) . '.pdf';

        $pdf->Output($filename, 'I');
        exit;
    }


    public function cetakKuitansiUm($spdId)
    {
        $tanggalCetak = $this->request->getGet('tanggal') ?? date('Y-m-d');

        // =========================
        // Ambil SPD
        // =========================
        $spd = $this->spdModel->find($spdId);
        if (!$spd) {
            throw new PageNotFoundException("SPD tidak ditemukan");
        }

        // =========================
        // Ambil Pengeluaran
        // =========================
        $pengeluaran = $this->pengeluaranModel
            ->where('spd_id', $spdId)
            ->first();

        if (!$pengeluaran || empty($pengeluaran['uang_muka'])) {
            throw new PageNotFoundException("Data Uang Muka tidak tersedia");
        }

        // =========================
        // Ambil Surat + Relasi
        // =========================
        $surat = $this->suratTugasModel
            ->getByIdWithRelations($spd['surat_tugas_id']);

        if (!$surat) {
            throw new PageNotFoundException("Surat tidak ditemukan");
        }

        // =========================
        // Ambil Pegawai Pelaksana
        // =========================
        $pegawai = $this->pegawaiModel->find($spd['pegawai_id']);

        // =========================
        // Data untuk View (SUDAH FLAT)
        // =========================
        $data = [
            // setting instansi
            'kabkota'  => app_setting('kabkota'),
            'ibukota'  => app_setting('nama_kota'),

            // SPD
            'nomor_spd'   => $spd['nomor_spd'] ?? '-',
            'tanggal_spd' => $surat['tanggal_ditandatangani'],
            'perihal_st'  => $surat['keperluan'] ?? '-',

            // Pengeluaran
            'uang_muka' => $pengeluaran['uang_muka'] ?? 0,

            // Pelaksana
            'nama_pelaksana_spd' => $pegawai['nama'] ?? '-',
            'nip_pelaksana_spd'  => $pegawai['nip'] ?? '-',

            // Tanggal Cetak
            'tanggal_kuitansi' => formatTanggalIndonesia($tanggalCetak),
        ];

        // =========================
        // TCPDF
        // =========================
        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetTitle('Kuitansi Uang Muka');
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage();

        $html = view('Modules\Perjadin\Views\cetak_kuitansi_um', $data);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Kuitansi_UM_'.$spdId.'.pdf', 'I');
        exit;
    }


    public function cetakKuitansiRampung($spdId)
    {
        if (!$this->canManageKuitansi()) {
            return $this->denyPerjadinWrite();
        }

        // helper(['tanggal', 'Modules\Core\Helpers\text']);

        $tanggalCetak = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $spd = $this->spdModel->find($spdId);
        if (!$spd) {
            throw new PageNotFoundException("SPD tidak ditemukan");
        }

        // =========================
        // Ambil Pegawai Pelaksana
        // =========================
        $pegawai = $this->pegawaiModel->find($spd['pegawai_id']);


        $pengeluaran = $this->pengeluaranModel
            ->where('spd_id', $spdId)
            ->first();

        if (!$pengeluaran) {
            throw new PageNotFoundException("Data pengeluaran tidak tersedia");
        }

        $surat = $this->suratTugasModel
            ->getByIdWithRelations($spd['surat_tugas_id']);

        // =========================
        // Pengaturan pejabat
        // =========================
        $pengaturan = $this->pengaturanSTModel->find(1);
        $jenisSt = strtolower($surat['jenis_st']);

        $bendaharaId = $pengaturan["bendahara_{$jenisSt}_id"] ?? null;
        $ppkomId     = $pengaturan["ppkom_{$jenisSt}_id"] ?? null;

        $bendahara = $bendaharaId ? $this->pegawaiModel->find($bendaharaId) : null;
        $ppkom     = $ppkomId ? $this->pegawaiModel->find($ppkomId) : null;

        // =========================
        // Data untuk view (FLAT)
        // =========================
        $data = [
            // setting instansi
            'kabkota'  => app_setting('kabkota'),
            'ibukota'  => app_setting('nama_kota'),

            // SPD
            'nomor_spd'   => $spd['nomor_spd'],
            'tanggal_spd' => $surat['tanggal_ditandatangani'],
            'perihal_st'  => $surat['keperluan'],

              // Pelaksana
            'nama_pelaksana_spd' => $pegawai['nama'] ?? '-',
            'nip_pelaksana_spd'  => $pegawai['nip'] ?? '-',

            // pengeluaran
            'uang_harian'       => $pengeluaran['uang_harian'] ?? 0,
            'ket_uang_harian'   => $pengeluaran['ket_uang_harian'] ?? '',
            'uang_tiket'        => $pengeluaran['uang_tiket'] ?? 0,
            'ket_uang_tiket'    => $pengeluaran['ket_uang_tiket'] ?? '',
            'uang_transport'    => $pengeluaran['uang_transport'] ?? 0,
            'ket_uang_transport'=> $pengeluaran['ket_uang_transport'] ?? '',
            'uang_penginapan'   => $pengeluaran['uang_penginapan'] ?? 0,
            'ket_uang_penginapan'=> $pengeluaran['ket_uang_penginapan'] ?? '',
            'uang_lain'         => $pengeluaran['uang_lain'] ?? 0,
            'ket_uang_lain'     => $pengeluaran['ket_uang_lain'] ?? '',
            'uang_muka'         => $pengeluaran['uang_muka'] ?? 0,

            // pejabat
            'bendahara'      => $bendahara['nama'] ?? '-',
            'nip_bendahara'  => $bendahara['nip'] ?? '-',
            'ppkom'          => $ppkom['nama'] ?? '-',
            'nip_ppkom'      => $ppkom['nip'] ?? '-',

            // tanggal cetak
            'tanggal_kuitansi' => formatTanggalIndonesia($tanggalCetak),
        ];

        // =========================
        // TCPDF
        // =========================
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage();

        $html = view('Modules\Perjadin\Views\cetak_kuitansi_rampung', $data);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Kuitansi_Rampung_'.$spdId.'.pdf', 'I');
        exit;
    }



}
