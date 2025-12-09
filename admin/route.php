<?php

$p=$_GET['p'];

switch ($p) {
    case 'Dosen':
require_once "Dosen.php";
        break;
    
    case 'Mahasiswa':
require_once "Mahasiswa.php";
        break;
    
    case 'Administrasi':
require_once "Administrasi.php";
        break;

    case 'Bayar UKT':
require_once "Bayar UKT.php";
        break;
    
    case 'Pengisian KRS':
require_once "Pengisian KRS.php";
        break;

    case 'Nilai Mahasiswa':
require_once "Nilai Mahasiswa.php";
        break;
    
    case 'Ganti Password':
require_once "Ganti Password.php";
        break;

    case 'Dashboard Admin':
require_once "Dashboard Admin.php";
        break;

    case 'Tambah mahasiswa':
require_once "Tambah mahasiswa.php";
        break;

    case 'Detail-mhs':
require_once "Detail Mahasiswa.php";
        break;
    case 'edit-mhs':
require_once "edit_mhs.php";
        break;
    case 'hapus-mhs':
require_once "hapus_mhs.php";
        break;
    
    default:
require_once "Dashboard.php";
        break;
}