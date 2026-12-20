
<?php

class TU extends Pengguna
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
            'TU',
            $idUnit,
            $statusAkun,
            $fotoProfil,
            $dibuatPada,
            $diperbaruiPada
        );
    }

    public function catatKesiapanAula(): void
    {
        // Proses pencatatan kesiapan aula
    }

    public function kelolaDataAula(): void
    {
        // Proses pengelolaan data aula
    }

    public function getHakAkses(): array
    {
        return [
            'kelolaPermohonan',
            'kelolaDataAula',
            'catatKesiapanAula',
            'kelolaDokumen'
        ];
    }
}