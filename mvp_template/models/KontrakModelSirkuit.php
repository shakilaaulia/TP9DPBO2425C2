<?php
interface KontrakModelSirkuit
{
    public function getAllSirkuit(): array;
    public function getSirkuitById($id);
    public function addSirkuit($nama, $negara, $panjang, $tipe): void;
    public function updateSirkuit($id, $nama, $negara, $panjang, $tipe): void;
    public function deleteSirkuit($id): void;
}
?>