<?php

class Unit
{
    private int $idUnit;
    private string $namaUnit;

    public function __construct(
        int $idUnit,
        string $namaUnit
    ) {
        $this->idUnit = $idUnit;
        $this->namaUnit = $namaUnit;
    }

    public function getIdUnit(): int
    {
        return $this->idUnit;
    }

    public function getNamaUnit(): string
    {
        return $this->namaUnit;
    }

    public function setNamaUnit(string $namaUnit): void
    {
        $this->namaUnit = $namaUnit;
    }
}