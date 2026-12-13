<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_role = isset($_SESSION['role']) ? strtoupper($_SESSION['role']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aura Hotel & Restaurant</title>
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Stylesheet -->
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <canvas id="particle-canvas"></canvas>
  <div class="app-wrapper">
    <header class="main-header">
      <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-hotel"></i></div>
        <div class="brand-title">AURA <span style="font-size: 0.75rem; color: var(--accent-gold); display: block; font-weight: normal;">HOTEL & RESTAURANT</span></div>
      </div>
      <?php if (isset($_SESSION['user_id'])): ?>
      <div class="header-actions">
        <span class="role-badge"><?= htmlspecialchars($current_role) ?></span>
        <a href="../api/logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </div>
      <?php endif; ?>
    </header>
    <main class="main-content">