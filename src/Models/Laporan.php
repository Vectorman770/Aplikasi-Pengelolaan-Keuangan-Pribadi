<?php
// Class khusus membaca/merangkum data transaksi milik satu user
class Laporan
{
    private Database $db;
    private int $userId;

    public function __construct(Database $db, int $userId)
    {
        $this->db = $db;
        $this->userId = $userId;
    }

    private function jalankan(string $sql, array $param = []): PDOStatement
    {
        $stmt = $this->db->getKoneksi()->prepare($sql);
        $stmt->execute($param);
        return $stmt;
    }

    public function totalPerJenis(): array
    {
        $hasil = ['pemasukan' => 0.0, 'pengeluaran' => 0.0];
        $baris = $this->jalankan(
            "SELECT t.jenis, SUM(t.nominal) AS total
             FROM transaksi t JOIN akun a ON a.id = t.akun_id
             WHERE a.user_id = :uid GROUP BY t.jenis",
            ['uid' => $this->userId]
        )->fetchAll();
        foreach ($baris as $b) {
            $hasil[$b['jenis']] = (float) $b['total'];
        }
        return $hasil;
    }

    public function totalSaldo(): float
    {
        return (float) $this->jalankan(
            "SELECT COALESCE(SUM(saldo), 0) FROM akun WHERE user_id = :uid",
            ['uid' => $this->userId]
        )->fetchColumn();
    }

    public function terbaru(int $limit = 5): array
    {
        return $this->semua(null, null, max(1, $limit));
    }

    public function semua(?string $jenis = null, ?string $bulan = null, ?int $limit = null): array
    {
        $sql = "SELECT t.*, a.nama AS akun, k.nama AS kategori
                FROM transaksi t
                JOIN akun a ON a.id = t.akun_id
                JOIN kategori k ON k.id = t.kategori_id
                WHERE a.user_id = :uid";
        $param = ['uid' => $this->userId];
        if ($jenis) {
            $sql .= " AND t.jenis = :jenis";
            $param['jenis'] = $jenis;
        }
        if ($bulan) {
            $sql .= " AND DATE_FORMAT(t.tanggal, '%Y-%m') = :bulan";
            $param['bulan'] = $bulan;
        }
        $sql .= " ORDER BY t.tanggal DESC, t.id DESC";
        if ($limit) {
            $sql .= " LIMIT " . (int) $limit;
        }
        return $this->jalankan($sql, $param)->fetchAll();
    }

    public function pengeluaranPerKategori(): array
    {
        return $this->jalankan(
            "SELECT k.nama, SUM(t.nominal) AS total
             FROM transaksi t
             JOIN akun a ON a.id = t.akun_id
             JOIN kategori k ON k.id = t.kategori_id
             WHERE t.jenis = 'pengeluaran' AND a.user_id = :uid
             GROUP BY k.id, k.nama
             ORDER BY total DESC",
            ['uid' => $this->userId]
        )->fetchAll();
    }
}
