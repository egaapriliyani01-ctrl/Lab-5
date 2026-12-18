<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$sekolah = new Sekolah('SDN 2 Ketapang');
$sekolah->tambahPegawai(new Guru('Ega Apriliani', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Budi Santoso', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Siti Aminah', 25000, 80));

echo "Sekolah: {$sekolah->getNamaSekolah()}\n";
foreach ($sekolah->getDaftarPegawai() as $pegawai) {
    echo "- " . $pegawai->info() . "\n";
}

echo "Total Gaji Semua Pegawai: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

/*
 * Catatan method final:
 * Karena info() di class Pegawai dideklarasikan sebagai `final public function info()`,
 * mencoba meng-override info() pada class anak (seperti Guru) akan menimbulkan:
 * Fatal error: Cannot override final method Pegawai::info()
 */
