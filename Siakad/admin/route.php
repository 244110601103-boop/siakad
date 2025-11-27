<?php
    $p = $_GET['p'];

    switch ($p){
        case 'dosen': 
            require_once "dosen.php";
            break;

        case 'pegawai': 
            require_once "pegawai.php";
            break;

        case 'mahasiswa': 
            require_once "mahasiswa.php";
            break;

        case 'ganti_pw': 
            require_once "ganti_pw.php";
            break;

        case 'tambah': 
            require_once "tambah.php";
            break;
        
        default:
            require_once "dashboard.php";
            break;
    }
?>