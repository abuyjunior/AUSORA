<?php

class Permohonan
{
    private int $idPermohonan;
    private int $idPemohon;
    private int $idAula;
    private string $namaKegiatan;
    private string $tanggalPeminjaman;
    private string $jamMulai;
    private string $jamSelesai;
    private int $jumlahPeserta;
    private int $jumlahKursiDiajukan;
    private string $status;
    private ?int $idTuPenerus;
    private ?string $waktuDiteruskan;
    private ?string $waktuDibatalkan;
    private string $dibuatPada;
    private string $diperbaruiPada;

    public function __construct(
        int $idPermohonan,
        int $idPemohon,
        int $idAula,
        string $namaKegiatan,
        string $tanggalPeminjaman,
        string $jamMulai,
        string $jamSelesai,
        int $jumlahPeserta,
        int $jumlahKursiDiajukan,
        string $status,
        ?int $idTuPenerus,
        ?string $waktuDiteruskan,
        ?string $waktuDibatalkan,
        string $dibuatPada,
        string $diperbaruiPada
    ) {
        $this->idPermohonan = $idPermohonan;
        $this->idPemohon = $idPemohon;
        $this->idAula = $idAula;
        $this->namaKegiatan = $namaKegiatan;
        $this->tanggalPeminjaman = $tanggalPeminjaman;
        $this->jamMulai = $jamMulai;
        $this->jamSelesai = $jamSelesai;
        $this->jumlahPeserta = $jumlahPeserta;
        $this->jumlahKursiDiajukan = $jumlahKursiDiajukan;
        $this->status = $status;
        $this->idTuPenerus = $idTuPenerus;
        $this->waktuDiteruskan = $waktuDiteruskan;
        $this->waktuDibatalkan = $waktuDibatalkan;
        $this->dibuatPada = $dibuatPada;
        $this->diperbaruiPada = $diperbaruiPada;
    }

    public function getIdPermohonan(): int
    {
        return $this->idPermohonan;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function ubahStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getIdPemohon(): int
    {
        return $this->idPemohon;
    }

    public function getIdAula(): int
    {
        return $this->idAula;
    }
}