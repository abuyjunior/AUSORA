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

    /** Membentuk objek Aula dari satu baris hasil query database. */
    public static function dariArray(array $data): self
    {
        return new self(
            (int) ($data['id_aula'] ?? 0),
            trim((string) ($data['nama_aula'] ?? '')),
            (int) ($data['kapasitas_maksimal'] ?? 0),
            (int) ($data['jumlah_kursi'] ?? 0),
            (string) ($data['diperbarui_pada'] ?? date('Y-m-d H:i:s'))
        );
    }

    /** Memperbarui data aula setelah validasi aturan domain. */
    public function ubahData(
        string $namaAula,
        int $kapasitasMaksimal,
        int $jumlahKursi,
        string $diperbaruiPada
    ): void {
        $namaAula = trim($namaAula);
        if (mb_strlen($namaAula) < 3) {
            throw new InvalidArgumentException('Nama aula minimal 3 karakter.');
        }
        if ($kapasitasMaksimal < 1 || $kapasitasMaksimal > 100000) {
            throw new InvalidArgumentException('Kapasitas aula tidak valid.');
        }
        if ($jumlahKursi < 1 || $jumlahKursi > $kapasitasMaksimal) {
            throw new InvalidArgumentException('Jumlah kursi harus minimal 1 dan tidak boleh melebihi kapasitas.');
        }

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