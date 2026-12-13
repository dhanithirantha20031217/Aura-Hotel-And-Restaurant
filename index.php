<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: dashboards/" . $_SESSION['role'] . ".php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aura Hotel & Restaurant - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .auth-container {
      max-width: 440px;
      margin: 3rem auto;
    }
    .demo-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }
    .demo-btn {
      background: rgba(255,255,255,0.05);
      border: 1px solid var(--border-glow);
      color: #fff;
      padding: 0.75rem;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.2s;
    }
    .demo-btn:hover {
      border-color: var(--accent-gold);
      background: rgba(245, 158, 11, 0.15);
    }
    .full-width { grid-column: span 2; }
  </style>
</head>
<body>
  <canvas id="particle-canvas"></canvas>
  <div class="app-wrapper">
    <header class="main-header">
      <div class="brand">
        <div class="brand-icon"><i class="fa-solid fa-hotel"></i></div>
        <div class="brand-title">AURA <span style="font-size: 0.75rem; color: var(--accent-gold); display: block; font-weight: normal;">HOTEL & RESTAURANT</span></div>
      </div>
    </header>

    <main class="main-content">
      <div class="auth-container">
        
        <!-- Step 1: Demo Account Selection Screen -->
        <div id="demo-section" class="form-card">
          <h2 style="text-align: center; margin-bottom: 1.25rem; color: var(--accent-gold);">Select Demo Dashboard</h2>
          <div class="demo-grid">
            <button class="demo-btn" onclick="selectDemo('auraadmin@gmail.com', 'Di20031217#a')"><i class="fa-solid fa-user-shield"></i> Admin</button>
            <button class="demo-btn" onclick="selectDemo('auracounter@gmail.com', 'Di20031217#c')"><i class="fa-solid fa-cash-register"></i> Counter</button>
            <button class="demo-btn" onclick="selectDemo('auraoperator@gmail.com', 'Di20031217#o')"><i class="fa-solid fa-headset"></i> Operator</button>
            <button class="demo-btn" onclick="selectDemo('aurakitchen@gmail.com', 'Di20031217#k')"><i class="fa-solid fa-utensils"></i> Kitchen</button>
            <button class="demo-btn full-width" onclick="selectDemo('aurabar@gmail.com', 'Di20031217#b')"><i class="fa-solid fa-champagne-glasses"></i> Bar</button>
          </div>
        </div>

        <!-- Step 2: Login Form (Show after selecting demo) -->
        <div id="login-section" class="form-card" style="display: none; margin-top: 1rem;">
          <h3 style="text-align: center; margin-bottom: 1rem; color: #fff;">Account Login</h3>
          
          <?php if (isset($_GET['error'])): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid var(--danger); color: #fca5a5; padding: 0.6rem; border-radius: 6px; margin-bottom: 1rem; text-align: center; font-size: 0.9rem;">
              Invalid Login Credentials!
            </div>
          <?php endif; ?>

          <form action="api/login.php" method="POST">
            <div class="form-group">
              <label><i class="fa-solid fa-envelope"></i> Email Address</label>
              <input type="email" id="email" name="email" class="form-control" required readonly>
            </div>
            <div class="form-group">
              <label><i class="fa-solid fa-lock"></i> Password</label>
              <input type="password" id="password" name="password" class="form-control" required readonly>
            </div>
            <button type="submit" class="btn-primary" style="margin-top: 0.5rem;"><i class="fa-solid fa-right-to-bracket"></i> Login to Dashboard</button>
            <button type="button" onclick="resetSelection()" style="width: 100%; background: transparent; border: none; color: var(--text-muted); margin-top: 0.8rem; cursor: pointer; text-decoration: underline;">Change Role</button>
          </form>
        </div>

      </div>
    </main>

    <footer class="main-footer">
      Aura Hotel & Restaurant
    </footer>
  </div>

  <script>
    function selectDemo(email, pass) {
      document.getElementById('email').value = email;
      document.getElementById('password').value = pass;
      document.getElementById('demo-section').style.display = 'none';
      document.getElementById('login-section').style.display = 'block';
    }

    function resetSelection() {
      document.getElementById('demo-section').style.display = 'block';
      document.getElementById('login-section').style.display = 'none';
    }
  </script>
</body>
</html>