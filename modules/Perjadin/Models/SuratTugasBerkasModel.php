<?php

namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SuratTugasBerkasModel extends Model
{
    protected $table      = 'surat_tugas_berkas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'surat_tugas_id',
        'kategori',
        'keterangan',
        'nama_file',
        'nama_asli',
        'ukuran_file',
        'uploaded_by',
        'created_at',
    ];
    protected $useTimestamps = false;

    public const KATEGORI_LABELS = [
        'st_ttd'            => 'Surat Tugas (TTD)',
        'spd_ttd'           => 'SPD (TTD)',
        'laporan_ttd'       => 'Laporan Perjalanan (TTD)',
        'bukti_pengeluaran' => 'Bukti Pengeluaran (Struk, Tol, dll)',
    ];

    public const CHECKLIST_LABELS = [
        'st_ttd'            => 'Surat Tugas (TTD)',
        'spd_ttd'           => 'SPD (TTD)',
        'laporan_ttd'       => 'Laporan (TTD)',
        'dokumentasi'       => 'Dokumentasi Foto',
        'bukti_pengeluaran' => 'Bukti Pengeluaran',
    ];

    public function getBySuratGrouped(int $suratId): array
    {
        $grouped = [];
        foreach (array_keys(self::KATEGORI_LABELS) as $kat) {
            $grouped[$kat] = [];
        }

        if ($suratId < 1) {
            return $grouped;
        }

        $rows = $this->where('surat_tugas_id', $suratId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($rows as $row) {
            $kat = (string) ($row['kategori'] ?? '');
            if (isset($grouped[$kat])) {
                $grouped[$kat][] = $row;
            }
        }

        return $grouped;
    }

    /**
     * Ringkasan jumlah file per 5 kategori SPJ untuk daftar Surat Tugas.
     *
     * @return array<int, array{counts: array<string,int>, filled: int, total: int}>
     */
    public function getRingkasanBySuratIds(array $suratIds): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $suratIds), static fn(int $id): bool => $id > 0)));
        if (empty($ids)) {
            return [];
        }

        $db = db_connect();
        $result = [];
        foreach ($ids as $id) {
            $result[$id] = [
                'counts' => [
                    'st_ttd'            => 0,
                    'spd_ttd'           => 0,
                    'laporan_ttd'       => 0,
                    'dokumentasi'       => 0,
                    'bukti_pengeluaran' => 0,
                ],
                'has_spd'       => false,
                'required_keys' => ['st_ttd'],
                'filled'        => 0,
                'total'         => 1,
            ];
        }

        $spdRows = $db->table('spd')
            ->select('DISTINCT(surat_tugas_id) AS surat_tugas_id', false)
            ->whereIn('surat_tugas_id', $ids)
            ->get()
            ->getResultArray();

        foreach ($spdRows as $r) {
            $sid = (int) ($r['surat_tugas_id'] ?? 0);
            if (isset($result[$sid])) {
                $result[$sid]['has_spd'] = true;
                $result[$sid]['required_keys'] = array_keys(self::CHECKLIST_LABELS);
                $result[$sid]['total'] = count(self::CHECKLIST_LABELS);
            }
        }

        $berkasRows = $db->table('surat_tugas_berkas')
            ->select('surat_tugas_id, kategori, COUNT(*) AS jml')
            ->whereIn('surat_tugas_id', $ids)
            ->groupBy('surat_tugas_id, kategori')
            ->get()
            ->getResultArray();

        foreach ($berkasRows as $r) {
            $sid = (int) ($r['surat_tugas_id'] ?? 0);
            $kat = (string) ($r['kategori'] ?? '');
            if (isset($result[$sid]['counts'][$kat])) {
                $result[$sid]['counts'][$kat] = (int) $r['jml'];
            }
        }

        $dokRows = $db->table('surat_tugas_dokumentasi')
            ->select('surat_tugas_id, COUNT(*) AS jml')
            ->whereIn('surat_tugas_id', $ids)
            ->groupBy('surat_tugas_id')
            ->get()
            ->getResultArray();

        foreach ($dokRows as $r) {
            $sid = (int) ($r['surat_tugas_id'] ?? 0);
            if (isset($result[$sid])) {
                $result[$sid]['counts']['dokumentasi'] = (int) $r['jml'];
            }
        }

        foreach ($result as $sid => $item) {
            $filled = 0;
            foreach ($item['required_keys'] as $reqKey) {
                if (($item['counts'][$reqKey] ?? 0) > 0) {
                    $filled++;
                }
            }
            $result[$sid]['filled'] = $filled;
        }

        return $result;
    }
}
