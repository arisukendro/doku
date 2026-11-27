<?php

// *************************************************
// Berkas   : modules/Perjadin/Models/SpdModel.php
// Author   : arisukendro@gmail.com
// App      : Doku
// *************************************************


namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SpdModel extends Model
{
    protected $table            = 'spd';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'surat_tugas_id',
        'pegawai_id',
        'nomor_spd',
        'kendaraan',
        'tingkat_biaya',
        'jenis_formulir',
        'akun',
    ];

    protected $useTimestamps = true;

    /**
     * Ambil data SPD berdasarkan surat dan pegawai
     */
    public function getBySuratAndPegawai($suratId, $pegawaiId)
    {
        return $this->where([
            'surat_tugas_id' => $suratId,
            'pegawai_id'     => $pegawaiId
        ])->first();
    }

    /**
     * Generate nomor SPD atau LK berdasarkan jenis formulir dan jenis ST
     */
    public function generateNomor($jenisFormulir, $jenisSt)
    {
        helper('Modules\Core\Helpers\text'); // pastikan helper bulanRomawi tersedia

        $jenisFormulir = strtolower($jenisFormulir); // spd / lk
        $jenisSt = strtolower($jenisSt); // apbn / pilgub / pilbup

        $pengaturanModel = new \Modules\Perjadin\Models\PengaturanSuratTugasModel();
        $pengaturan = $pengaturanModel->first(); // asumsi hanya 1 baris

        $kode = '';
        $kodeBulan = '';
        $tahun = date('Y');
        $bulanRomawi = bulanRomawi(date('n'));

        // Ambil kode dari tabel pengaturan
        switch ($jenisFormulir) {
            case 'spd':
                $kode = $pengaturan["kode_spd_{$jenisSt}"] ?? 'SPD';
                $pakaiBulan = $pengaturan["kode_bulan_spd_{$jenisSt}"] ?? '';
                break;

            case 'lk':
                $kode = $pengaturan["kode_lk_{$jenisSt}"] ?? 'LK';
                $pakaiBulan = $pengaturan["kode_bulan_lk_{$jenisSt}"] ?? '';
                break;

            default:
                return '000/UNDEFINED';
        }

        if (!empty($pakaiBulan)) {
            $kodeBulan = "/$bulanRomawi/$tahun";
        }

        // Hitung jumlah SPD/LK yang sudah dibuat pada tahun berjalan
        $prefix = strtoupper($kode);
        $count = $this->where('jenis_formulir', strtoupper($jenisFormulir))
                      ->like('nomor_spd', "/$prefix", 'both')
                      ->groupStart()
                          ->like('nomor_spd', "/$tahun", 'before')
                          ->orWhere('YEAR(created_at)', (int) $tahun)
                      ->groupEnd()
                      ->countAllResults();

        $urutan = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        return "$urutan/$prefix$kodeBulan";
    }
}
