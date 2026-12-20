<?php

class DokumenPendukung
{
    private int $idDokumen;
    private int $idPermohonan;
    private string $namaDokumen;
    private string $lokasiDokumen;
    private string $tipeDokumen;
    private int $ukuranDokumen;
    private string $diunggahPada;

    public function __construct(
        int $idDokumen,
        int $idPermohonan,
        string $namaDokumen,
        string $lokasiDokumen,
        string $tipeDokumen,
        int $ukuranDokumen,
        string $diunggahPada
    ) {
        $this->idDokumen = $idDokumen;
        $this->idPermohonan = $idPermohonan;
        $this->namaDokumen = $namaDokumen;
        $this->lokasiDokumen = $lokasiDokumen;
        $this->tipeDokumen = $tipeDokumen;
        $this->ukuranDokumen = $ukuranDokumen;
        $this->diunggahPada = $diunggahPada;
    }

    public function getIdDokumen(): int
    {
        return $this->idDokumen;
    }

    public function getNamaDokumen(): string
    {
        return $this->namaDokumen;
    }

    public function getLokasiDokumen(): string
    {
        return $this->lokasiDokumen;
    }

    public function getUkuranDokumen(): int
    {
        return $this->ukuranDokumen;
    }

    public function getIdPermohonan(): int
{
    return $this->idPermohonan;
}

public function getTipeDokumen(): string
{
    return $this->tipeDokumen;
}

public function getDiunggahPada(): string
{
    return $this->diunggahPada;
}
}