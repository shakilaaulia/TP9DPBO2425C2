<?php
include_once("KontrakViewSirkuit.php");

class ViewSirkuit implements KontrakViewSirkuit
{

    public function tampilListSirkuit($data): string
    {
        $tbody = '';
        $no = 1;
        foreach ($data as $row) {
            $tbody .= '<tr>';
            $tbody .= '<td>' . $no++ . '</td>';
            $tbody .= '<td>' . htmlspecialchars($row->getNama()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($row->getNegara()) . '</td>';
            $tbody .= '<td>' . htmlspecialchars($row->getPanjang()) . ' km</td>';
            $tbody .= '<td>' . htmlspecialchars($row->getTipe()) . '</td>';
            $tbody .= '<td>
                <a href="index.php?modul=sirkuit&screen=edit&id=' . $row->getId() . '" class="btn btn-edit">Edit</a>
                <a href="index.php?modul=sirkuit&action=delete&id=' . $row->getId() . '" class="btn btn-delete" onclick="return confirm(\'Yakin?\')">Hapus</a>
            </td>';
            $tbody .= '</tr>';
        }

        $template = file_get_contents(__DIR__ . '/../templates/skin_sirkuit.html');
        $template = str_replace('[TABEL_BODY]', $tbody, $template);
        $template = str_replace('[DATA_TOTAL]', count($data), $template);
        return $template;
    }

    public function tampilFormSirkuit($data = null): string
    {
        $template = file_get_contents(__DIR__ . '/../templates/form_sirkuit.html');

        // Default values
        $valId = '';
        $valNama = '';
        $valNegara = '';
        $valPanjang = '';
        $valTipe = '';
        $valAction = 'add';
        $judul = 'Tambah Sirkuit';

        if ($data) {
            $valId = $data['id'];
            $valNama = $data['nama'];
            $valNegara = $data['negara'];
            $valPanjang = $data['panjang_km']; // Sesuai nama kolom DB
            $valTipe = $data['tipe'];
            $valAction = 'edit';
            $judul = 'Edit Sirkuit';
        }

        $template = str_replace('[JUDUL]', $judul, $template);
        $template = str_replace('[VAL_ACTION]', $valAction, $template);
        $template = str_replace('[VAL_ID]', $valId, $template);
        $template = str_replace('[VAL_NAMA]', $valNama, $template);
        $template = str_replace('[VAL_NEGARA]', $valNegara, $template);
        $template = str_replace('[VAL_PANJANG]', $valPanjang, $template);
        $template = str_replace('[VAL_TIPE]', $valTipe, $template);

        return $template;
    }
}
?>