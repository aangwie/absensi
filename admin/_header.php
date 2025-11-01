<?php
// Shared admin header
require_once __DIR__ . '/../functions.php';
require_role(['admin']);
$user = current_user();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Absensi</title>
  <link href="../assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <!-- SweetAlert2 CSS (local preferred, CDN fallback) -->
  <?php if (file_exists(__DIR__ . '/../assets/vendor/sweetalert2.min.css')): ?>
    <link rel="stylesheet" href="../assets/vendor/sweetalert2.min.css">
  <?php else: ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <?php endif; ?>
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="../assets/vendor/jquery.dataTables.min.css">
  <link rel="stylesheet" href="../assets/vendor/responsive.dataTables.min.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="/absensi/">Absensi Siswa</a>
      <div class="d-flex align-items-center">
        <a href="dashboard.php" class="btn btn-sm btn-warning me-2">Dashboard</a>
        <a href="users.php" class="btn btn-sm btn-success me-2">Pengguna</a>
        <a href="classes.php" class="btn btn-sm btn-warning me-2">Kelas</a>
        <a href="students.php" class="btn btn-sm btn-danger me-2">Siswa</a>
        <a href="reports.php" class="btn btn-sm btn-success me-2">Rekap</a>
          <a href="settings.php" class="btn btn-sm btn-warning me-2">Pengaturan</a>
        <a href="../logout.php" class="btn btn-sm btn-danger btn-logout">Logout</a>
      </div>
    </div>
  </nav>
  <main class="container py-4">
