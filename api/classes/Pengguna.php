
<?php

abstract class Pengguna
{
    private int $idPengguna;
    private ?int $idUnit;
    private string $namaLengkap;
    private string $email;
    private string $kataSandiHash;
    private string $peran;
    private string $statusAkun;
    private ?string $fotoProfil;
    private ?string $dibuatPada;
    private ?string $diperbaruiPada;

    public function __construct(
        int $idPengguna,
        string $namaLengkap,
        string $email,
        string $kataSandiHash,
        string $peran,
        ?int $idUnit = null,
        string $statusAkun = 'Aktif',
        ?string $fotoProfil = null,
        ?string $dibuatPada = null,
        ?string $diperbaruiPada = null
    ) {
        $this->idPengguna = $idPengguna;
        $this->idUnit = $idUnit;
        $this->namaLengkap = $namaLengkap;
        $this->email = $email;
        $this->kataSandiHash = $kataSandiHash;
        $this->peran = $peran;
        $this->statusAkun = $statusAkun;
        $this->fotoProfil = $fotoProfil;
        $this->dibuatPada = $dibuatPada;
        $this->diperbaruiPada = $diperbaruiPada;
    }

    public function getIdPengguna(): int
    {
        return $this->idPengguna;
    }

    public function getIdUnit(): ?int
    {
        return $this->idUnit;
    }

    public function getNamaLengkap(): string
    {
        return $this->namaLengkap;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPeran(): string
    {
        return $this->peran;
    }

    public function getStatusAkun(): string
    {
        return $this->statusAkun;
    }

    public function getFotoProfil(): ?string
    {
        return $this->fotoProfil;
    }

    public function setNamaLengkap(string $namaLengkap): void
    {
        $this->namaLengkap = $namaLengkap;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setStatusAkun(string $statusAkun): void
    {
        if (!in_array($statusAkun, ['Aktif', 'Nonaktif'], true)) {
            throw new InvalidArgumentException('Status akun tidak valid.');
        }

        $this->statusAkun = $statusAkun;
    }

    public function setFotoProfil(?string $fotoProfil): void
    {
        $this->fotoProfil = $fotoProfil;
    }

    abstract public function getHakAkses(): array;
}