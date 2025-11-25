<?php
include_once(__DIR__ . "/KontrakPresenterSirkuit.php");
include_once(__DIR__ . "/../models/Sirkuit.php");

class PresenterSirkuit implements KontrakPresenterSirkuit
{
    private $model;
    private $view;

    public function __construct($model, $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    public function prosesTampilList()
    {
        $data = $this->model->getAllSirkuit();
        // Konversi array DB ke Object Sirkuit
        $listObjek = [];
        foreach ($data as $d) {
            $listObjek[] = new Sirkuit($d['id'], $d['nama'], $d['negara'], $d['panjang_km'], $d['tipe']);
        }
        return $this->view->tampilListSirkuit($listObjek);
    }

    public function prosesTampilForm($id = null)
    {
        if ($id) {
            $data = $this->model->getSirkuitById($id);
            return $this->view->tampilFormSirkuit($data);
        }
        return $this->view->tampilFormSirkuit(null);
    }

    public function prosesTambah($nama, $negara, $panjang, $tipe)
    {
        $this->model->addSirkuit($nama, $negara, $panjang, $tipe);
    }

    public function prosesUbah($id, $nama, $negara, $panjang, $tipe)
    {
        $this->model->updateSirkuit($id, $nama, $negara, $panjang, $tipe);
    }

    public function prosesHapus($id)
    {
        $this->model->deleteSirkuit($id);
    }
}
?>