<?php

use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;
use Modules\Kepegawaian\Models\PegawaiModel;


/**
 * KOP TENGAH : Semua dokumen ketua, Sekretaris: surat tugas, dll 
 * Sumber : PKPU 8 2021
 */
if (! function_exists('kop_tengah')) {
    function kop_tengah()
    {
        $cfg = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->first();
        if (! $cfg) {
            return '';
        }

        return '
        <table width="100%" border="0" cellspacing="0" cellpadding="1">
            <tr>
                <td width="100%" align="center">
                    <img src="'.FCPATH.'assets/images/logo.png" height="70">
                </td>
            </tr>
            <tr> 
                <td style="font-family: Tahoma; font-size:12pt; font-weight:bold; text-align:center;">
                    KOMISI PEMILIHAN UMUM
                </td>
            </tr>
            <tr> 
                <td style="font-family: Tahoma; font-size:12pt; font-weight:bold; text-align:center;">
                    '.strtoupper($cfg['kabkota']).'
                </td>
            </tr>
        </table>
        ';
    }
}

/**
 * KOP SURAT KHUSUS CETAK PDF
 */
if (! function_exists('kop_cetak')) {
    function kop_cetak()
    {
        $cfg = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->first();
        if (! $cfg) {
            return '';
        }

        return '
        <div style="border:none; margin:0; padding:0;">
            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:none;border-collapse:collapse; margin:0; padding:0;">
                <tr style="border:none;">
                    <td width="16%" valign="top" style="border:none;" align="left">
                        <img src="'.FCPATH.'assets/images/logo.png" height="70">
                    </td>
                    <td valign="top" width="68%" style="border:none;">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:none;border-collapse:collapse;">
                            <tr style="border:none;">
                                <td style="border:none; font-size:14pt; font-weight:bold; text-align:center;" width="100%">
                                    KOMISI PEMILIHAN UMUM
                                </td>
                            </tr>
                            <tr style="border:none;">
                                <td style="border:none; font-size:14pt; font-weight:bold; text-align:center;" width="100%">
                                    '.strtoupper($cfg['kabkota']).'
                                </td>
                            </tr>
                            <tr style="border:none;">
                                <td style="border:none; text-align:center; font-size:11pt;" width="100%">
                                    '.$cfg['alamat'].'<br>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="16%" style="border:none;"></td>
                </tr>
                <tr style="border:none;">
                    <td width="50%" style="border:none; font-size:11px">Website: '.$cfg['website'] . '</td>
                    <td width="50%" style="border:none; font-size:11px" align="right">Email: '.$cfg['email'] . '</td>
                </tr>
                <tr style="border:none;">
                    <td colspan="2" width="100%" style="border:none; padding-top:2px;">
                        <div style="border-top:1.2px solid #000; margin:0; padding:0; line-height:0;"></div>
                    </td>
                </tr>
            </table>
        </div>
        ';
    }
}

/**
 * KOP KHUSUS FORMULIR PPID
 */
if (! function_exists('kop_ppid')) {
    function kop_ppid(string $mode = 'html')
    {
        $cfg = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->first();
        if (! $cfg) {
            return '';
        }

        $logoPath = $mode === 'pdf'
            ? FCPATH . 'assets/images/logo.png'
            : base_url('assets/images/logo.png');

        return '
        <div style="border:none; margin:0; padding:0 0 8px 0;">
            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border:none;border-collapse:collapse;">
                <tr style="border:none;">
                    <td width="18%" valign="top" style="border:none;" align="left">
                        <img src="'.$logoPath.'" height="62">
                    </td>
                    <td width="64%" valign="top" style="border:none; text-align:center;">
                        <div style="font-size:15pt; font-weight:bold; letter-spacing:.2px;">PEJABAT PENGELOLA INFORMASI DAN DOKUMENTASI</div>
                        <div style="font-size:11pt; font-weight:bold; margin-top:2px;">KOMISI PEMILIHAN UMUM '.strtoupper($cfg['kabkota']).'</div>
                        <div style="font-size:10pt; margin-top:4px;">'.$cfg['alamat'].'</div>
                        <div style="font-size:10pt;">Website: '.$cfg['website'].' | Email: '.$cfg['email'].'</div>
                    </td>
                    <td width="18%" style="border:none;"></td>
                </tr>
                <tr style="border:none;">
                    <td colspan="3" style="padding-top:6px; border:none;">
                        <div style="border-top:1.2px solid #000; line-height:0;"></div>
                    </td>
                </tr>
            </table>
        </div>
        ';
    }
}


/**
 * TANDA TANGAN CETAK PDF
 * Berdasarkan ID PEGAWAI
 * <?= ttd_cetak_by_id(3, '10 Januari 2026') ?>
 */
if (! function_exists('ttd_cetak_by_id')) {
    function ttd_cetak_by_id(
        int $pegawaiId,
        ?string $tanggal = null,
        ?string $kota = null
    ) {
        $pegawai = (new PegawaiModel())->getWithRelations($pegawaiId);
        if (! $pegawai) {
            return '';
        }

        $tanggal = $tanggal ?? date('d F Y');
        $kota    = $kota ?? 'Setting dulu nama kota';

        return '
        <table width="100%" style="margin-top:40px;">
            <tr>
                <td width="60%"></td>
                <td width="40%" align="center">
                    '.$kota.', '.$tanggal.'<br>
                    '.$pegawai['nama_jabatan'].',<br><br><br><br>
                    <strong><u>'.$pegawai['nama'].'</u></strong>
                </td>
            </tr>
        </table>
        ';
    }

    
}
