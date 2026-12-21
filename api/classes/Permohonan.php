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

    public function teruskan(int $idTu, string $waktu): void
    {
        if ($this->status !== 'Menunggu') {
            throw new DomainException('Hanya permohonan berstatus Menunggu yang dapat diteruskan.');
        }
        if ($idTu < 1) {
            throw new InvalidArgumentException('ID petugas TU tidak valid.');
        }
        $this->status = 'Diteruskan';
        $this->idTuPenerus = $idTu;
        $this->waktuDiteruskan = $waktu;
        $this->diperbaruiPada = $waktu;
    }

    public function setujui(string $waktu): void
    {
        if ($this->status !== 'Diteruskan') {
            throw new DomainException('Hanya permohonan berstatus Diteruskan yang dapat disetujui.');
        }
        $this->status = 'Disetujui';
        $this->diperbaruiPada = $waktu;
    }

    public function tolak(string $alasan, string $waktu): void
    {
        if ($this->status !== 'Diteruskan') {
            throw new DomainException('Hanya permohonan berstatus Diteruskan yang dapat ditolak.');
        }
        if (trim($alasan) === '') {
            throw new InvalidArgumentException('Alasan penolakan wajib diisi.');
        }
        $this->status = 'Ditolak';
        $this->diperbaruiPada = $waktu;
    }

    public function batalkan(string $waktu): void
    {
        if ($this->status !== 'Menunggu') {
            throw new DomainException('Hanya permohonan berstatus Menunggu yang dapat dibatalkan.');
        }
        $this->status = 'Dibatalkan';
        $this->waktuDibatalkan = $waktu;
        $this->diperbaruiPada = $waktu;
    }
}