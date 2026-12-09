<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: login.php");

    exit();

}

if ($_SESSION['role'] !== 'pembeli') {

    echo "<script>
            alert('Akses ditolak! Halaman ini hanya untuk Pembeli.');
            window.location='admin.php';
          </script>";

    exit();

}

?>