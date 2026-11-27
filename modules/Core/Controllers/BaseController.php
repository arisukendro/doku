<?php

namespace Modules\Core\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Modules\Notifikasi\Services\NotifikasiService;
use Modules\SuratMasuk\Models\SuratMasukModel;
use Modules\SuratKeluar\Models\SuratKeluarModel;
use Modules\AgendaKegiatan\Models\AgendaKegiatanModel;
use Modules\ProdukHukum\Models\ProdukHukumModel;
use Modules\Arsip\Models\ArsipGudangModel;
use Modules\Perjadin\Models\SuratTugasModel;
use Modules\DaftarInformasi\Models\DipItemModel;
use Modules\DaftarInformasi\Models\DipPermohonanInformasiModel;


abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = [];
    protected $session;
    protected $notifikasiService;
    protected $notifs = [];
    protected $jumlahNotifBaru = 0;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        //autoload helper
        helper(['tanggal', 'filesystem', 'Modules\Core\Helpers\text', 'tandatangan','Modules\Core\Helpers\terbilang',]);

        parent::initController($request, $response, $logger);

        // Load session dan library notifikasi
        $this->session = \Config\Services::session();
        $this->notifikasiService = new NotifikasiService();

        // Jika pegawai login, ambil notifikasi dan inject ke semua view
        if ($this->session->has('pegawai_id')) {
            $pegawaiId = $this->session->get('pegawai_id');

            $this->notifs = $this->notifikasiService->getUnreadByPegawai($pegawaiId, 5, 7);

            $this->jumlahNotifBaru = array_reduce(
                $this->notifs,
                fn($n, $x) => $n + (empty($x['read_at']) ? 1 : 0),
                0
            );

            // Inject variabel ke seluruh view agar bisa diakses di navbar, dll
            $renderer = service('renderer');
            $renderer->setVar('notifs', $this->notifs);
            $renderer->setVar('jumlahNotifBaru', $this->jumlahNotifBaru);

            $newWindowStart = $this->getHomeNewWindowStart();
            $newWindowDate = substr($newWindowStart, 0, 10);

            $suratMasukNewCount = (int) (new SuratMasukModel())
                ->where('tanggal_diterima >=', $newWindowDate)
                ->countAllResults();

            $suratKeluarNewCount = (int) (new SuratKeluarModel())
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();

            $kegiatanNewCount = (int) (new AgendaKegiatanModel())
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();

            $produkHukumNewCount = (int) (new ProdukHukumModel())
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();

            $arsipNewCount = (int) (new ArsipGudangModel())
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();

            $perjadinNewCount = (int) (new SuratTugasModel())
                ->where('tanggal_ditandatangani >=', $newWindowDate)
                ->countAllResults();

            $daftarInformasiNewCount = (int) (new DipItemModel())
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();

            $permohonanInformasiNewCount = (int) (new DipPermohonanInformasiModel())
                ->where('status', 'diajukan')
                ->countAllResults();

            $renderer->setVar('suratMasukNewCount', $suratMasukNewCount);
            $renderer->setVar('suratKeluarNewCount', $suratKeluarNewCount);
            $renderer->setVar('kegiatanNewCount', $kegiatanNewCount);
            $renderer->setVar('produkHukumNewCount', $produkHukumNewCount);
            $renderer->setVar('arsipNewCount', $arsipNewCount);
            $renderer->setVar('perjadinNewCount', $perjadinNewCount);
            $renderer->setVar('daftarInformasiNewCount', $daftarInformasiNewCount);
            $renderer->setVar('permohonanInformasiNewCount', $permohonanInformasiNewCount);

            // Backward compatibility untuk view lama yang masih cek boolean "HasNew".
            $renderer->setVar('suratMasukHasNew', $suratMasukNewCount > 0);
            $renderer->setVar('suratKeluarHasNew', $suratKeluarNewCount > 0);
            $renderer->setVar('kegiatanHasNew', $kegiatanNewCount > 0);
            $renderer->setVar('produkHukumHasNew', $produkHukumNewCount > 0);
            $renderer->setVar('arsipHasNew', $arsipNewCount > 0);
            $renderer->setVar('perjadinHasNew', $perjadinNewCount > 0);
            $renderer->setVar('daftarInformasiHasNew', $daftarInformasiNewCount > 0);
            $renderer->setVar('permohonanInformasiHasNew', $permohonanInformasiNewCount > 0);
        }
    }

    private function getHomeNewWindowStart(): string
    {
        $now = new \DateTime('now');
        $dayOfWeek = (int) $now->format('N');

        if ($dayOfWeek === 1) {
            return (clone $now)->modify('-2 days')->setTime(0, 0, 0)->format('Y-m-d H:i:s');
        }

        return (clone $now)->setTime(0, 0, 0)->format('Y-m-d H:i:s');
    }
}
