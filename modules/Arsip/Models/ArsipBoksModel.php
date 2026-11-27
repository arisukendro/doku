<?php

namespace Modules\Arsip\Models;

use CodeIgniter\Model;

class ArsipBoksModel extends Model
{
    protected $table      = 'arsip_boks';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'boks',
        'unit_pengolah',
        'nama_ruang',
        'kode_rak',
        'catatan'
    ];

    protected $useTimestamps = true;

    // =========================
    // VALIDATION
    // =========================
    protected $validationRules = [
        'id' => 'permit_empty|is_natural_no_zero',

        'boks' => 'required|is_unique[arsip_boks.boks,id,{id}]',
        'unit_pengolah' => 'required|is_natural_no_zero',
        'nama_ruang' => 'required',
        'kode_rak'   => 'required',
    ];

    protected $validationMessages = [
        'boks' => [
            'required'  => 'Kode boks wajib diisi',
            'is_unique' => 'Kode boks sudah digunakan',
        ],
        'unit_pengolah' => [
            'required' => 'Unit pengolah wajib dipilih'
        ]
    ];

    // =========================
    // QUERY HELPER
    // =========================
    public function byUnit(int $unitId)
    {
        return $this->where('unit_pengolah', $unitId)
                    ->orderBy('boks', 'ASC')
                    ->findAll();
    }
}
