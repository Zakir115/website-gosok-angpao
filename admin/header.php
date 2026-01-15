<?php
session_start();
include '../koneksi.php';

// Cek Keamanan: Kalau belum login, tendang ke halaman login
if(!isset($_SESSION['admin_login'])){
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Gosok Angpao</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">🧧 ADMIN ANGPAO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="hadiah.php">Atur Hadiah</a></li>
        <li class="nav-item"><a class="nav-link" href="voucher.php">Data Voucher</a></li>
        <li class="nav-item"><a class="nav-link" href="pengaturan.php">Tampilan Web</a></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Keluar</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
<!-- Konten halaman akan dimulai di bawah ini -->