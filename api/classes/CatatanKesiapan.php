<?php

class CatatanKesiapan
{
    private int $idCatatan;
    private int $idPermohonan;
    private int $idTu;
    private string $catatan;
    private int $jumlahKursiDisiapkan;
    private string $dibuatPada;

    public function __construct(
        int $idCatatan,
        int $idPermohonan,
        int $idTu,
        string $catatan,
        int $jumlahKursiDisiapkan,
        string $dibuatPada
    ) {
        $this->idCatatan = $idCatatan;
        $this->idPermohonan = $idPermohonan;
        $this->idTu = $idTu;
        $this->catatan = $catatan;
        $this->jumlahKursiDisiapkan = $jumlahKursiDisiapkan;
        $this->dibuatPada = $dibuatPada;
    }

    public function getIdCatatan(): int
    {
        return $this->idCatatan;
    }
    public function getIdPermohonan(): int
{
    return $this->idPermohonan;
}

public function getIdTu(): int
{
    return $this->idTu;
}

public function getDibuatPada(): string
{
    return $this->dibuatPada;
}

    public function getCatatan(): string
    {
        return $this->catatan;
    }

    public function getJumlahKursiDisiapkan(): int
    {
        return $this->jumlahKursiDisiapkan;
    }

    public function ubahCatatan(string $catatan): void
    {
        $this->catatan = $catatan;
    }
}