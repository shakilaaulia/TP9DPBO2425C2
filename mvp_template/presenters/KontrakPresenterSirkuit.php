<?php
interface KontrakPresenterSirkuit
{
    public function prosesTampilList();
    public function prosesTampilForm($id = null);
    public function prosesTambah($nama, $negara, $panjang, $tipe);
    public function prosesUbah($id, $nama, $negara, $panjang, $tipe);
    public function prosesHapus($id);
}
?>