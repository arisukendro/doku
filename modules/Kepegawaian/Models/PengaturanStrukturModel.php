<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PengaturanStrukturModel extends Model
{
    protected $table = 'pengaturan_struktur';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'jabatan_id',
        'unit_kerja_id',
        'atasan_jabatan_id',
        'atasan_unit_kerja_id',
    ];

    protected $useTimestamps = false;

    /**
     * Ambil ID atasan langsung pegawai (definitif aktif atau Plt/Plh aktif).
     * Return NULL jika tidak punya atasan (pimpinan tertinggi di scope aplikasi).
     */
    public function getAtasanPegawai(int $pegawaiId): ?int
    {
        $detail = $this->getAtasanPegawaiDetail($pegawaiId);
        return $detail['pegawai_id'] ?? null;
    }

    /**
     * Ambil detail atasan langsung pegawai beserta status Plt/Plh dan label jabatannya.
     * Jika posisi atasan kosong (tidak ada pejabat definitif aktif), otomatis mencari Plt/Plh aktif.
     * Jika Plt yang menjabat adalah pemohon sendiri, otomatis eskalasi ke atasan di atas posisi Plt tersebut.
     */
    public function getAtasanPegawaiDetail(int $pegawaiId, ?string $tanggal = null): ?array
    {
        $db = db_connect();
        $tanggal = $tanggal ?: date('Y-m-d');

        $pegawai = $db->table('pegawai')
            ->select('id, jabatan_id, unit_id, kelompok, status')
            ->where('id', $pegawaiId)
            ->get()
            ->getRowArray();

        if (!$pegawai || empty($pegawai['jabatan_id']) || empty($pegawai['unit_id'])) {
            return null;
        }

        $pltModel = new PegawaiJabatanPltModel();
        $currentJabatanId = (int) $pegawai['jabatan_id'];
        $currentUnitId    = (int) $pegawai['unit_id'];
        $visited          = [];

        // Maksimal 6 langkah eskalasi untuk mencegah loop tak berujung
        for ($step = 0; $step < 6; $step++) {
            $nodeKey = $currentJabatanId . '-' . $currentUnitId;
            if (isset($visited[$nodeKey])) {
                return null;
            }
            $visited[$nodeKey] = true;

            $struktur = $db->table('pengaturan_struktur')
                ->where('jabatan_id', $currentJabatanId)
                ->where('unit_kerja_id', $currentUnitId)
                ->get()
                ->getRowArray();

            if (!$struktur || empty($struktur['atasan_jabatan_id']) || empty($struktur['atasan_unit_kerja_id'])) {
                return null;
            }

            $targetJabatanId = (int) $struktur['atasan_jabatan_id'];
            $targetUnitId    = (int) $struktur['atasan_unit_kerja_id'];

            // 1. Cari pejabat definitif yang aktif
            $atasanDefinitif = $db->table('pegawai p')
                ->select('p.id, j.nama AS nama_jabatan, u.singkatan AS singkatan_unit, u.nama AS nama_unit')
                ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
                ->join('unit_kerja u', 'u.id = p.unit_id', 'left')
                ->where('p.jabatan_id', $targetJabatanId)
                ->where('p.unit_id', $targetUnitId)
                ->where('p.status', 'aktif')
                ->orderBy('p.id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($atasanDefinitif) {
                $atasanId = (int) $atasanDefinitif['id'];
                if ($atasanId === $pegawaiId) {
                    // Self-loop (misal Sekretaris -> Sekretaris)
                    $currentJabatanId = $targetJabatanId;
                    $currentUnitId    = $targetUnitId;
                    continue;
                }

                return [
                    'pegawai_id'    => $atasanId,
                    'is_plt'        => false,
                    'jenis_plt'     => null,
                    'jabatan_id'    => $targetJabatanId,
                    'unit_kerja_id' => $targetUnitId,
                    'jabatan_label' => (string) ($atasanDefinitif['nama_jabatan'] ?? ''),
                ];
            }

            // 2. Jika definitif kosong, cari Plt/Plh aktif untuk posisi tersebut
            $plt = $pltModel->getPltAktifPosisi($targetJabatanId, $targetUnitId, $tanggal);
            if ($plt) {
                $pltPegawaiId = (int) $plt['pegawai_id'];
                if ($pltPegawaiId === $pegawaiId) {
                    // Pemohon adalah Plt. di posisi atasan unitnya sendiri -> eskalasi ke atasan dari jabatan Plt. tersebut
                    $currentJabatanId = $targetJabatanId;
                    $currentUnitId    = $targetUnitId;
                    continue;
                }

                return [
                    'pegawai_id'    => $pltPegawaiId,
                    'is_plt'        => true,
                    'jenis_plt'     => (string) ($plt['jenis'] ?? 'Plt'),
                    'jabatan_id'    => $targetJabatanId,
                    'unit_kerja_id' => $targetUnitId,
                    'jabatan_label' => PegawaiJabatanPltModel::formatLabelJabatan(
                        (string) ($plt['jenis'] ?? 'Plt'),
                        (string) ($plt['nama_jabatan'] ?? ''),
                        $plt['singkatan_unit'] ?? null,
                        $plt['nama_unit'] ?? null
                    ),
                ];
            }

            return null;
        }

        return null;
    }

    /**
     * Ambil seluruh posisi yang diduduki pegawai (jabatan definitif + seluruh Plt/Plh aktif).
     */
    public function getAllPosisiPegawai(int $pegawaiId, ?string $tanggal = null): array
    {
        if ($pegawaiId < 1) {
            return [];
        }

        $db = db_connect();
        $tanggal = $tanggal ?: date('Y-m-d');
        $positions = [];

        $definitif = $db->table('pegawai p')
            ->select('
                p.jabatan_id,
                p.unit_id AS unit_kerja_id,
                j.nama AS nama_jabatan,
                j.level AS level_jabatan,
                j.urutan AS urutan_jabatan,
                u.nama AS nama_unit,
                u.singkatan AS singkatan_unit
            ')
            ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
            ->join('unit_kerja u', 'u.id = p.unit_id', 'left')
            ->where('p.id', $pegawaiId)
            ->where('p.status', 'aktif')
            ->get()
            ->getRowArray();

        if ($definitif && !empty($definitif['jabatan_id']) && !empty($definitif['unit_kerja_id'])) {
            $positions[] = [
                'jabatan_id'     => (int) $definitif['jabatan_id'],
                'unit_kerja_id'  => (int) $definitif['unit_kerja_id'],
                'nama_jabatan'   => (string) ($definitif['nama_jabatan'] ?? ''),
                'level_jabatan'  => $definitif['level_jabatan'] ?? null,
                'urutan_jabatan' => isset($definitif['urutan_jabatan']) ? (int) $definitif['urutan_jabatan'] : null,
                'nama_unit'      => (string) ($definitif['nama_unit'] ?? ''),
                'singkatan_unit' => (string) ($definitif['singkatan_unit'] ?? ''),
                'is_plt'         => false,
                'jenis_plt'      => null,
            ];
        }

        $pltList = (new PegawaiJabatanPltModel())->getPosisiPltPegawai($pegawaiId, $tanggal);
        foreach ($pltList as $plt) {
            $positions[] = [
                'jabatan_id'     => (int) $plt['jabatan_id'],
                'unit_kerja_id'  => (int) $plt['unit_kerja_id'],
                'nama_jabatan'   => (string) ($plt['nama_jabatan'] ?? ''),
                'level_jabatan'  => $plt['level_jabatan'] ?? null,
                'urutan_jabatan' => isset($plt['urutan_jabatan']) ? (int) $plt['urutan_jabatan'] : null,
                'nama_unit'      => (string) ($plt['nama_unit'] ?? ''),
                'singkatan_unit' => (string) ($plt['singkatan_unit'] ?? ''),
                'is_plt'         => true,
                'jenis_plt'      => (string) ($plt['jenis'] ?? 'Plt'),
            ];
        }

        return $positions;
    }

    /**
     * Ambil seluruh ID pegawai bawahan dari posisi definitif maupun posisi Plt/Plh aktif.
     */
    public function getBawahanPegawaiIds(int $pegawaiId, ?string $tanggal = null): array
    {
        $positions = $this->getAllPosisiPegawai($pegawaiId, $tanggal);
        if (empty($positions)) {
            return [];
        }

        $db = db_connect();
        $visited = [];
        $queue = [];
        $bawahanPegawaiIds = [];

        foreach ($positions as $pos) {
            $queue[] = [
                'jabatan_id' => (int) $pos['jabatan_id'],
                'unit_id'    => (int) $pos['unit_kerja_id'],
            ];
        }

        while (!empty($queue)) {
            $node = array_shift($queue);
            $rows = $db->table('pengaturan_struktur')
                ->select('jabatan_id, unit_kerja_id')
                ->where('atasan_jabatan_id', $node['jabatan_id'])
                ->where('atasan_unit_kerja_id', $node['unit_id'])
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $jabatanId = (int) $row['jabatan_id'];
                $unitId    = (int) $row['unit_kerja_id'];
                $key       = $jabatanId . '-' . $unitId;

                if (isset($visited[$key])) {
                    continue;
                }

                $visited[$key] = true;
                $queue[] = [
                    'jabatan_id' => $jabatanId,
                    'unit_id'    => $unitId,
                ];

                $pegawaiRows = $db->table('pegawai')
                    ->select('id')
                    ->where('jabatan_id', $jabatanId)
                    ->where('unit_id', $unitId)
                    ->where('status', 'aktif')
                    ->get()
                    ->getResultArray();

                foreach ($pegawaiRows as $pegawaiRow) {
                    $bawahanId = (int) $pegawaiRow['id'];
                    if ($bawahanId > 0 && $bawahanId !== $pegawaiId) {
                        $bawahanPegawaiIds[] = $bawahanId;
                    }
                }
            }
        }

        return array_values(array_unique($bawahanPegawaiIds));
    }

    /**
     * Ambil level jabatan efektif tertinggi (memperhitungkan posisi Plt/Plh aktif).
     */
    public function getEffectiveJabatanLevel(int $pegawaiId, ?string $tanggal = null): ?string
    {
        $positions = $this->getAllPosisiPegawai($pegawaiId, $tanggal);
        if (empty($positions)) {
            return null;
        }

        $priority = [
            'pelaksana'          => 1,
            'fungsional'         => 2,
            'pejabat_struktural' => 3,
            'pimpinan'           => 4,
        ];

        $bestLevel = null;
        $bestScore = 0;

        foreach ($positions as $pos) {
            $lvl = (string) ($pos['level_jabatan'] ?? '');
            $score = $priority[$lvl] ?? 0;
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestLevel = $lvl;
            }
        }

        return $bestLevel;
    }

    /**
     * Ambil nilai urutan jabatan terkecil (hierarki tertinggi) antara jabatan definitif dan Plt aktif.
     */
    public function getMinJabatanUrutan(int $pegawaiId, ?string $tanggal = null): ?int
    {
        $positions = $this->getAllPosisiPegawai($pegawaiId, $tanggal);
        $minUrutan = null;

        foreach ($positions as $pos) {
            if ($pos['urutan_jabatan'] === null) {
                continue;
            }
            $u = (int) $pos['urutan_jabatan'];
            if ($minUrutan === null || $u < $minUrutan) {
                $minUrutan = $u;
            }
        }

        return $minUrutan;
    }

    /**
     * Cek apakah pegawai memegang jabatan atasan/pejabat pada pengaturan struktur.
     */
    public function isPejabatPegawai(int $pegawaiId): bool
    {
        if ($pegawaiId < 1) {
            return false;
        }

        $positions = $this->getAllPosisiPegawai($pegawaiId);
        if (empty($positions)) {
            return false;
        }

        $db = db_connect();
        foreach ($positions as $pos) {
            $exists = $db->table('pengaturan_struktur')
                ->where('atasan_jabatan_id', (int) $pos['jabatan_id'])
                ->where('atasan_unit_kerja_id', (int) $pos['unit_kerja_id'])
                ->countAllResults();

            if ($exists > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Ambil ringkasan label & urutan minimum posisi Plt/Plh aktif per pegawai_id.
     *
     * @return array<int, array{labels: string[], min_urutan: ?int}>
     */
    public function getActivePltInfoByPegawaiIds(array $pegawaiIds, ?string $tanggal = null): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $pegawaiIds), static fn(int $id): bool => $id > 0)));
        if (empty($ids)) {
            return [];
        }

        $tanggal = $tanggal ?: date('Y-m-d');
        $rows = db_connect()->table('pegawai_jabatan_plt pjp')
            ->select('pjp.pegawai_id, pjp.jenis, j.nama AS nama_jabatan, j.urutan AS urutan_jabatan, u.singkatan AS singkatan_unit, u.nama AS nama_unit')
            ->join('jabatan j', 'j.id = pjp.jabatan_id', 'left')
            ->join('unit_kerja u', 'u.id = pjp.unit_kerja_id', 'left')
            ->whereIn('pjp.pegawai_id', $ids)
            ->where('pjp.is_aktif', 1)
            ->where('pjp.tanggal_mulai <=', $tanggal)
            ->groupStart()
                ->where('pjp.tanggal_selesai IS NULL', null, false)
                ->orWhere('pjp.tanggal_selesai >=', $tanggal)
            ->groupEnd()
            ->orderBy('j.urutan', 'ASC')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $pid = (int) ($row['pegawai_id'] ?? 0);
            if ($pid < 1) {
                continue;
            }
            if (!isset($map[$pid])) {
                $map[$pid] = ['labels' => [], 'min_urutan' => null];
            }

            $label = PegawaiJabatanPltModel::formatLabelJabatan(
                (string) ($row['jenis'] ?? 'Plt'),
                (string) ($row['nama_jabatan'] ?? ''),
                $row['singkatan_unit'] ?? null,
                $row['nama_unit'] ?? null
            );
            if ($label !== '') {
                $map[$pid]['labels'][] = $label;
            }

            if ($row['urutan_jabatan'] !== null) {
                $u = (int) $row['urutan_jabatan'];
                if ($map[$pid]['min_urutan'] === null || $u < $map[$pid]['min_urutan']) {
                    $map[$pid]['min_urutan'] = $u;
                }
            }
        }

        return $map;
    }

    /**
     * Ambil daftar user tujuan disposisi (selevel/bawahan dari posisi definitif maupun Plt aktif).
     */
    public function getDisposisiTargetUsers(int $pegawaiId, int $excludeUserId): array
    {
        $sourceUrutan = $this->getMinJabatanUrutan($pegawaiId);
        if ($sourceUrutan === null) {
            return [];
        }

        $users = db_connect()->table('users u')
            ->select('u.id, u.pegawai_id, p.nama, j.nama AS jabatan, j.urutan AS urutan_definitif, uk.nama AS unit')
            ->join('pegawai p', 'p.id = u.pegawai_id')
            ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
            ->join('unit_kerja uk', 'uk.id = p.unit_id', 'left')
            ->where('p.status', 'aktif')
            ->where('u.status', 'aktif')
            ->where('u.id !=', $excludeUserId)
            ->get()
            ->getResultArray();

        $pltMap = $this->getActivePltInfoByPegawaiIds(array_column($users, 'pegawai_id'));
        $filtered = [];

        foreach ($users as $u) {
            $pid = (int) ($u['pegawai_id'] ?? 0);
            $defUrutan = $u['urutan_definitif'] !== null ? (int) $u['urutan_definitif'] : null;
            $pltInfo = $pltMap[$pid] ?? null;
            $pltUrutan = $pltInfo['min_urutan'] ?? null;

            $candidates = array_values(array_filter([$defUrutan, $pltUrutan], static fn($v): bool => $v !== null));
            if (empty($candidates)) {
                continue;
            }

            $effectiveUrutan = min($candidates);
            if ($effectiveUrutan < $sourceUrutan) {
                continue;
            }

            $jabatanDef = (string) ($u['jabatan'] ?? '-');
            $jabatanLabel = !empty($pltInfo['labels'])
                ? implode(' / ', $pltInfo['labels']) . ' • ' . $jabatanDef
                : $jabatanDef;

            $filtered[] = [
                'id'               => (int) $u['id'],
                'nama'             => (string) ($u['nama'] ?? '-'),
                'jabatan'          => $jabatanLabel,
                'unit'             => (string) ($u['unit'] ?? '-'),
                'effective_urutan' => $effectiveUrutan,
            ];
        }

        usort($filtered, static function (array $a, array $b): int {
            if ($a['effective_urutan'] !== $b['effective_urutan']) {
                return $a['effective_urutan'] <=> $b['effective_urutan'];
            }
            return strcasecmp($a['nama'], $b['nama']);
        });

        return array_map(static function (array $item): array {
            unset($item['effective_urutan']);
            return $item;
        }, $filtered);
    }

    /**
     * Urutkan array rekap pegawai (key = pegawai_id) berdasarkan:
     * 1) Kelas jabatan tertinggi (termasuk Plt aktif di tunjangan) DESC,
     * 2) Masa tugas (SK terawal, fallback TMT dari NIP) ASC,
     * 3) Jenis kepegawaian (PNS > PPPK > Tenaga Pendukung) ASC,
     * 4) Usia lebih tua (tanggal_lahir, fallback 8 digit awal NIP) ASC,
     * 5) Nama pegawai ASC.
     */
    public function sortRekapByStrukturDanMasaTugas(array $rekapByPegawaiId): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', array_keys($rekapByPegawaiId)), static fn(int $id): bool => $id > 0)));
        if (empty($ids)) {
            return array_values($rekapByPegawaiId);
        }

        $db = db_connect();
        $pegawaiRows = $db->table('pegawai p')
            ->select('p.id, p.nip, p.tanggal_lahir, p.jenis_kepegawaian, j.urutan AS urutan_definitif, pt.kelas_jabatan, pt.is_plt AS tunjangan_is_plt, pt.plt_kelas_jabatan')
            ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
            ->join('pegawai_tunjangan pt', 'pt.pegawai_id = p.id', 'left')
            ->whereIn('p.id', $ids)
            ->get()
            ->getResultArray();

        $urutanMap = [];
        $nipMap = [];
        $tglLahirMap = [];
        $kelasMap = [];
        $asnRankMap = [];
        foreach ($pegawaiRows as $row) {
            $pid = (int) $row['id'];
            $urutanMap[$pid] = $row['urutan_definitif'] !== null ? (int) $row['urutan_definitif'] : null;
            $nipMap[$pid] = (string) ($row['nip'] ?? '');
            $tglLahirMap[$pid] = (string) ($row['tanggal_lahir'] ?? '');

            $kelasDef = (int) ($row['kelas_jabatan'] ?? 0);
            $kelasPlt = !empty($row['tunjangan_is_plt']) ? (int) ($row['plt_kelas_jabatan'] ?? 0) : 0;
            $kelasMap[$pid] = max($kelasDef, $kelasPlt);

            $jenis = strtoupper(trim((string) ($row['jenis_kepegawaian'] ?? '')));
            $asnRankMap[$pid] = match ($jenis) {
                'PNS' => 1,
                'PPPK' => 2,
                default => 3,
            };
        }

        $pltMap = $this->getActivePltInfoByPegawaiIds($ids);

        $skRows = $db->table('riwayat_sk')
            ->select('pegawai_id, MIN(tanggal_sk) AS min_tgl_sk', false)
            ->whereIn('pegawai_id', $ids)
            ->where('tanggal_sk IS NOT NULL', null, false)
            ->groupBy('pegawai_id')
            ->get()
            ->getResultArray();

        $skMap = [];
        foreach ($skRows as $row) {
            $pid = (int) ($row['pegawai_id'] ?? 0);
            if ($pid > 0 && !empty($row['min_tgl_sk'])) {
                $skMap[$pid] = str_replace('-', '', substr((string) $row['min_tgl_sk'], 0, 10));
            }
        }

        $meta = [];
        foreach ($ids as $pid) {
            $defUrutan = $urutanMap[$pid] ?? null;
            $pltUrutan = $pltMap[$pid]['min_urutan'] ?? null;
            $candidates = array_values(array_filter([$defUrutan, $pltUrutan], static fn($v): bool => $v !== null));
            $effectiveUrutan = !empty($candidates) ? min($candidates) : 999;

            $digits = preg_replace('/\D+/', '', $nipMap[$pid] ?? '');

            $masaTugasKey = $skMap[$pid] ?? '';
            if ($masaTugasKey === '' && strlen($digits) >= 14) {
                $ym = substr($digits, 8, 6);
                if (preg_match('/^(19|20)\d{2}(0[1-9]|1[0-2])$/', $ym)) {
                    $masaTugasKey = $ym . '01';
                }
            }
            if ($masaTugasKey === '') {
                $masaTugasKey = '99999999';
            }

            $lahirKey = '';
            $rawTglLahir = trim((string) ($tglLahirMap[$pid] ?? ''));
            if ($rawTglLahir !== '' && $rawTglLahir !== '0000-00-00') {
                $lahirKey = str_replace('-', '', substr($rawTglLahir, 0, 10));
            } elseif (strlen($digits) >= 8) {
                $ymd = substr($digits, 0, 8);
                if (preg_match('/^(19|20)\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])$/', $ymd)) {
                    $lahirKey = $ymd;
                }
            }
            if ($lahirKey === '') {
                $lahirKey = '99999999';
            }

            $meta[$pid] = [
                'kelas'      => $kelasMap[$pid] ?? 0,
                'urutan'     => $effectiveUrutan,
                'masa_tugas' => $masaTugasKey,
                'asn_rank'   => $asnRankMap[$pid] ?? 3,
                'lahir'      => $lahirKey,
            ];
        }

        $items = [];
        foreach ($rekapByPegawaiId as $pid => $row) {
            $pidInt = (int) $pid;
            $row['_sort_kelas']    = $meta[$pidInt]['kelas'] ?? 0;
            $row['_sort_urutan']   = $meta[$pidInt]['urutan'] ?? 999;
            $row['_sort_masa']     = $meta[$pidInt]['masa_tugas'] ?? '99999999';
            $row['_sort_asn_rank'] = $meta[$pidInt]['asn_rank'] ?? 3;
            $row['_sort_lahir']    = $meta[$pidInt]['lahir'] ?? '99999999';
            $items[] = $row;
        }

        usort($items, static function (array $a, array $b): int {
            if ($a['_sort_kelas'] !== $b['_sort_kelas']) {
                return $b['_sort_kelas'] <=> $a['_sort_kelas'];
            }
            if ($a['_sort_kelas'] === 0 && $a['_sort_urutan'] !== $b['_sort_urutan']) {
                return $a['_sort_urutan'] <=> $b['_sort_urutan'];
            }
            if ($a['_sort_masa'] !== $b['_sort_masa']) {
                return strcmp((string) $a['_sort_masa'], (string) $b['_sort_masa']);
            }
            if ($a['_sort_asn_rank'] !== $b['_sort_asn_rank']) {
                return $a['_sort_asn_rank'] <=> $b['_sort_asn_rank'];
            }
            if ($a['_sort_lahir'] !== $b['_sort_lahir']) {
                return strcmp((string) $a['_sort_lahir'], (string) $b['_sort_lahir']);
            }
            return strcasecmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
        });

        return array_map(static function (array $row): array {
            unset($row['_sort_kelas'], $row['_sort_urutan'], $row['_sort_masa'], $row['_sort_asn_rank'], $row['_sort_lahir']);
            return $row;
        }, $items);
    }
}
