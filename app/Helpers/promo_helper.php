<?php

function hitung_biaya_jasa($total_harga) {
    if ($total_harga <= 10000000) {
        return $total_harga * 0.01;
    } else {
        return $total_harga * 0.02;
    }
}

function hitung_diskon_voucher($total_harga, $voucher_code) {
    $voucher_code = strtoupper(trim($voucher_code));
    $diskon = 0;
    
    if ($voucher_code === 'PROMO2025') {
        $diskon = 0.10;
    } elseif ($voucher_code === 'PROMO2026') {
        $diskon = 0.15;
    } elseif ($voucher_code === 'AKHIRTAHUN') {
        $diskon = 0.25;
    }
    
    return $total_harga * $diskon; 
}

function hitung_free_mouse($total_harga) {
    if ($total_harga >= 15000000) {
        return 150000;
    }
    return 0;
}