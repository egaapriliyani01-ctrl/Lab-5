<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function __construct(
        private string $namaSekolah,
    ) {}

    public function tambahPegawai(Pegawai $pegawai): void
    {
        $this->daftarPegawai[] = $pegawai;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    /** @return Pegawai[] */
    public function getDaftarPegawai(): array
    {
        return $this->daftarPegawai;
    }

    public function getNamaSekolah(): string
    {
        return $this->namaSekolah;
    }
}
