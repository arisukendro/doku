<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 'pengaturan_aplikasi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kunci', 'nilai', 'keterangan'];

    public function get($kunci)
    {
        return $this->where('kunci', $kunci)->first()['nilai'] ?? null;
    }

    public function simpan($kunci, $nilai)
    {
        // Cek apakah kunci sudah ada
        $existing = $this->where('kunci', $kunci)->first();

        if ($existing) {
            // Jika ada, update nilai
            return $this->update($existing['id'], ['nilai' => $nilai]);
        } else {
            // Cek duplikasi lain (jika pakai validasi tambahan)
            if ($this->where('kunci', $kunci)->countAllResults() > 0) {
                return false;
            }
            return $this->insert(['kunci' => $kunci, 'nilai' => $nilai]);
        }
    }

}
