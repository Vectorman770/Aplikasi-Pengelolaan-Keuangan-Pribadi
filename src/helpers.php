<?php
// Fungsi bantu kecil untuk tampilan

function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function setPesan(string $tipe, string $pesan): void
{
    $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $pesan];
}

function ambilPesan(): ?array
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $pesan;
}
