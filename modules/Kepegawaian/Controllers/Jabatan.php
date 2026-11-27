<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\JabatanModel;

class Jabatan extends BaseController
{
    protected $jabatanModel;

    public function __construct()
    {
        $this->jabatanModel = new JabatanModel();
    }

    public function index()
    {
        $kelompok = $this->request->getGet('kelompok'); // bisa filter: komisioner / sekretariat
        $activeTab = $this->request->getGet('tab') === 'struktur' ? 'struktur' : 'daftar';
        $builder  = $this->jabatanModel;

        if ($kelompok) {
            $builder->where('kelompok', $kelompok);
        }

        $data['jabatan'] = $builder
            ->orderBy('urutan', 'ASC')
            ->paginate(10, 'jabatan');

        $data['pager'] = $this->jabatanModel->pager;
        $data['kelompok'] = $kelompok;
        $data['activeTab'] = $activeTab;
        $data['strukturData'] = $this->buildStrukturVisualisasi();
        $data['title'] = 'Data Jabatan';

        return view('Modules\Kepegawaian\Views\jabatan', $data);
    }

    /**
     * Susun data hierarki jabatan & unit kerja untuk tab Visualisasi Struktur.
     */
    private function buildStrukturVisualisasi(): array
    {
        $db = db_connect();
        $today = date('Y-m-d');

        $allJabatan = $db->table('jabatan')
            ->orderBy('urutan', 'ASC')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        $jabatanById = [];
        foreach ($allJabatan as $j) {
            $jabatanById[(int) $j['id']] = $j;
        }

        // Ambil pegawai aktif per (jabatan_id, unit_id) dan per jabatan_id
        $pegawaiRows = $db->table('pegawai p')
            ->select('
                p.id, p.nama, p.gelar_depan, p.gelar_belakang, p.nip,
                p.jabatan_id, p.unit_id, p.nama_jabatan_fungsional,
                uk.nama AS nama_unit, uk.singkatan AS singkatan_unit
            ')
            ->join('unit_kerja uk', 'uk.id = p.unit_id', 'left')
            ->where('p.status', 'aktif')
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        $pegawaiByPos = [];
        $pegawaiByJabatan = [];
        $totalPegawaiAktif = count($pegawaiRows);

        foreach ($pegawaiRows as $p) {
            $namaLengkap = trim(
                (!empty($p['gelar_depan']) ? $p['gelar_depan'] . ' ' : '')
                . $p['nama']
                . (!empty($p['gelar_belakang']) ? ', ' . $p['gelar_belakang'] : '')
            );

            $item = [
                'id'           => (int) $p['id'],
                'nama'         => $namaLengkap,
                'nip'          => (string) ($p['nip'] ?? ''),
                'fungsional'   => (string) ($p['nama_jabatan_fungsional'] ?? ''),
                'unit_nama'    => (string) ($p['singkatan_unit'] ?: ($p['nama_unit'] ?? '-')),
            ];

            $jId = (int) ($p['jabatan_id'] ?? 0);
            $uId = (int) ($p['unit_id'] ?? 0);
            if ($jId > 0) {
                $pegawaiByPos[$jId . '_' . $uId][] = $item;
                $pegawaiByJabatan[$jId][] = $item;
            }
        }

        // Ambil Plt / Plh aktif per (jabatan_id, unit_kerja_id)
        $pltByPos = [];
        if ($db->tableExists('pegawai_jabatan_plt')) {
            $pltRows = $db->table('pegawai_jabatan_plt plt')
                ->select('
                    plt.pegawai_id, plt.jabatan_id, plt.unit_kerja_id,
                    plt.jenis, plt.no_sk, plt.tanggal_mulai, plt.tanggal_selesai,
                    p.nama, p.gelar_depan, p.gelar_belakang, p.nip
                ')
                ->join('pegawai p', 'p.id = plt.pegawai_id', 'left')
                ->where('plt.is_aktif', 1)
                ->groupStart()
                    ->where('plt.tanggal_mulai <=', $today)
                    ->orWhere('plt.tanggal_mulai IS NULL', null, false)
                ->groupEnd()
                ->groupStart()
                    ->where('plt.tanggal_selesai >=', $today)
                    ->orWhere('plt.tanggal_selesai IS NULL', null, false)
                ->groupEnd()
                ->orderBy('plt.tanggal_mulai', 'DESC')
                ->get()
                ->getResultArray();

            foreach ($pltRows as $plt) {
                $namaPlt = trim(
                    (!empty($plt['gelar_depan']) ? $plt['gelar_depan'] . ' ' : '')
                    . ($plt['nama'] ?? '-')
                    . (!empty($plt['gelar_belakang']) ? ', ' . $plt['gelar_belakang'] : '')
                );
                $key = (int) $plt['jabatan_id'] . '_' . (int) $plt['unit_kerja_id'];
                $pltByPos[$key][] = [
                    'id'              => (int) $plt['pegawai_id'],
                    'nama'            => $namaPlt,
                    'jenis'           => (string) ($plt['jenis'] ?: 'Plt'),
                    'no_sk'           => (string) ($plt['no_sk'] ?? ''),
                    'tanggal_mulai'   => (string) ($plt['tanggal_mulai'] ?? ''),
                    'tanggal_selesai' => (string) ($plt['tanggal_selesai'] ?? ''),
                ];
            }
        }

        // Ambil relasi pengaturan_struktur
        $strukturRows = $db->table('pengaturan_struktur ps')
            ->select('
                ps.id,
                ps.jabatan_id, ps.unit_kerja_id,
                ps.atasan_jabatan_id, ps.atasan_unit_kerja_id,
                jb.nama AS nama_jabatan, jb.singkatan AS singkatan_jabatan,
                jb.kelompok AS kelompok_jabatan, jb.level AS level_jabatan, jb.urutan AS urutan_jabatan,
                ub.nama AS nama_unit, ub.singkatan AS singkatan_unit, ub.jenis AS jenis_unit,
                ja.nama AS nama_atasan_jabatan, ja.singkatan AS singkatan_atasan_jabatan,
                ja.kelompok AS kelompok_atasan, ja.level AS level_atasan, ja.urutan AS urutan_atasan,
                ua.nama AS nama_atasan_unit, ua.singkatan AS singkatan_atasan_unit, ua.jenis AS jenis_atasan_unit
            ')
            ->join('jabatan jb', 'jb.id = ps.jabatan_id', 'inner')
            ->join('unit_kerja ub', 'ub.id = ps.unit_kerja_id', 'inner')
            ->join('jabatan ja', 'ja.id = ps.atasan_jabatan_id', 'inner')
            ->join('unit_kerja ua', 'ua.id = ps.atasan_unit_kerja_id', 'inner')
            ->orderBy('jb.urutan', 'ASC')
            ->orderBy('ub.nama', 'ASC')
            ->get()
            ->getResultArray();

        $nodes = [];
        $mappedJabatanIds = [];

        $makeNode = static function (
            int $jId,
            int $uId,
            array $meta,
            ?string $parentKey
        ) use ($pegawaiByPos, $pltByPos): array {
            $key = $jId . '_' . $uId;
            $pegawai = $pegawaiByPos[$key] ?? [];
            $plt = $pltByPos[$key] ?? [];
            $level = (string) ($meta['level'] ?? 'pelaksana');

            return [
                'key'             => $key,
                'jabatan_id'      => $jId,
                'unit_kerja_id'   => $uId,
                'nama_jabatan'    => (string) ($meta['nama_jabatan'] ?: 'Jabatan #' . $jId),
                'singkatan_jabatan' => (string) ($meta['singkatan_jabatan'] ?? ''),
                'kelompok'        => (string) ($meta['kelompok'] ?: 'sekretariat'),
                'level'           => $level,
                'urutan'          => (int) ($meta['urutan'] ?? 999),
                'nama_unit'       => (string) ($meta['nama_unit'] ?: 'Unit #' . $uId),
                'singkatan_unit'  => (string) ($meta['singkatan_unit'] ?: ($meta['nama_unit'] ?? 'Unit #' . $uId)),
                'jenis_unit'      => (string) ($meta['jenis_unit'] ?? ''),
                'parent_key'      => $parentKey,
                'atasan_label'    => (string) ($meta['atasan_label'] ?? ''),
                'pegawai'         => $pegawai,
                'plt'             => $plt,
                'is_kosong'       => ($level === 'pejabat_struktural' && empty($pegawai) && empty($plt)),
                'children'        => [],
            ];
        };

        foreach ($strukturRows as $row) {
            $jId = (int) $row['jabatan_id'];
            $uId = (int) $row['unit_kerja_id'];
            $ajId = (int) $row['atasan_jabatan_id'];
            $auId = (int) $row['atasan_unit_kerja_id'];

            $key = $jId . '_' . $uId;
            $parentKey = $ajId . '_' . $auId;
            $isSelfRoot = ($key === $parentKey);

            $mappedJabatanIds[$jId] = true;
            if ($ajId > 0) {
                $mappedJabatanIds[$ajId] = true;
            }

            $atasanLabel = trim(
                ($row['nama_atasan_jabatan'] ?? '')
                . (!empty($row['singkatan_atasan_unit']) ? ' — ' . $row['singkatan_atasan_unit'] : (!empty($row['nama_atasan_unit']) ? ' — ' . $row['nama_atasan_unit'] : ''))
            );

            $nodes[$key] = $makeNode($jId, $uId, [
                'nama_jabatan'      => $row['nama_jabatan'],
                'singkatan_jabatan' => $row['singkatan_jabatan'],
                'kelompok'          => $row['kelompok_jabatan'],
                'level'             => $row['level_jabatan'],
                'urutan'            => $row['urutan_jabatan'],
                'nama_unit'         => $row['nama_unit'],
                'singkatan_unit'    => $row['singkatan_unit'],
                'jenis_unit'        => $row['jenis_unit'],
                'atasan_label'      => $isSelfRoot ? 'Puncak Struktur' : $atasanLabel,
            ], $isSelfRoot ? null : $parentKey);

            // Pastikan node atasan juga ada jika belum punya baris sendiri di pengaturan_struktur
            if (!$isSelfRoot && $ajId > 0 && !isset($nodes[$parentKey])) {
                $nodes[$parentKey] = $makeNode($ajId, $auId, [
                    'nama_jabatan'      => $row['nama_atasan_jabatan'],
                    'singkatan_jabatan' => $row['singkatan_atasan_jabatan'],
                    'kelompok'          => $row['kelompok_atasan'],
                    'level'             => $row['level_atasan'],
                    'urutan'            => $row['urutan_atasan'],
                    'nama_unit'         => $row['nama_atasan_unit'],
                    'singkatan_unit'    => $row['singkatan_atasan_unit'],
                    'jenis_unit'        => $row['jenis_atasan_unit'],
                    'atasan_label'      => 'Puncak Struktur',
                ], null);
            }
        }

        // Bangun tree dengan proteksi siklus
        $childrenMap = [];
        $roots = [];
        foreach ($nodes as $key => $node) {
            $pKey = $node['parent_key'];
            if ($pKey === null || !isset($nodes[$pKey])) {
                $roots[] = $key;
            } else {
                $childrenMap[$pKey][] = $key;
            }
        }

        $sortKeys = static function (array &$keys) use ($nodes): void {
            usort($keys, static function (string $a, string $b) use ($nodes): int {
                $na = $nodes[$a];
                $nb = $nodes[$b];
                if ($na['urutan'] !== $nb['urutan']) {
                    return $na['urutan'] <=> $nb['urutan'];
                }
                return strcmp($na['singkatan_unit'], $nb['singkatan_unit']);
            });
        };

        $sortKeys($roots);
        foreach ($childrenMap as &$childKeys) {
            $sortKeys($childKeys);
        }
        unset($childKeys);

        $shouldDisplayNode = static function (array $node): bool {
            if (!in_array($node['level'], ['fungsional', 'pelaksana'], true)) {
                return true;
            }
            return !empty($node['pegawai']) || !empty($node['plt']) || !empty($node['children']);
        };

        $buildTree = static function (string $key, array $visited = []) use (&$buildTree, $nodes, $childrenMap, $shouldDisplayNode): array {
            $node = $nodes[$key];
            if (isset($visited[$key])) {
                return $node;
            }
            $visited[$key] = true;
            foreach ($childrenMap[$key] ?? [] as $childKey) {
                $childNode = $buildTree($childKey, $visited);
                if ($shouldDisplayNode($childNode)) {
                    $node['children'][] = $childNode;
                }
            }
            return $node;
        };

        $trees = [];
        foreach ($roots as $rootKey) {
            $rootNode = $buildTree($rootKey);
            if ($shouldDisplayNode($rootNode)) {
                $trees[] = $rootNode;
            }
        }

        // Kelompok Komisioner & Jabatan yang belum masuk pengaturan_struktur
        $komisionerNodes = [];
        $unmappedJabatan = [];

        foreach ($allJabatan as $j) {
            $jId = (int) $j['id'];
            $peg = $pegawaiByJabatan[$jId] ?? [];

            if (($j['kelompok'] ?? '') === 'komisioner') {
                $komisionerNodes[] = [
                    'key'               => 'kom_' . $jId,
                    'jabatan_id'        => $jId,
                    'unit_kerja_id'     => 0,
                    'nama_jabatan'      => (string) $j['nama'],
                    'singkatan_jabatan' => (string) ($j['singkatan'] ?? ''),
                    'kelompok'          => 'komisioner',
                    'level'             => (string) ($j['level'] ?? 'pimpinan'),
                    'urutan'            => (int) ($j['urutan'] ?? 0),
                    'nama_unit'         => 'Komisioner KPU',
                    'singkatan_unit'    => 'Komisioner',
                    'atasan_label'      => 'Pimpinan / Komisioner',
                    'pegawai'           => $peg,
                    'plt'               => [],
                    'is_kosong'         => empty($peg),
                    'children'          => [],
                ];
            } elseif (!isset($mappedJabatanIds[$jId])) {
                $unmappedJabatan[] = [
                    'id'            => $jId,
                    'nama'          => (string) $j['nama'],
                    'kelompok'      => (string) ($j['kelompok'] ?? ''),
                    'level'         => (string) ($j['level'] ?? 'pelaksana'),
                    'pegawai_count' => count($peg),
                ];
            }
        }

        $posisiKosongCount = 0;
        foreach ($nodes as $n) {
            if ($n['is_kosong']) {
                $posisiKosongCount++;
            }
        }

        return [
            'trees'             => $trees,
            'komisioner'        => $komisionerNodes,
            'unmapped'          => $unmappedJabatan,
            'stats'             => [
                'total_jabatan'       => count($allJabatan),
                'total_posisi'        => count($nodes),
                'total_pegawai_aktif' => $totalPegawaiAktif,
                'posisi_kosong'       => $posisiKosongCount,
            ],
        ];
    }

    public function store()
    {
        $id = $this->request->getPost('id');

        $data = [
            'kelompok' => $this->request->getPost('kelompok'),
            'nama'     => $this->request->getPost('nama'),
            'level'    => $this->request->getPost('level') ?? null,
            'urutan'   => $this->request->getPost('urutan') ?? 0,
        ];

        // Validasi sederhana
        if (empty($data['nama']) || empty($data['kelompok'])) {
            return redirect()->back()->withInput()->with('error', 'Nama dan kelompok wajib diisi.');
        }

        if ($id) {
            $this->jabatanModel->update($id, $data);
            return redirect()->back()->with('success', 'Jabatan berhasil diperbarui.');
        } else {
            $this->jabatanModel->insert($data);
            return redirect()->back()->with('success', 'Jabatan berhasil ditambahkan.');
        }
    }

    public function delete($id)
    {
        $this->jabatanModel->delete($id);
        return redirect()->back()->with('success', 'Jabatan berhasil dihapus.');
    }
}
