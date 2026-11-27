<?php

namespace Modules\Arsip\Models;

use CodeIgniter\Model;

class ArsipGudangModel extends Model
{
    protected $table      = 'arsip_gudang';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_register',
        'klasifikasi_id',
        'jenis_pemilu_id',
        'kata_kunci',
        'jumlah_berkas',
        'sementara',
        'definitif',
        'bulan',
        'tahun',
        'unit_pengolah',
        'kode_boks',
        'kode_rak',
        'keterangan',
        'jra_kpu_id',
        'retensi_aktif',
        'retensi_inaktif',
        'retensi_tanggal_referensi',
        'korektor',
        'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * =========================
     * QUERY BUILDER
     * =========================
     */

    /**
     * Join lengkap untuk kebutuhan list arsip
     */
    public function withRelation()
    {
        $db = db_connect();
        $hasPivot = $db->tableExists('arsip_gudang_jenis_pemilu');
        $jenisPemiluExpr = $hasPivot
            ? "COALESCE(NULLIF(jenis_pemilu_agg.jenis_pemilu_nama, ''), jenis_pemilu.nama, 'Non Pemilu') AS jenis_pemilu_nama"
            : "COALESCE(jenis_pemilu.nama, 'Non Pemilu') AS jenis_pemilu_nama";

        $builder = $this->select("
                arsip_gudang.*,

                klasifikasi_arsip.kode AS klasifikasi_kode,
                klasifikasi_arsip.nama AS klasifikasi_nama,

                unit_kerja.nama AS unit_nama,
                unit_kerja.singkatan AS unit_singkatan,
                {$jenisPemiluExpr},

                pembuat.nama AS created_by_nama,
                korektor.nama AS korektor_nama,

                GROUP_CONCAT(
                    arsip_judul.judul_arsip
                    ORDER BY arsip_judul.urutan ASC
                    SEPARATOR '||'
                ) AS daftar_judul
            ", false)
            ->join('arsip_judul', 'arsip_judul.arsip_gudang_id = arsip_gudang.id', 'left')
            ->join('klasifikasi_arsip', 'klasifikasi_arsip.id = arsip_gudang.klasifikasi_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = arsip_gudang.unit_pengolah', 'left')
            ->join('pegawai AS pembuat', 'pembuat.id = arsip_gudang.created_by', 'left')
            ->join('pegawai AS korektor', 'korektor.id = arsip_gudang.korektor', 'left')
            ->join('jenis_pemilu', 'jenis_pemilu.id = arsip_gudang.jenis_pemilu_id', 'left');

        if ($hasPivot) {
            $builder->join("(
                    SELECT
                        agjp.arsip_gudang_id,
                        GROUP_CONCAT(DISTINCT jp.nama ORDER BY jp.nama SEPARATOR ', ') AS jenis_pemilu_nama
                    FROM arsip_gudang_jenis_pemilu agjp
                    INNER JOIN jenis_pemilu jp ON jp.id = agjp.jenis_pemilu_id
                    GROUP BY agjp.arsip_gudang_id
                ) AS jenis_pemilu_agg", 'jenis_pemilu_agg.arsip_gudang_id = arsip_gudang.id', 'left', false);
        }

        return $builder->groupBy('arsip_gudang.id');
    }

    /**
     * Ambil 1 arsip lengkap (tanpa judul)
     */
    public function getDetail(int $id)
    {
        $db = db_connect();
        $hasPivot = $db->tableExists('arsip_gudang_jenis_pemilu');
        $jenisPemiluExpr = $hasPivot
            ? "COALESCE(NULLIF(jenis_pemilu_agg.jenis_pemilu_nama, ''), jenis_pemilu.nama, 'Non Pemilu') AS jenis_pemilu_nama"
            : "COALESCE(jenis_pemilu.nama, 'Non Pemilu') AS jenis_pemilu_nama";

        $builder = $this->select("
                arsip_gudang.*,

                klasifikasi_arsip.kode AS klasifikasi_kode,
                klasifikasi_arsip.nama AS klasifikasi_nama,

                unit_kerja.nama AS unit_nama,
                unit_kerja.singkatan AS unit_singkatan,
                {$jenisPemiluExpr},

                pembuat.nama AS created_by_nama,
                korektor.nama AS korektor_nama,

                arsip_boks.kode_rak AS rak_kode,
                arsip_boks.nama_ruang AS rak_ruang
            ", false)
            ->join('klasifikasi_arsip', 'klasifikasi_arsip.id = arsip_gudang.klasifikasi_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = arsip_gudang.unit_pengolah', 'left')
            ->join('pegawai AS pembuat', 'pembuat.id = arsip_gudang.created_by', 'left')
            ->join('pegawai AS korektor', 'korektor.id = arsip_gudang.korektor', 'left')
            ->join('jenis_pemilu', 'jenis_pemilu.id = arsip_gudang.jenis_pemilu_id', 'left');

        if ($hasPivot) {
            $builder->join("(
                    SELECT
                        agjp.arsip_gudang_id,
                        GROUP_CONCAT(DISTINCT jp.nama ORDER BY jp.nama SEPARATOR ', ') AS jenis_pemilu_nama
                    FROM arsip_gudang_jenis_pemilu agjp
                    INNER JOIN jenis_pemilu jp ON jp.id = agjp.jenis_pemilu_id
                    GROUP BY agjp.arsip_gudang_id
                ) AS jenis_pemilu_agg", 'jenis_pemilu_agg.arsip_gudang_id = arsip_gudang.id', 'left', false);
        }

        return $builder
            ->join('arsip_boks', 'arsip_boks.boks = arsip_gudang.kode_boks', 'left')
            ->where('arsip_gudang.id', $id)
            ->first();
    }



    /**
     * =========================
     * BUSINESS LOGIC
     * =========================
     */

    /**
     * Ambil nomor sementara berikutnya per pegawai
     * WAJIB dipanggil dalam transaction
     */
    public function getNextSementara(int $pegawaiId): int
    {
        $row = $this->selectMax('sementara')
            ->where('created_by', $pegawaiId)
            ->first();

        return ((int) ($row['sementara'] ?? 0)) + 1;
    }

    /**
     * Arsip milik pegawai tertentu
     */
    public function byCreator(int $pegawaiId)
    {
        return $this->where('created_by', $pegawaiId);
    }

    /**
     * Arsip siap dimusnahkan
     */
    public function siapMusnah(): array
    {
        $data = $this->findAll();

        return array_filter($data, function ($a) {
            return
                $this->hitungStatusArsip($a) === 'Statis'
                && $a['definitif'] === 'musnah';
        });
    }


    /**
     * Helper kode register
     */
    public function getNextRegisterNumber(int $tahunRegister): int
    {
        $db = db_connect();

        $sql = "
            SELECT MAX(
                CAST(SUBSTRING_INDEX(kode_register, '/', 1) AS UNSIGNED)
            ) AS max_urut
            FROM arsip_gudang
            WHERE kode_register LIKE ?
        ";

        $query = $db->query($sql, ['%/' . $tahunRegister]);

        if ($query === false) {
            return 1;
        }

        $row = $query->getRowArray();

        if (!$row || empty($row['max_urut'])) {
            return 1;
        }

        return ((int) $row['max_urut']) + 1;
    }


    /**
     * Helper status arsip
     */
    public function hitungStatusArsip(array $arsip): string
    {
        if (empty($arsip['tahun']) || empty($arsip['bulan'])) {
            return '-';
        }

        $tglPenciptaan = new \DateTime(
            sprintf('%04d-%02d-01', $arsip['tahun'], $arsip['bulan'])
        );

        $tglAkhirAktif = (clone $tglPenciptaan)
            ->modify('+' . (int)$arsip['retensi_aktif'] . ' years');

        $tglAkhirInaktif = (clone $tglAkhirAktif)
            ->modify('+' . (int)$arsip['retensi_inaktif'] . ' years');

        $sekarang = new \DateTime(date('Y-m-d'));

        if ($sekarang < $tglAkhirAktif) {
            return 'Aktif';
        }

        if ($sekarang < $tglAkhirInaktif) {
            return 'Inaktif';
        }

        return 'Statis';
    }


}
