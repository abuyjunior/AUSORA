
<?php

class Pemohon extends Pengguna
{
    public function __construct(
        int $idPengguna,
        string $namaLengkap,
        string $email,
        string $kataSandiHash,
        ?int $idUnit = null,
        string $statusAkun = 'Aktif',
        ?string $fotoProfil = null,
        ?string $dibuatPada = null,
        ?string $diperbaruiPada = null
    ) {
        parent::__construct(
            $idPengguna,
            $namaLengkap,
            $email,
            $kataSandiHash,
            'Pemohon',
            $idUnit,
            $statusAkun,
            $fotoProfil,
            $dibuatPada,
            $diperbaruiPada
        );
    }

    public function ajukanPeminjaman(): void
    {
        // Proses pengajuan peminjaman
    }

    public function getHakAkses(): array
    {
        return [
            'ajukanPeminjaman',
            'lihatRiwayatPermohonan',
            'kelolaProfil'
        ];
    }
}