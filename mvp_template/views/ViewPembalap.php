<?php

include_once("KontrakView.php");
include_once("models/Pembalap.php");

class ViewPembalap implements KontrakView
{

    public function __construct()
    {
        // Kosong
    }

    public function tampilPembalap($listPembalap): string
    {
        // 1. Buat baris tabel
        $tbody = '';
        $no = 1;
        foreach ($listPembalap as $pembalap) {
            $tbody .= '<tr>';
            $tbody .= '<td>' . $no++ . '</td>';
            $tbody .= '<td>' . htmlspecialchars($pembalap->getNama()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($pembalap->getTim()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($pembalap->getNegara()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($pembalap->getPoinMusim()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($pembalap->getJumlahMenang()) . '</td>';
            $tbody .= '<td class="actions">
                        <a href="index.php?screen=edit&id=' . $pembalap->getId() . '" class="btn btn-edit">Edit</a>
                        <a href="index.php?action=delete&id=' . $pembalap->getId() . '" class="btn btn-delete" onclick="return confirm(\'Yakin?\')">Hapus</a>
                       </td>';
            $tbody .= '</tr>';
        }

        // 2. Ambil Template
        $templatePath = __DIR__ . '/../templates/skin.html';

        if (!file_exists($templatePath)) {
            return "Error: File template tidak ditemukan di " . $templatePath;
        }

        $template = file_get_contents($templatePath);

        // 3. Replace Placeholder [TABEL_BODY] dengan data rows
        $template = str_replace('[TABEL_BODY]', $tbody, $template);

        // 4. Replace Placeholder [DATA_TOTAL]
        $template = str_replace('[DATA_TOTAL]', count($listPembalap), $template);

        return $template;
    }

    public function tampilFormPembalap($data = null): string
    {
        $templatePath = __DIR__ . '/../templates/form.html';

        if (!file_exists($templatePath)) {
            return "Error: File template form tidak ditemukan di " . $templatePath;
        }

        $template = file_get_contents($templatePath);

        // Default Value (Kosong untuk mode Add)
        $valId = '';
        $valNama = '';
        $valTim = '';
        $valNegara = '';
        $valPoin = '0';
        $valMenang = '0';
        $valAction = 'add';
        $valJudul = 'Tambah Pembalap';

        // Jika Mode Edit, isi variabel dengan data
        if ($data) {
            $valId = $data['id'];
            $valNama = $data['nama'];
            $valTim = $data['tim'];
            $valNegara = $data['negara'];
            $valPoin = $data['poinMusim'];
            $valMenang = $data['jumlahMenang'];
            $valAction = 'edit';
            $valJudul = 'Edit Pembalap';
        }

        // REPLACE DATA KE TEMPLATE (Menggunakan Placeholder [TAG])
        $template = str_replace('[JUDUL]', $valJudul, $template);
        $template = str_replace('[VAL_ACTION]', $valAction, $template);
        $template = str_replace('[VAL_ID]', $valId, $template);
        $template = str_replace('[VAL_NAMA]', $valNama, $template);
        $template = str_replace('[VAL_TIM]', $valTim, $template);
        $template = str_replace('[VAL_NEGARA]', $valNegara, $template);
        $template = str_replace('[VAL_POIN]', $valPoin, $template);
        $template = str_replace('[VAL_MENANG]', $valMenang, $template);

        return $template;
    }
}
?>