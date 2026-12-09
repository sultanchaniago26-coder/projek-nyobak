<?php

session_start();

include "koneksi.php";


/*
|--------------------------------------------------------------------------
| Pastikan request berasal dari form login
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: login.php");
    exit();

}


/*
|--------------------------------------------------------------------------
| Ambil data
|--------------------------------------------------------------------------
*/

$username = trim($_POST['username'] ?? '');

$password = $_POST['password'] ?? '';

$role = $_POST['role'] ?? '';


/*
|--------------------------------------------------------------------------
| Validasi role
|--------------------------------------------------------------------------
*/

if ($role !== 'admin' && $role !== 'pembeli') {

    echo "<script>
            alert('Silakan pilih Admin atau Pembeli terlebih dahulu!');
            window.location='login.php';
          </script>";

    exit();
}


/*
|--------------------------------------------------------------------------
| Validasi username dan password
|--------------------------------------------------------------------------
*/

if ($username === '' || $password === '') {

    echo "<script>
            alert('Username dan password wajib diisi!');
            window.location='login.php?role=$role';
          </script>";

    exit();
}


/*
|--------------------------------------------------------------------------
| Cari username
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, nama, username, password, role
     FROM users
     WHERE username = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);


/*
|--------------------------------------------------------------------------
| Username tidak ditemukan
|--------------------------------------------------------------------------
*/

if (!$user) {

    echo "<script>
            alert('Username tidak ditemukan!');
            window.location='login.php?role=$role';
          </script>";

    exit();
}


/*
|--------------------------------------------------------------------------
| Cek password
|--------------------------------------------------------------------------
*/

if (!password_verify($password, $user['password'])) {

    echo "<script>
            alert('Password salah!');
            window.location='login.php?role=$role';
          </script>";

    exit();
}


/*
|--------------------------------------------------------------------------
| Cek role
|--------------------------------------------------------------------------
*/

if ($user['role'] !== $role) {

    echo "<script>
            alert('Akun ini terdaftar sebagai " . strtoupper($user['role']) . ", bukan " . strtoupper($role) . "!');
            window.location='login.php';
          </script>";

    exit();
}


/*
|--------------------------------------------------------------------------
| Buat session
|--------------------------------------------------------------------------
*/

session_regenerate_id(true);

$_SESSION['login'] = true;

$_SESSION['id_user'] = $user['id'];

$_SESSION['nama'] = $user['nama'];

$_SESSION['username'] = $user['username'];

$_SESSION['role'] = $user['role'];


/*
|--------------------------------------------------------------------------
| Arahkan berdasarkan role
|--------------------------------------------------------------------------
*/

if ($user['role'] === 'admin') {

    header("Location: admin.php");

    exit();

}


if ($user['role'] === 'pembeli') {

    header("Location: index.php");

    exit();

}

?>