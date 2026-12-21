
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

    public function catatKesiapanAula(Permohonan $permohonan, CatatanKesiapan $catatan, string $waktu): void
    {
        if ($catatan->getIdPermohonan() !== $permohonan->getIdPermohonan()) {
            throw new DomainException('Catatan kesiapan tidak sesuai dengan permohonan.');
        }
        if ($catatan->getIdTu() !== $this->getIdPengguna()) {
            throw new DomainException('Petugas TU tidak sesuai dengan catatan kesiapan.');
        }
        $permohonan->teruskan($this->getIdPengguna(), $waktu);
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