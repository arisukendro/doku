<?php

if (!function_exists('terbilang')) {

    function terbilang($nilai)
    {
        $nilai = abs((int)$nilai);

        if ($nilai == 0) {
            return 'nol';
        }

        return trim(_penyebut($nilai));
    }

    function _penyebut($nilai)
    {
        $huruf = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan',
            'sepuluh', 'sebelas'
        ];

        if ($nilai < 12) {
            return ' ' . $huruf[$nilai];
        } elseif ($nilai < 20) {
            return _penyebut($nilai - 10) . ' belas';
        } elseif ($nilai < 100) {
            return _penyebut(floor($nilai / 10)) . ' puluh' .
                   _penyebut($nilai % 10);
        } elseif ($nilai < 200) {
            return ' seratus' .
                   _penyebut($nilai - 100);
        } elseif ($nilai < 1000) {
            return _penyebut(floor($nilai / 100)) . ' ratus' .
                   _penyebut($nilai % 100);
        } elseif ($nilai < 2000) {
            return ' seribu' .
                   _penyebut($nilai - 1000);
        } elseif ($nilai < 1000000) {
            return _penyebut(floor($nilai / 1000)) . ' ribu' .
                   _penyebut($nilai % 1000);
        } elseif ($nilai < 1000000000) {
            return _penyebut(floor($nilai / 1000000)) . ' juta' .
                   _penyebut($nilai % 1000000);
        } elseif ($nilai < 1000000000000) {
            return _penyebut(floor($nilai / 1000000000)) . ' miliar' .
                   _penyebut($nilai % 1000000000);
        } else {
            return _penyebut(floor($nilai / 1000000000000)) . ' triliun' .
                   _penyebut($nilai % 1000000000000);
        }
    }
}
