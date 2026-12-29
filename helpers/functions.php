<?php

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format(
        $angka, 0, ',', '.'
    );
}

function hitungDiskon(
    float $harga,
    float $persen = 10
): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) !== false;
}

function ringkasTeks(
    string $teks,
    int $panjang = 30
): string {
    return strlen($teks) > $panjang
        ? substr($teks, 0, $panjang) . '...'
        : $teks;
}

function e(string $nilai): string {
    return htmlspecialchars($nilai,ENT_QUOTES, 'UTF-8');
}

?>

