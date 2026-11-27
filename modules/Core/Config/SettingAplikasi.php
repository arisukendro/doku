<?php

namespace Modules\Core\Config;
use CodeIgniter\Config\BaseConfig;

class SettingAplikasi extends BaseConfig
{


    public string $instansi = 'Komisi Pemilihan Umum';
    public string $kabKota = 'Kabupaten Cilacap';
    public string $alamat = 'Jln MT Haryono No. 75 Kel. Donan, Kec. Cilacap Tengah';
    public string $ibuKota = 'Cilacap';


    public string $namaAplikasi = 'Doku';
    public string $versi = '1.0.0';

    public string $logo = '/assets/img/logo.png';

    /**
     * Mode tampilan
     */
    public string $tema = 'default';
}

