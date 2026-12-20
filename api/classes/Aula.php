<?php

class Aula
{
    private int $idAula;
    private string $namaAula;
    private int $kapasitasMaksimal;
    private int $jumlahKursi;
    private string $diperbaruiPada;

    public function __construct(
        int $idAula,
        string $namaAula,
        int $kapasitasMaksimal,
        int $jumlahKursi,
        string $diperbaruiPada
    ) {
        $this->idAula = $idAula;
        $this->namaAula = $namaAula;
        $this->kapasitasMaksimal = $kapasitasMaksimal;
        $this->jumlahKursi = $jumlahKursi;
        $this->diperbaruiPada = $diperbaruiPada;
    }

    public function getIdAula(): int
    {
        return $this->idAula;
    }

    public function getNamaAula(): string
    {
        return $this->namaAula;
    }

    public function getKapasitasMaksimal(): int
    {
        return $this->kapasitasMaksimal;
    }

    public function getJumlahKursi(): int
    {
        return $this->jumlahKursi;
    }

    public function setJumlahKursi(int $jumlahKursi): void
    {
        $this->jumlahKursi = $jumlahKursi;
    }

    public function getDiperbaruiPada(): string
{
    return $this->diperbaruiPada;
}
}