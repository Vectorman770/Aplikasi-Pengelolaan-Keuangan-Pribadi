<?php
interface TransaksiInterface
{
    public function simpan(): bool;
    public function hitungDampakSaldo(): float;
    public function getJenis(): string;
}