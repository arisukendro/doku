<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratDisposisiModel extends Model
{
    protected $table      = 'surat_disposisi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'surat_masuk_id',
        'dari_user_id',
        'ke_user_id',
        'catatan',
        'status_baca',
        'created_at'
    ];

    protected $useTimestamps = false;

    public function getBySurat($suratId)
    {
        return $this->select('surat_disposisi.*, 
                              u1.nama AS dari_nama, u1.jabatan AS dari_jabatan, 
                              u2.nama AS ke_nama, u2.jabatan AS ke_jabatan')
                    ->join('users u1', 'u1.id = surat_disposisi.dari_user_id')
                    ->join('users u2', 'u2.id = surat_disposisi.ke_user_id')
                    ->where('surat_disposisi.surat_masuk_id', $suratId)
                    ->orderBy('surat_disposisi.created_at', 'DESC')
                    ->findAll();
    }

    public function getNotifikasiUntuk($userId)
    {
        return $this->select('surat_disposisi.*, surat_masuk.perihal')
                    ->join('surat_masuk', 'surat_masuk.id = surat_disposisi.surat_masuk_id')
                    ->where('ke_user_id', $userId)
                    ->where('status_baca', 'belum')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
