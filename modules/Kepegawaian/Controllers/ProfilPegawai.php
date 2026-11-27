<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\BerkasPegawaiModel;
use Modules\Kepegawaian\Models\DivisiKomisionerModel;
use Modules\Kepegawaian\Models\SubbagianSekretariatModel;
use Modules\Kepegawaian\Models\JabatanKomisionerModel;
use Modules\Kepegawaian\Models\JabatanSekretariatModel;
use Modules\Kepegawaian\Models\RiwayatSkModel;
use Modules\Kepegawaian\Models\RiwayatCutiModel;
use Modules\Kepegawaian\Models\RiwayatPendidikanModel;
use Modules\Kepegawaian\Models\RiwayatPelatihanModel;

class ProfilPegawai extends BaseController
{
    protected $pegawaiModel;
    protected $berkasModel;
    protected $divisiKomisionerModel;
    protected $subbagianModel;
    protected $jabatanKomisionerModel;
    protected $jabatanSekretariatModel;
    protected $riwayatSkModel;
    protected $riwayatCutiModel;
    protected $riwayatPendidikanModel;
    protected $riwayatPelatihanModel;

    public function __construct()
    {
        $this->pegawaiModel            = new PegawaiModel();
        $this->berkasModel             = new BerkasPegawaiModel();
        $this->divisiKomisionerModel   = new DivisiKomisionerModel();
        $this->subbagianModel          = new SubbagianSekretariatModel();
        $this->jabatanKomisionerModel  = new JabatanKomisionerModel();
        $this->jabatanSekretariatModel = new JabatanSekretariatModel();
        $this->riwayatSkModel          = new RiwayatSkModel();
        $this->riwayatCutiModel        = new RiwayatCutiModel();
        $this->riwayatPendidikanModel  = new RiwayatPendidikanModel();
        $this->riwayatPelatihanModel   = new RiwayatPelatihanModel();

        helper(['form', 'url']);
    }

    public function index()
    {
        $session = session();
        $pegawaiId = $session->get('pegawai_id');

        if (!$pegawaiId) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Pegawai tidak terhubung dengan akun ini.');
        }

        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        $berkas = $this->berkasModel
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $jabatanNama = '-';
        $divisiNama  = '-';

        if ($pegawai['kelompok'] === 'komisioner') {
            $jabatan = $this->jabatanKomisionerModel->find($pegawai['jabatan_id']);
            $divisi  = $this->divisiKomisionerModel->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        } elseif ($pegawai['kelompok'] === 'sekretariat') {
            $jabatan = $this->jabatanSekretariatModel->find($pegawai['jabatan_id']);
            $divisi  = $this->subbagianModel->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        }

        $data = [
            'title'               => 'Profil Pegawai',
            'pegawai'             => $pegawai,
            'berkas'              => $berkas,
            'jabatan_nama'        => $jabatanNama,
            'divisi_nama'         => $divisiNama,
            'riwayat_sk'          => $this->riwayatSkModel->where('pegawai_id', $pegawaiId)->orderBy('tanggal_sk', 'DESC')->findAll(),
            'riwayat_pendidikan'  => $this->riwayatPendidikanModel->where('pegawai_id', $pegawaiId)->orderBy('tahun_lulus', 'DESC')->findAll(),
            'riwayat_cuti'        => $this->riwayatCutiModel->where('pegawai_id', $pegawaiId)->orderBy('created_at', 'DESC')->findAll(),
            'riwayat_pelatihan'   => $this->riwayatPelatihanModel->where('pegawai_id', $pegawaiId)->orderBy('tahun', 'DESC')->findAll(),
        ];

        return view('Modules\Kepegawaian\Views\profilpegawai\profil', $data);
    }

    public function upload()
    {
        $session = session();
        $pegawaiId = $session->get('pegawai_id');
        if (!$pegawaiId) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Pegawai tidak terhubung dengan akun ini.');
        }

        $file = $this->request->getFile('file');
        $nama = $this->request->getPost('nama');
        $jenis = $this->request->getPost('jenis_berkas');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaBaru = $file->getRandomName();
            $file->move('uploads/berkas_pegawai', $namaBaru);

            $this->berkasModel->insert([
                'pegawai_id'   => $pegawaiId,
                'nama'         => $nama,
                'jenis_berkas' => $jenis,
                'file'         => $namaBaru,
                'path'         => 'uploads/berkas_pegawai/' . $namaBaru,
            ]);

            return redirect()->back()->with('success', 'Berkas berhasil diupload.');
        }

        return redirect()->back()->with('error', 'Upload gagal.');
    }

    public function deleteBerkas($id)
    {
        $session = session();
        $pegawaiId = $session->get('pegawai_id');
        if (!$pegawaiId) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Pegawai tidak terhubung dengan akun ini.');
        }

        $berkas = $this->berkasModel->find($id);
        if (!$berkas || $berkas['pegawai_id'] != $pegawaiId) {
            return redirect()->back()->with('error', 'Berkas tidak ditemukan atau bukan milik Anda.');
        }

        if (is_file($berkas['path'])) {
            unlink($berkas['path']);
        }

        $this->berkasModel->delete($id);
        return redirect()->back()->with('success', 'Berkas berhasil dihapus.');
    }
}
