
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

    public function setujuiPermohonan(Permohonan $permohonan, string $waktu): void
    {
        $permohonan->setujui($waktu);
    }

    public function tolakPermohonan(Permohonan $permohonan, string $alasan, string $waktu): void
    {
        $permohonan->tolak($alasan, $waktu);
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