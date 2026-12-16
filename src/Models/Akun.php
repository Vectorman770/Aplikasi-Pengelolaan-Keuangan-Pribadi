<?php
class Akun
{
    private Database $db;
    private int $userId;          // Association: akun milik seorang user
    private ?int $id = null;
    private string $nama = '';
    private float $saldo = 0;

    public function __construct(Database $db, int $userId)
    {
        $this->db = $db;
        $this->userId = $userId;
    }

    public function muat(int $id): self
    {
        $stmt = $this->db->getKoneksi()->prepare("SELECT * FROM akun WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $this->userId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new Exception("Akun dengan ID $id tidak ditemukan");
        }
        $this->id = (int) $row['id'];
        $this->nama = $row['nama'];
        $this->saldo = (float) $row['saldo'];
        return $this;
    }

    public function semua(): array
    {
        $stmt = $this->db->getKoneksi()->prepare("SELECT * FROM akun WHERE user_id = :uid ORDER BY nama");
        $stmt->execute(['uid' => $this->userId]);
        return $stmt->fetchAll();
    }

    public function tambah(string $nama, float $saldoAwal = 0): bool
    {
        $stmt = $this->db->getKoneksi()->prepare(
            "INSERT INTO akun (user_id, nama, saldo) VALUES (:uid, :nama, :saldo)"
        );
        return $stmt->execute(['uid' => $this->userId, 'nama' => $nama, 'saldo' => $saldoAwal]);
    }

    public function ubahSaldo(float $selisih): void
    {
        $stmt = $this->db->getKoneksi()->prepare("UPDATE akun SET saldo = saldo + :selisih WHERE id = :id");
        $stmt->execute(['selisih' => $selisih, 'id' => $this->id]);
        $this->saldo += $selisih;
    }

    public function getId(): ?int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getSaldo(): float { return $this->saldo; }
}
