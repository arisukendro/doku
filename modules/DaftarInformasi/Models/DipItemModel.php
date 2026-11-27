<?php

namespace Modules\DaftarInformasi\Models;

use CodeIgniter\Model;

class DipItemModel extends Model
{
    protected $table = 'dip_item';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'grup_id',
        // Legacy support: beberapa instalasi masih memakai kolom ini (tanpa tabel pivot).
        // Field ini hanya akan dipakai jika kolomnya memang ada (di-set dari controller).
        'jenis_pemilu_id',
        'nama_dokumen',
        'kata_kunci',
        'favorit',
        'publikasi',
        'ringkasan',
        'unit_penguasa',
        'kategori_pemilu',
        'penanggung_jawab',
        'waktu_tempat',
        'bentuk_informasi',
        'jenis_informasi',
        'sumber_input',
        'sumber_file',
        'cover',
        'sumber_url',
        'jra_kpu_id',
        'retensi_aktif_tahun',
        'retensi_inaktif_tahun',
        'retensi_mulai_dari',
        'retensi_tanggal_referensi',
        'nasib_akhir',
        'retensi_keterangan_manual',
        'catatan',
        'created_by',
        'updated_by',
    ];
}
