<?php
// Class khusus mengelola sesi login (Single Responsibility)
class Auth
{
    public static function masuk(User $user): void
    {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_nama'] = $user->getNama();
    }

    public static function keluar(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_nama']);
        session_regenerate_id(true);
    }

    public static function sudahLogin(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function idUser(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    public static function namaUser(): string
    {
        return (string) ($_SESSION['user_nama'] ?? '');
    }
}
