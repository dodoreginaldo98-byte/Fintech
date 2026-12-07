<?php

use Carbon\Carbon;

if (!function_exists('format_rupiah')) {
    /**
     * Mengubah angka menjadi format mata uang Rupiah (contoh: Rp 1.250.000)
     */
    function format_rupiah($angka): string
    {
        if ($angka === null || $angka === '') {
            return 'Rp 0';
        }
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('format_tanggal')) {
    /**
     * Mengubah tanggal menjadi format d-m-Y (contoh: 06-12-2026)
     */
    function format_tanggal($tanggal): string
    {
        if (empty($tanggal)) {
            return '-';
        }
        return Carbon::parse($tanggal)->format('d-m-Y');
    }
}