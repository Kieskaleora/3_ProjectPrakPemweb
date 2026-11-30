<?php
session_start();
include "../config/connection.php";

// REGISTER
if (isset($_POST['register'])) {
  $username   = trim($_POST['username']);
  $password   = $_POST['password'];
  $konfirmasi = $_POST['konfirmasi_password'];

  // 1. Password & konfirmasi harus sama
  if ($password !== $konfirmasi) {
    header("Location: ../register.php?status=gagal_password");
    exit;
  }

  // 2. Username tidak boleh sudah terdaftar
  $cek = mysqli_prepare($connect, "SELECT id_user FROM users WHERE username = ?");
  mysqli_stmt_bind_param($cek, "s", $username);
  mysqli_stmt_execute($cek);
  $hasil = mysqli_stmt_get_result($cek);

  if (mysqli_num_rows($hasil) > 0) {
    header("Location: ../register.php?status=duplikat");
    exit;
  }

  // 3. Simpan dengan password ter-hash
  $hashed = password_hash($password, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($connect, "INSERT INTO users (username, password) VALUES (?, ?)");
  mysqli_stmt_bind_param($stmt, "ss", $username, $hashed);

  if (mysqli_stmt_execute($stmt)) {
    header("Location: ../login.php?status=berhasil");
  } else {
    header("Location: ../register.php?status=gagal");
  }
  exit;
}

// LOGIN
if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  $stmt = mysqli_prepare($connect, "SELECT * FROM users WHERE username = ?");
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

  if (!$user) {
    header("Location: ../login.php?status=username_tidak_ditemukan");
    exit;
  }

  if (!password_verify($password, $user['password'])) {
    header("Location: ../login.php?status=password_salah");
    exit;
  }

  session_regenerate_id(true);
  $_SESSION['id_user']  = $user['id_user'];
  $_SESSION['username'] = $user['username'];

  header("Location: ../index.php");
  exit;
}

// LOGOUT
if (isset($_POST['logout'])) {
  session_unset();
  session_destroy();
  header("Location: ../login.php");
  exit;
}

mysqli_close($connect);
