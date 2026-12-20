
<?php

class KepalaUnit extends Pengguna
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
            'Kepala_Unit',
            $idUnit,
            $statusAkun,
            $fotoProfil,
            $dibuatPada,
            $diperbaruiPada
        );
    }

    public function setujuiPermohonan(): void
    {
        // Proses persetujuan permohonan
    }

    public function tolakPermohonan(): void
    {
        // Proses penolakan permohonan
    }

    public function getHakAkses(): array
    {
        return [
            'lihatPermohonan',
            'setujuiPermohonan',
            'tolakPermohonan'
        ];
    }
}