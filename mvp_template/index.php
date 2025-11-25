<?php

// --- LOAD MODELS & DB ---
include_once("models/DB.php");

// PEMBALAP
include_once("models/TabelPembalap.php");
include_once("views/ViewPembalap.php");
include_once("presenters/PresenterPembalap.php");

// SIRKUIT (MODULE BARU)
include_once("models/TabelSirkuit.php");
include_once("views/ViewSirkuit.php");
include_once("presenters/PresenterSirkuit.php");

// Cek Modul apa yang diminta (Default: pembalap)
$modul = isset($_GET['modul']) ? $_GET['modul'] : 'pembalap';

if ($modul == 'sirkuit') {

    // --- LOGIKA SIRKUIT ---
    $tabelSirkuit = new TabelSirkuit('localhost', 'mvp_db', 'root', '');
    $viewSirkuit = new ViewSirkuit();
    $presenter = new PresenterSirkuit($tabelSirkuit, $viewSirkuit);

    // 1. Handle POST (Simpan)
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $presenter->prosesTambah($_POST['nama'], $_POST['negara'], $_POST['panjang'], $_POST['tipe']);
        } elseif ($_POST['action'] == 'edit') {
            $presenter->prosesUbah($_POST['id'], $_POST['nama'], $_POST['negara'], $_POST['panjang'], $_POST['tipe']);
        }
        header("Location: index.php?modul=sirkuit");
        exit();
    }
    // 2. Handle DELETE
    elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $presenter->prosesHapus($_GET['id']);
        header("Location: index.php?modul=sirkuit");
        exit();
    }
    // 3. Handle Tampilan Form
    elseif (isset($_GET['screen'])) {
        if ($_GET['screen'] == 'add') {
            echo $presenter->prosesTampilForm();
        } elseif ($_GET['screen'] == 'edit') {
            echo $presenter->prosesTampilForm($_GET['id']);
        }
    }
    // 4. Handle Tampilan List
    else {
        echo $presenter->prosesTampilList();
    }

} else {

    // --- LOGIKA PEMBALAP (YANG LAMA) ---
    // (Saya persingkat disini, gunakan kode index.php Anda sebelumnya untuk bagian ini)
    // Pastikan link di template pembalap Anda ditambah: <a href="index.php?modul=sirkuit">Ke Sirkuit</a>

    $tabelPembalap = new TabelPembalap('localhost', 'mvp_db', 'root', '');
    $viewPembalap = new ViewPembalap();
    $presenter = new PresenterPembalap($tabelPembalap, $viewPembalap);

    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $presenter->tambahPembalap($_POST['nama'], $_POST['tim'], $_POST['negara'], $_POST['poinMusim'], $_POST['jumlahMenang']);
        } elseif ($_POST['action'] == 'edit') {
            $presenter->ubahPembalap($_POST['id'], $_POST['nama'], $_POST['tim'], $_POST['negara'], $_POST['poinMusim'], $_POST['jumlahMenang']);
        }
        header("Location: index.php");
        exit();
    } elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $presenter->hapusPembalap($_GET['id']);
        header("Location: index.php");
        exit();
    } elseif (isset($_GET['screen'])) {
        if ($_GET['screen'] == 'add')
            echo $presenter->tampilkanFormPembalap(null);
        elseif ($_GET['screen'] == 'edit')
            echo $presenter->tampilkanFormPembalap($_GET['id']);
    } else {
        echo $presenter->tampilkanPembalap();
    }
}
?>