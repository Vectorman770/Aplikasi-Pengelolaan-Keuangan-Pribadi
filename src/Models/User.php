<?php
class User
{
    private Database $db;
    private ?int $id = null;
    private string $nama = '';
    private string $email = '';

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    // Mendaftarkan pengguna baru, mengembalikan ID-nya
    public function daftar(string $nama, string $email, string $password): int
    {
        $nama = trim($nama);
        $email = strtolower(trim($email));

        if ($nama === '') {
            throw new Exception('Nama tidak boleh kosong');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Format email tidak valid');
        }
        if (strlen($password) < 6) {
            throw new Exception('Password minimal 6 karakter');
        }
        if ($this->emailTerdaftar($email)) {
            throw new Exception('Email sudah terdaftar');
        }

        $stmt = $this->db->getKoneksi()->prepare(
            "INSERT INTO users (nama, email, password) VALUES (:nama, :email, :password)"
        );
        $stmt->execute([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT), // password tidak pernah disimpan polos
        ]);

        $this->id = (int) $this->db->getKoneksi()->lastInsertId();
        $this->nama = $nama;
        $this->email = $email;
        return $this->id;
    }

    public function login(string $email, string $password): self
    {
        $stmt = $this->db->getKoneksi()->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            throw new AutentikasiGagalException('Email atau password salah');
        }

        $this->id = (int) $row['id'];
        $this->nama = $row['nama'];
        $this->email = $row['email'];
        return $this;
    }

    private function emailTerdaftar(string $email): bool
    {
        $stmt = $this->db->getKoneksi()->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getId(): ?int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getEmail(): string { return $this->email; }
}
