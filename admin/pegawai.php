<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

kelola($pdo, 'Data Pegawai', 'pegawai', [
    'nama'    => ['Nama', 'text', true],
    'jabatan' => ['Jabatan', 'text', true],
    'bidang'  => ['Bidang', 'text', false],
    'foto'    => ['Foto', 'file', false],
    'urutan'  => ['Urutan', 'number', false],
    'aktif'   => ['Status', 'select', false, ['1' => 'Aktif', '0' => 'Tidak aktif']],
], 'pegawai', 'urutan ASC, id ASC');