<?php
class Kategori
{
    private Database $db;
    private int $userId;
    private ?int $id = null;
    private string $nama = '';
    private string $jenis = '';

    public function __construct(Database $db, int $userId)
    {
        $this->db = $db;
        $this->userId = $userId;
    }

    public function muat(int $id): self
    {
        $stmt = $this->db->getKoneksi()->prepare("SELECT * FROM kategori WHERE id = :id AND user_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $this->userId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new Exception("Kategori dengan ID $id tidak ditemukan");
        }
        $this->id = (int) $row['id'];
        $this->nama = $row['nama'];
        $this->jenis = $row['jenis'];
        return $this;
    }

    public function semua(?string $jenis = null): array
    {
        $sql = "SELECT * FROM kategori WHERE user_id = :uid";
        $param = ['uid' => $this->userId];
        if ($jenis) {
            $sql .= " AND jenis = :jenis";
            $param['jenis'] = $jenis;
        }
        $stmt = $this->db->getKoneksi()->prepare($sql . " ORDER BY jenis, nama");
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    public function tambah(string $nama, string $jenis): bool
    {
        $stmt = $this->db->getKoneksi()->prepare(
            "INSERT INTO kategori (user_id, nama, jenis) VALUES (:uid, :nama, :jenis)"
        );
        return $stmt->execute(['uid' => $this->userId, 'nama' => $nama, 'jenis' => $jenis]);
    }

    public function getId(): ?int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getJenis(): string { return $this->jenis; }
}
