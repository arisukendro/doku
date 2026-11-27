<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PegawaiJabatanPltModel extends Model
{
    protected $table      = 'pegawai_jabatan_plt';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'jabatan_id',
        'unit_kerja_id',
        'jenis',
        'tanggal_mulai',
        'tanggal_selesai',
        'no_sk',
        'keterangan',
        'is_aktif',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    /**
     * Ambil pejabat Plt/Plh aktif untuk posisi (jabatan_id, unit_kerja_id) pada tanggal tertentu.
     */
    public function getPltAktifPosisi(int $jabatanId, int $unitKerjaId, ?string $tanggal = null): ?array
    {
        if (!$this->db->tableExists($this->table)) {
            return null;
        }

        $tanggal = $tanggal ?: date('Y-m-d');

        $row = $this->db->table($this->table . ' plt')
            ->select('
                plt.*,
                p.nama AS nama_pegawai,
                p.nip AS nip_pegawai,
                j.nama AS nama_jabatan,
                j.level AS level_jabatan,
                j.urutan AS urutan_jabatan,
                u.nama AS nama_unit,
                u.singkatan AS singkatan_unit
            ')
            ->join('pegawai p', 'p.id = plt.pegawai_id')
            ->join('jabatan j', 'j.id = plt.jabatan_id', 'left')
            ->join('unit_kerja u', 'u.id = plt.unit_kerja_id', 'left')
            ->where('plt.jabatan_id', $jabatanId)
            ->where('plt.unit_kerja_id', $unitKerjaId)
            ->where('plt.is_aktif', 1)
            ->where('p.status', 'aktif')
            ->where('plt.tanggal_mulai <=', $tanggal)
            ->groupStart()
                ->where('plt.tanggal_selesai >=', $tanggal)
                ->orWhere('plt.tanggal_selesai IS NULL', null, false)
            ->groupEnd()
            ->orderBy('plt.tanggal_mulai', 'DESC')
            ->orderBy('plt.id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Ambil seluruh posisi Plt/Plh aktif yang sedang dipegang oleh seorang pegawai.
     */
    public function getPosisiPltPegawai(int $pegawaiId, ?string $tanggal = null): array
    {
        if ($pegawaiId < 1 || !$this->db->tableExists($this->table)) {
            return [];
        }

        $tanggal = $tanggal ?: date('Y-m-d');

        return $this->db->table($this->table . ' plt')
            ->select('
                plt.*,
                j.nama AS nama_jabatan,
                j.level AS level_jabatan,
                j.urutan AS urutan_jabatan,
                u.nama AS nama_unit,
                u.singkatan AS singkatan_unit
            ')
            ->join('pegawai p', 'p.id = plt.pegawai_id')
            ->join('jabatan j', 'j.id = plt.jabatan_id', 'left')
            ->join('unit_kerja u', 'u.id = plt.unit_kerja_id', 'left')
            ->where('plt.pegawai_id', $pegawaiId)
            ->where('plt.is_aktif', 1)
            ->where('p.status', 'aktif')
            ->where('plt.tanggal_mulai <=', $tanggal)
            ->groupStart()
                ->where('plt.tanggal_selesai >=', $tanggal)
                ->orWhere('plt.tanggal_selesai IS NULL', null, false)
            ->groupEnd()
            ->orderBy('j.urutan', 'ASC')
            ->orderBy('plt.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Format label jabatan Plt/Plh untuk ditampilkan pada persetujuan / cetakan.
     */
    public static function formatLabelJabatan(string $jenis, string $namaJabatan, ?string $singkatanUnit = null, ?string $namaUnit = null): string
    {
        $prefix = in_array($jenis, ['Plt', 'Plh'], true) ? $jenis : 'Plt';
        $unitLabel = trim((string) ($singkatanUnit ?: $namaUnit ?: ''));

        if ($unitLabel !== '' && !str_contains($unitLabel, '{')) {
            return sprintf('%s. %s (%s)', $prefix, $namaJabatan, $unitLabel);
        }

        return sprintf('%s. %s', $prefix, $namaJabatan);
    }
}
