<?php

if (!function_exists('hitung_biaya_admin')) {
    /**
     * <= 20jt  => 0.5%
     * > 20jt   => 0.75%
     */
    function hitung_biaya_admin(float $total_harga): float
    {
        $tarif = ($total_harga <= 20000000) ? 0.005 : 0.0075;
        return round($total_harga * $tarif);
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    /**
     * Diskon dihitung dari total harga SEBELUM biaya admin & cashback.
     */
    function hitung_diskon_kupon(float $total_harga, ?string $kupon_code): float
    {
        $daftar_kupon = [
            'HEMAT' => 0.15,
            'SUPER' => 0.20,
        ];

        $kode = strtoupper(trim($kupon_code ?? ''));

        if ($kode === '' || !array_key_exists($kode, $daftar_kupon)) {
            return 0;
        }

        return round($total_harga * $daftar_kupon[$kode]);
    }
}

if (!function_exists('hitung_cashback')) {
    /**
     * Cashback 2% jika total harga pembelian > 10jt.
     */
    function hitung_cashback(float $total_harga): float
    {
        if ($total_harga <= 10000000) {
            return 0;
        }

        return round($total_harga * 0.02);
    }
}

if (!function_exists('is_kupon_valid')) {
    function is_kupon_valid(?string $kupon_code): bool
    {
        $daftar_kupon = ['HEMAT', 'SUPER'];
        return in_array(strtoupper(trim($kupon_code ?? '')), $daftar_kupon, true);
    }
}