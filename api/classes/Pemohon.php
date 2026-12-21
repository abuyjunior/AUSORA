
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
        // Pengajuan baru diproses oleh PermohonanService dan repository.
    }

    public function batalkanPermohonan(Permohonan $permohonan, string $waktu): void
    {
        if ($permohonan->getIdPemohon() !== $this->getIdPengguna()) {
            throw new DomainException('Permohonan tidak ditemukan.');
        }
        $permohonan->batalkan($waktu);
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