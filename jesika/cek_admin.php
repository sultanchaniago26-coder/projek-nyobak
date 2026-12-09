<?php

session_start();

if (!isset($_SESSION['login'])) {

    header("Location: login.php");

    exit();

}

if ($_SESSION['role'] !== 'admin') {

    echo "<script>
            alert('Akses ditolak! Halaman ini hanya untuk Admin.');
            window.location='index.php';
          </script>";

    exit();

}

?>