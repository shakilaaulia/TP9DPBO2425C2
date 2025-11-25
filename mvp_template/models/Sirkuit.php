<?php
class Sirkuit
{
    private $id;
    private $nama;
    private $negara;
    private $panjang;
    private $tipe;

    public function __construct($id, $nama, $negara, $panjang, $tipe)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->negara = $negara;
        $this->panjang = $panjang;
        $this->tipe = $tipe;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }
    public function getNama()
    {
        return $this->nama;
    }
    public function getNegara()
    {
        return $this->negara;
    }
    public function getPanjang()
    {
        return $this->panjang;
    }
    public function getTipe()
    {
        return $this->tipe;
    }
}
?>