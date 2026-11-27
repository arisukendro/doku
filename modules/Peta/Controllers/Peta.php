<?php

namespace Modules\Peta\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Peta\Models\WilayahModel;

class Peta extends BaseController
{
    public function index()
    {
        return view('Modules\Peta\Views\index', [
            'title' => 'Peta Wilayah'
        ]);
    }


public function importGeojson()
{
    $filePath = FCPATH . 'assets/geo/cilacap.geojson';

    if (!file_exists($filePath)) {
        return "File tidak ditemukan.";
    }

    $json = file_get_contents($filePath);
    $data = json_decode($json, true);

    if (!$data || !isset($data['features'])) {
        return "Format GeoJSON tidak valid.";
    }

    $model = new WilayahModel();
    $inserted = 0;

    foreach ($data['features'] as $feature) {

        $desa      = trim($feature['properties']['NAMOBJ'] ?? '');
        $kecamatan = trim($feature['properties']['WADMKC'] ?? '');
        $kabupaten = trim($feature['properties']['WADMKK'] ?? '');

        if (!$desa || !$kecamatan) continue;

        // cek duplikat
        $exists = $model
            ->where('desa', $desa)
            ->where('kecamatan', $kecamatan)
            ->first();

        if (!$exists) {
            $model->insert([
                'desa'      => $desa,
                'kecamatan' => $kecamatan,
                'kabupaten' => $kabupaten
            ]);
            $inserted++;
        }
    }

    return "Import selesai. Data baru ditambahkan: {$inserted}";
}

}
