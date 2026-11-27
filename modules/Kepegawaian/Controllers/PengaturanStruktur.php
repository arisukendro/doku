<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\{
    PengaturanStrukturModel,
    PegawaiJabatanPltModel,
    PegawaiTunjanganModel,
    PegawaiTunjanganRiwayatModel,
    PegawaiModel,
    JabatanModel,
    UnitKerjaModel
};
use Modules\Kepegawaian\Services\CutiService;

class PengaturanStruktur extends BaseController
{
    protected $strukturModel;
    protected $pltModel;
    protected $jabatanModel;
    protected $unitKerjaModel;

    public function __construct()
    {
        $this->strukturModel  = new PengaturanStrukturModel();
        $this->pltModel       = new PegawaiJabatanPltModel();
        $this->jabatanModel   = new JabatanModel();
        $this->unitKerjaModel = new UnitKerjaModel();
    }

    public function index()
    {
        $db = db_connect();

        $jabatan = $this->jabatanModel
            ->orderBy('urutan', 'ASC')
            ->orderBy('nama', 'ASC')
            ->findAll();

        $unitKerja = $this->unitKerjaModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        // ===== FILTER =====
        $jabatanId = $this->request->getGet('jabatan_id');

        $builder = $this->strukturModel
            ->select('pengaturan_struktur.*,
                    jb.nama AS nama_jabatan,
                    ub.nama AS nama_unit,
                    ja.nama AS nama_atasan_jabatan,
                    ua.nama AS nama_atasan_unit')
            ->join('jabatan jb', 'jb.id = pengaturan_struktur.jabatan_id')
            ->join('unit_kerja ub', 'ub.id = pengaturan_struktur.unit_kerja_id')
            ->join('jabatan ja', 'ja.id = pengaturan_struktur.atasan_jabatan_id')
            ->join('unit_kerja ua', 'ua.id = pengaturan_struktur.atasan_unit_kerja_id')
            ->orderBy('jb.urutan', 'ASC');

        if (!empty($jabatanId)) {
            $builder->where('pengaturan_struktur.jabatan_id', $jabatanId);
        }

        $list = $builder->paginate(10); // 10 data per halaman

        // ===== DATA PEGAWAI AKTIF (UNTUK PILIHAN PLT) =====
        $pegawaiAktif = (new PegawaiModel())
            ->select('pegawai.id, pegawai.nama, pegawai.nip, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        // ===== DAFTAR PLT / PLH & DETEKSI POSISI KOSONG =====
        $hasPltTable  = $db->tableExists('pegawai_jabatan_plt');
        $pltList      = [];
        $posisiKosong = [];

        if ($hasPltTable) {
            $pltList = $db->table('pegawai_jabatan_plt plt')
                ->select('
                    plt.*,
                    p.nama AS nama_pegawai,
                    p.nip AS nip_pegawai,
                    jd.nama AS jabatan_definitif,
                    ud.singkatan AS unit_definitif,
                    j.nama AS nama_jabatan,
                    u.nama AS nama_unit,
                    u.singkatan AS singkatan_unit
                ')
                ->join('pegawai p', 'p.id = plt.pegawai_id', 'left')
                ->join('jabatan jd', 'jd.id = p.jabatan_id', 'left')
                ->join('unit_kerja ud', 'ud.id = p.unit_id', 'left')
                ->join('jabatan j', 'j.id = plt.jabatan_id', 'left')
                ->join('unit_kerja u', 'u.id = plt.unit_kerja_id', 'left')
                ->orderBy('plt.is_aktif', 'DESC')
                ->orderBy('plt.tanggal_mulai', 'DESC')
                ->orderBy('plt.id', 'DESC')
                ->get()
                ->getResultArray();

            foreach ($pltList as &$pltRow) {
                $pltRow['pending_cuti_count'] = 0;
                if ((int) ($pltRow['is_aktif'] ?? 0) === 1) {
                    $pltRow['pending_cuti_count'] = $this->countPendingCutiBawahanPosisi(
                        (int) $pltRow['jabatan_id'],
                        (int) $pltRow['unit_kerja_id'],
                        (int) $pltRow['pegawai_id']
                    );
                }
            }
            unset($pltRow);
        }

        // Deteksi posisi atasan di pengaturan_struktur yang tidak punya pejabat definitif maupun Plt aktif
        $atasanPosisiRows = $db->table('pengaturan_struktur ps')
            ->select('
                ps.atasan_jabatan_id AS jabatan_id,
                ps.atasan_unit_kerja_id AS unit_kerja_id,
                j.nama AS nama_jabatan,
                j.kelompok,
                u.nama AS nama_unit,
                u.singkatan AS singkatan_unit
            ')
            ->join('jabatan j', 'j.id = ps.atasan_jabatan_id')
            ->join('unit_kerja u', 'u.id = ps.atasan_unit_kerja_id')
            ->groupBy('ps.atasan_jabatan_id, ps.atasan_unit_kerja_id, j.nama, j.kelompok, u.nama, u.singkatan')
            ->orderBy('j.urutan', 'ASC')
            ->get()
            ->getResultArray();

        $today = date('Y-m-d');
        foreach ($atasanPosisiRows as $pos) {
            $jId = (int) $pos['jabatan_id'];
            $uId = (int) $pos['unit_kerja_id'];

            $defCount = $db->table('pegawai')
                ->where('jabatan_id', $jId)
                ->where('unit_id', $uId)
                ->where('status', 'aktif')
                ->countAllResults();

            if ($defCount > 0) {
                continue;
            }

            $pltAktif = $hasPltTable ? $this->pltModel->getPltAktifPosisi($jId, $uId, $today) : null;
            if ($pltAktif !== null) {
                continue;
            }

            $pos['pending_cuti_count'] = $this->countPendingCutiBawahanPosisi($jId, $uId, 0);
            $posisiKosong[] = $pos;
        }

        return view('Modules\Kepegawaian\Views\pengaturan_struktur\index', [
            'list'            => $list,
            'pager'           => $this->strukturModel->pager,
            'jabatan'         => $jabatan,
            'unitKerja'       => $unitKerja,
            'pegawaiAktif'    => $pegawaiAktif,
            'hasPltTable'     => $hasPltTable,
            'pltList'         => $pltList,
            'posisiKosong'    => $posisiKosong,
            'kelasJabatanMap' => PegawaiTunjanganModel::KELAS_JABATAN_MAP,
            'filter'          => [
                'jabatan_id' => $jabatanId,
            ],
        ]);
    }

    public function save()
    {
        $data = [
            'jabatan_id'           => $this->request->getPost('jabatan_id'),
            'unit_kerja_id'        => $this->request->getPost('unit_kerja_id'),
            'atasan_jabatan_id'    => $this->request->getPost('atasan_jabatan_id'),
            'atasan_unit_kerja_id' => $this->request->getPost('atasan_unit_kerja_id'),
        ];

        foreach ($data as $v) {
            if (empty($v)) {
                return redirect()->back()
                    ->with('error', 'Semua field wajib diisi');
            }
        }

        $jabatan = $this->jabatanModel->find($data['jabatan_id']);
        $atasan  = $this->jabatanModel->find($data['atasan_jabatan_id']);

        if (!$jabatan || !$atasan) {
            return redirect()->back()->with('error', 'Jabatan tidak valid');
        }

        $exists = $this->strukturModel
            ->where('jabatan_id', $data['jabatan_id'])
            ->where('unit_kerja_id', $data['unit_kerja_id'])
            ->first();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Struktur untuk kombinasi ini sudah ada');
        }

        $this->strukturModel->insert($data);

        return redirect()->back()
            ->with('success', 'Pengaturan struktur disimpan');
    }

    public function delete($id)
    {
        $this->strukturModel->delete($id);
        return redirect()->back()
            ->with('success', 'Data dihapus');
    }

    /**
     * Tetapkan pejabat sementara (Plt./Plh.) untuk posisi jabatan & unit kerja yang kosong.
     */
    public function savePlt()
    {
        $db = db_connect();
        if (!$db->tableExists('pegawai_jabatan_plt')) {
            return redirect()->back()->with('error', 'Tabel pegawai_jabatan_plt belum tersedia di database.');
        }

        $pegawaiId      = (int) $this->request->getPost('pegawai_id');
        $jabatanId      = (int) $this->request->getPost('jabatan_id');
        $unitKerjaId    = (int) $this->request->getPost('unit_kerja_id');
        $jenis          = (string) ($this->request->getPost('jenis') ?: 'Plt');
        $jenis          = in_array($jenis, ['Plt', 'Plh'], true) ? $jenis : 'Plt';
        $tanggalMulai   = trim((string) $this->request->getPost('tanggal_mulai')) ?: date('Y-m-d');
        $tanggalSelesai = trim((string) $this->request->getPost('tanggal_selesai')) ?: null;
        $noSk           = trim((string) $this->request->getPost('no_sk')) ?: null;
        $keterangan     = trim((string) $this->request->getPost('keterangan')) ?: null;

        if ($pegawaiId < 1 || $jabatanId < 1 || $unitKerjaId < 1) {
            return redirect()->back()->with('error', 'Pegawai, Jabatan, dan Unit Kerja wajib dipilih.');
        }

        if ($tanggalSelesai !== null && $tanggalSelesai < $tanggalMulai) {
            return redirect()->back()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        }

        $pegawai = (new PegawaiModel())->find($pegawaiId);
        $jabatan = $this->jabatanModel->find($jabatanId);
        $unit    = $this->unitKerjaModel->find($unitKerjaId);

        if (!$pegawai || ($pegawai['status'] ?? '') !== 'aktif') {
            return redirect()->back()->with('error', 'Pegawai yang ditunjuk tidak ditemukan atau tidak aktif.');
        }

        if (!$jabatan || !$unit) {
            return redirect()->back()->with('error', 'Jabatan atau unit kerja tidak valid.');
        }

        // Nonaktifkan penugasan Plt/Plh aktif sebelumnya pada posisi yang sama
        $prevActive = $this->pltModel
            ->where('jabatan_id', $jabatanId)
            ->where('unit_kerja_id', $unitKerjaId)
            ->where('is_aktif', 1)
            ->findAll();

        $prevEndDate = date('Y-m-d', strtotime($tanggalMulai . ' -1 day'));
        foreach ($prevActive as $prev) {
            $updatePrev = ['is_aktif' => 0];
            if (empty($prev['tanggal_selesai']) && $prev['tanggal_mulai'] < $tanggalMulai) {
                $updatePrev['tanggal_selesai'] = $prevEndDate;
            }
            $this->pltModel->update($prev['id'], $updatePrev);
        }

        // Simpan penugasan Plt/Plh baru
        $this->pltModel->insert([
            'pegawai_id'      => $pegawaiId,
            'jabatan_id'      => $jabatanId,
            'unit_kerja_id'   => $unitKerjaId,
            'jenis'           => $jenis,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'no_sk'           => $noSk,
            'keterangan'      => $keterangan,
            'is_aktif'        => 1,
            'created_by'      => (int) (session('pegawai_id') ?? 0) ?: null,
        ]);

        $labelJabatan = PegawaiJabatanPltModel::formatLabelJabatan(
            $jenis,
            (string) $jabatan['nama'],
            $unit['singkatan'] ?? null,
            $unit['nama'] ?? null
        );

        $messages = ["Penugasan {$labelJabatan} atas nama {$pegawai['nama']} berhasil disimpan."];

        // Alihkan cuti menunggu bila dicentang
        if ($this->request->getPost('alihkan_cuti')) {
            $jumlahDialihkan = (new CutiService())->alihkanApprovalMenunggu(
                $jabatanId,
                $unitKerjaId,
                $pegawaiId,
                $labelJabatan
            );
            if ($jumlahDialihkan > 0) {
                $messages[] = "{$jumlahDialihkan} pengajuan cuti menunggu berhasil dialihkan ke {$pegawai['nama']}.";
            }
        }

        // Sinkronkan flag Tukin Plt bila dicentang
        if ($this->request->getPost('sync_tukin_plt')) {
            $pltTipe  = (string) ($this->request->getPost('plt_tipe') ?: 'diatas');
            $pltKelas = (int) ($this->request->getPost('plt_kelas_jabatan') ?: 9);
            $synced   = $this->syncTukinPltFlag(
                $pegawaiId,
                true,
                $pltTipe,
                $pltKelas,
                $tanggalMulai,
                $noSk,
                $keterangan ?: $labelJabatan
            );
            if ($synced) {
                $messages[] = "Flag is_plt pada Data Tunjangan Pegawai ikut diaktifkan (Tipe: {$pltTipe}, Kelas {$pltKelas}).";
            } else {
                $messages[] = "Catatan: Master tunjangan pegawai belum diisi, silakan lengkapi di menu Data Tunjangan Pegawai.";
            }
        }

        return redirect()->back()->with('success', implode(' ', $messages));
    }

    /**
     * Nonaktifkan penugasan Plt/Plh dan cabut flag Tukin Plt bila tidak ada rangkap Plt lain.
     */
    public function nonaktifkanPlt(int $pltId)
    {
        $plt = $this->pltModel->find($pltId);
        if (!$plt) {
            return redirect()->back()->with('error', 'Data Plt tidak ditemukan.');
        }

        $tanggalSelesai = date('Y-m-d');
        $this->pltModel->update($pltId, [
            'is_aktif'        => 0,
            'tanggal_selesai' => $plt['tanggal_selesai'] ?: $tanggalSelesai,
        ]);

        $msg = 'Penugasan Plt/Plh telah dinonaktifkan.';

        $pegawaiId = (int) $plt['pegawai_id'];
        $stillHasPlt = !empty($this->pltModel->getPosisiPltPegawai($pegawaiId));
        if (!$stillHasPlt) {
            $tmtCabut = date('Y-m-d', strtotime(($plt['tanggal_selesai'] ?: $tanggalSelesai) . ' +1 day'));
            $cabut = $this->syncTukinPltFlag(
                $pegawaiId,
                false,
                'none',
                null,
                $tmtCabut,
                null,
                'Berakhir penugasan Plt/Plh'
            );
            if ($cabut) {
                $msg .= ' Flag is_plt pada Data Tunjangan Pegawai telah dicabut.';
            }
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Alihkan secara manual seluruh pengajuan cuti level 1 yang masih menunggu ke Plt aktif.
     */
    public function alihkanCutiPlt(int $pltId)
    {
        $plt = $this->pltModel->find($pltId);
        if (!$plt || (int) ($plt['is_aktif'] ?? 0) !== 1) {
            return redirect()->back()->with('error', 'Penugasan Plt tidak aktif atau tidak ditemukan.');
        }

        $jabatan = $this->jabatanModel->find((int) $plt['jabatan_id']);
        $unit    = $this->unitKerjaModel->find((int) $plt['unit_kerja_id']);
        $label   = PegawaiJabatanPltModel::formatLabelJabatan(
            (string) ($plt['jenis'] ?? 'Plt'),
            (string) ($jabatan['nama'] ?? ''),
            $unit['singkatan'] ?? null,
            $unit['nama'] ?? null
        );

        $count = (new CutiService())->alihkanApprovalMenunggu(
            (int) $plt['jabatan_id'],
            (int) $plt['unit_kerja_id'],
            (int) $plt['pegawai_id'],
            $label
        );

        if ($count === 0) {
            return redirect()->back()->with('success', 'Tidak ada pengajuan cuti menunggu yang perlu dialihkan.');
        }

        return redirect()->back()->with('success', "{$count} pengajuan cuti menunggu berhasil dialihkan ke pejabat Plt aktif.");
    }

    /**
     * Hitung jumlah cuti level 1 berstatus 'menunggu' untuk bawahan di bawah posisi tertentu
     * yang approver_id-nya belum mengarah ke pejabat aktif sekarang.
     */
    private function countPendingCutiBawahanPosisi(int $jabatanId, int $unitKerjaId, int $excludeApproverId): int
    {
        $db = db_connect();
        $relasiRows = $db->table('pengaturan_struktur')
            ->select('jabatan_id, unit_kerja_id')
            ->where('atasan_jabatan_id', $jabatanId)
            ->where('atasan_unit_kerja_id', $unitKerjaId)
            ->get()
            ->getResultArray();

        if (empty($relasiRows)) {
            return 0;
        }

        $bawahanIds = [];
        foreach ($relasiRows as $rel) {
            $pegRows = $db->table('pegawai')
                ->select('id')
                ->where('jabatan_id', (int) $rel['jabatan_id'])
                ->where('unit_id', (int) $rel['unit_kerja_id'])
                ->get()
                ->getResultArray();

            foreach ($pegRows as $pr) {
                $pid = (int) $pr['id'];
                if ($pid > 0 && $pid !== $excludeApproverId) {
                    $bawahanIds[] = $pid;
                }
            }
        }

        $bawahanIds = array_values(array_unique($bawahanIds));
        if (empty($bawahanIds)) {
            return 0;
        }

        $builder = $db->table('cuti_approval ca')
            ->join('riwayat_cuti rc', 'rc.id = ca.cuti_id')
            ->where('ca.level', 1)
            ->where('ca.status', 'menunggu')
            ->whereIn('rc.pegawai_id', $bawahanIds)
            ->whereIn('rc.status', ['diajukan', 'perubahan']);

        if ($excludeApproverId > 0) {
            $builder->where('ca.approver_id !=', $excludeApproverId);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Sinkronkan flag is_plt pada pegawai_tunjangan dan pegawai_tunjangan_riwayat.
     */
    private function syncTukinPltFlag(
        int $pegawaiId,
        bool $isPlt,
        string $pltTipe,
        ?int $pltKelasJabatan,
        string $tmtMulai,
        ?string $noSk,
        ?string $keterangan
    ): bool {
        $db = db_connect();
        if (!$db->fieldExists('is_plt', 'pegawai_tunjangan')) {
            return false;
        }

        $tunjanganModel = new PegawaiTunjanganModel();
        $tunjangan = $tunjanganModel->where('pegawai_id', $pegawaiId)->first();
        if (!$tunjangan) {
            return false;
        }

        $pltFlag = $isPlt ? 1 : 0;
        $pltTipeVal = $isPlt && in_array($pltTipe, ['setingkat', 'diatas', 'dibawah'], true) ? $pltTipe : 'none';
        $pltKelasVal = $isPlt ? $pltKelasJabatan : null;

        $tunjanganModel->update($tunjangan['id'], [
            'is_plt'            => $pltFlag,
            'plt_tipe'          => $pltTipeVal,
            'plt_kelas_jabatan' => $pltKelasVal,
        ]);

        if (!$db->tableExists('pegawai_tunjangan_riwayat')) {
            return true;
        }

        $riwayatModel = new PegawaiTunjanganRiwayatModel();

        // Tutup riwayat aktif lama yang TMT-nya lebih awal
        $riwayatLama = $riwayatModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tmt_selesai IS NULL', null, false)
            ->where('tmt_mulai <', $tmtMulai)
            ->findAll();

        $tmtSelesaiLama = date('Y-m-d', strtotime($tmtMulai . ' -1 day'));
        foreach ($riwayatLama as $rLama) {
            $riwayatModel->update($rLama['id'], [
                'tmt_selesai' => $tmtSelesaiLama,
                'is_aktif'    => 0,
            ]);
        }

        $riwayatSama = $riwayatModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tmt_mulai', $tmtMulai)
            ->first();

        $payloadRiwayat = [
            'kelas_jabatan'        => (int) $tunjangan['kelas_jabatan'],
            'pokok_tukin'          => (int) $tunjangan['pokok_tukin'],
            'tunjangan_prestasi'   => (int) $tunjangan['tunjangan_prestasi'],
            'uang_makan_perhari'   => (int) $tunjangan['uang_makan_perhari'],
            'pajak_persen'         => (float) ($tunjangan['pajak_persen'] ?? 0),
            'is_plt'               => $pltFlag,
            'plt_tipe'             => $pltTipeVal,
            'plt_kelas_jabatan'    => $pltKelasVal,
            'status_tugas_belajar' => (string) ($tunjangan['status_tugas_belajar'] ?? 'none'),
            'no_sk'                => $noSk,
            'keterangan'           => $keterangan,
            'is_aktif'             => 1,
        ];

        if ($riwayatSama) {
            $riwayatModel->update($riwayatSama['id'], $payloadRiwayat);
        } else {
            $payloadRiwayat['pegawai_id']  = $pegawaiId;
            $payloadRiwayat['tmt_mulai']   = $tmtMulai;
            $payloadRiwayat['tmt_selesai'] = null;
            $riwayatModel->insert($payloadRiwayat);
        }

        return true;
    }
}
