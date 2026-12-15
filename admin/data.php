<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

// Tabel data informasi belum ada, jadi halaman ini mengelola tabel dokumentasi
kelola($pdo, 'Data & Dokumentasi', 'dokumentasi', [
    'judul'      => ['Judul', 'text', true],
    'keterangan' => ['Keterangan', 'textarea', false],
    'tanggal'    => ['Tanggal', 'date', false],
    'gambar'     => ['Gambar', 'file', true],
], 'dokumentasi', 'tanggal DESC, id DESC');