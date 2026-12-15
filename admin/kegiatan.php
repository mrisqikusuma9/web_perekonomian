<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

kelola($pdo, 'Kelola Kegiatan', 'kegiatan', [
    'judul'     => ['Judul', 'text', true],
    'deskripsi' => ['Deskripsi', 'textarea', false],
    'tanggal'   => ['Tanggal', 'date', false],
    'gambar'    => ['Gambar', 'file', false],
    'status'    => ['Status', 'select', true, ['draft' => 'Draft', 'publish' => 'Terbit']],
], 'kegiatan', 'tanggal DESC, id DESC');