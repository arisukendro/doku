<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PengaturanCutiModel extends Model
{
    protected $table      = 'pengaturan_cuti';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',     // pejabat berwenang cuti
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;

    /**
     * Ambil pejabat berwenang cuti (GLOBAL)
     * Return NULL jika belum diset
     */
    public function getPejabatBerwenang(): ?array
    {
        return $this->db->table('pengaturan_cuti pc')
            ->select('p.id, p.nama')
            ->join('pegawai p', 'p.id = pc.pegawai_id', 'left')
            ->orderBy('pc.id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }
}
