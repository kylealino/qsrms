<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QCPD Shooting Range · Admin Login</title>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <!-- Google Fonts: Inter + JetBrains Mono -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      background: #0b0d10;
    }

    /* ============================================ */
    /* LEFT SIDE — QCPD BRAND (clean, no heavy overlay) */
    /* ============================================ */
    .left {
      flex: 1;
      background: #0f1217; /* solid dark base, no busy patterns */
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem;
      position: relative;
    }

    /* subtle radial glow — not intrusive */
    .left::after {
      content: '';
      position: absolute;
      top: -20%;
      right: -10%;
      width: 70%;
      height: 70%;
      background: radial-gradient(circle, rgba(0, 120, 220, 0.04) 0%, transparent 70%);
      pointer-events: none;
    }

    .left-content {
      max-width: 520px;
      position: relative;
      z-index: 2;
    }

    /* ---- brand header: "QCPD Shooting Range Management System" in one line ---- */
    .brand-header {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .shield-icon {
      width: 52px;
      height: 52px;
      background: linear-gradient(145deg, #0f2840, #0a1a2a);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid rgba(0, 150, 255, 0.2);
      box-shadow: 0 6px 16px -4px rgba(0,0,0,0.6);
      flex-shrink: 0;
    }

    .shield-icon i {
      font-size: 26px;
      color: #4fc3ff;
      filter: drop-shadow(0 0 6px rgba(0,150,255,0.2));
    }

    .brand-title {
      font-size: 22px;
      font-weight: 700;
      color: #f0f4fa;
      letter-spacing: -0.2px;
      line-height: 1.2;
      white-space: nowrap;
    }

    .brand-title span {
      color: #4fc3ff;
      font-weight: 800;
      background: linear-gradient(135deg, #4fc3ff, #0091ea);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .brand-title .light {
      font-weight: 400;
      color: #a0b8cc;
      -webkit-text-fill-color: #a0b8cc;
      background: none;
    }

    /* ---- description ---- */
    .desc {
      color: #a0b8cc;
      font-size: 15px;
      line-height: 1.6;
      margin: 6px 0 32px 0;
      padding-left: 18px;
      border-left: 3px solid #1e4b6b;
    }

    /* ---- stats ---- */
    .stats {
      display: flex;
      gap: 18px;
      margin-bottom: 36px;
      flex-wrap: wrap;
    }

    .stat-item {
      background: rgba(255, 255, 255, 0.02);
      border-radius: 16px;
      padding: 16px 18px;
      flex: 1;
      min-width: 90px;
      border: 1px solid rgba(255, 255, 255, 0.04);
      transition: 0.2s;
    }

    .stat-item:hover {
      background: rgba(0, 150, 255, 0.04);
      border-color: rgba(0, 150, 255, 0.15);
      transform: translateY(-2px);
    }

    .stat-value {
      font-size: 26px;
      font-weight: 800;
      color: #eef4fa;
      margin-bottom: 2px;
      font-family: 'JetBrains Mono', monospace;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .stat-value i {
      font-size: 18px;
      color: #4fc3ff;
    }

    /* time range: two blocks */
    .stat-value.time-range {
      font-size: 22px;
      font-weight: 700;
      gap: 6px;
      flex-wrap: wrap;
    }

    .stat-value.time-range .time-block {
      background: rgba(79, 195, 255, 0.08);
      padding: 0 10px;
      border-radius: 6px;
      border: 1px solid rgba(79, 195, 255, 0.10);
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .stat-value.time-range .sep {
      color: #4fc3ff;
      opacity: 0.4;
      font-weight: 300;
      font-size: 18px;
    }

    .stat-label {
      font-size: 10px;
      font-weight: 600;
      color: #7a93aa;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin-top: 2px;
    }

    /* ---- features ---- */
    .features {
      display: flex;
      flex-direction: column;
      gap: 12px;
      padding-top: 24px;
      border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .feature-item {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #b0c8dd;
      font-size: 13px;
    }

    .feature-item i {
      font-size: 17px;
      color: #4fc3ff;
      width: 24px;
      text-align: center;
      flex-shrink: 0;
    }

    .feature-item strong {
      color: #d6e5f5;
      font-weight: 600;
    }

    /* ============================================ */
    /* RIGHT SIDE — LOGIN (clean, light) */
    /* ============================================ */
    .right {
      width: 480px;
      background: #f5f9ff;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: -8px 0 40px rgba(0, 0, 0, 0.25);
    }

    .login-wrap {
      width: 100%;
      max-width: 380px;
      padding: 2.2rem 1.8rem;
    }

    .logo-area {
      text-align: center;
      margin-bottom: 24px;
    }

    .logo-icon {
      width: 72px;
      height: 72px;
      background: linear-gradient(145deg, #0f2840, #0a1a2a);
      border-radius: 22px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 12px;
      border: 1px solid rgba(0, 150, 255, 0.15);
      box-shadow: 0 10px 20px -8px rgba(0, 40, 70, 0.3);
    }

    .logo-icon i {
      font-size: 34px;
      color: #4fc3ff;
      filter: drop-shadow(0 0 8px rgba(0,150,255,0.15));
    }

    .logo-area h2 {
      font-size: 18px;
      font-weight: 700;
      color: #0f1f2e;
      letter-spacing: 0.5px;
    }

    .logo-area .sub {
      font-size: 11px;
      font-weight: 500;
      color: #3b5b77;
      background: rgba(0, 80, 150, 0.05);
      padding: 3px 14px;
      border-radius: 40px;
      display: inline-block;
      margin-top: 4px;
      letter-spacing: 0.5px;
    }

    .header {
      text-align: center;
      margin-bottom: 26px;
    }

    .header h3 {
      font-size: 22px;
      font-weight: 700;
      color: #0b1f2e;
      margin-bottom: 2px;
    }

    .header p {
      font-size: 13px;
      color: #4d6a82;
    }

    /* form */
    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      font-size: 10px;
      font-weight: 700;
      color: #1d3a50;
      margin-bottom: 6px;
      display: block;
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .input-wrapper {
      position: relative;
    }

    .input-wrapper i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #5f7f99;
      font-size: 16px;
      transition: color 0.2s;
    }

    .form-control {
      width: 100%;
      padding: 12px 14px 12px 44px;
      border: 1.5px solid #d7e2ec;
      border-radius: 14px;
      font-size: 14px;
      background: white;
      outline: none;
      transition: all 0.2s;
      font-weight: 500;
      color: #0b1f2e;
    }

    .form-control:focus {
      border-color: #1a73a8;
      box-shadow: 0 0 0 4px rgba(0, 100, 200, 0.06);
    }

    .form-control:focus ~ i,
    .form-control:focus + .input-wrapper i {
      color: #1a73a8;
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
      font-size: 13px;
    }

    .checkbox-label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: #1d3a50;
      font-weight: 500;
    }

    .checkbox-label input {
      width: 16px;
      height: 16px;
      accent-color: #0a4b78;
      cursor: pointer;
    }

    .forgot-link {
      color: #0a4b78;
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
      transition: 0.2s;
      border-bottom: 1px dashed transparent;
    }

    .forgot-link:hover {
      color: #00315a;
      border-bottom-color: #0a4b78;
    }

    .btn-login {
      width: 100%;
      padding: 14px;
      background: #0b2a44;
      color: white;
      border: none;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      letter-spacing: 0.3px;
      box-shadow: 0 4px 14px rgba(0, 40, 80, 0.15);
    }

    .btn-login:hover {
      background: #0f3e62;
      transform: translateY(-2px);
      box-shadow: 0 10px 24px -6px rgba(0, 40, 80, 0.25);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .btn-login i {
      font-size: 18px;
    }

    .footer {
      text-align: center;
      margin-top: 30px;
      padding-top: 18px;
      border-top: 1px solid #d0deec;
      font-size: 11px;
      color: #5d7b93;
    }

    .footer p {
      line-height: 1.5;
    }

    .footer .badge-version {
      background: rgba(0, 60, 120, 0.04);
      padding: 2px 12px;
      border-radius: 30px;
      font-weight: 600;
      color: #1e4b6b;
      display: inline-block;
      margin-top: 4px;
    }

    /* ============================================ */
    /* RESPONSIVE */
    /* ============================================ */
    @media (max-width: 1000px) {
      .stats { gap: 12px; }
      .stat-item { padding: 14px; }
    }

    @media (max-width: 860px) {
      .left { display: none; }
      .right { width: 100%; }
      .login-wrap { max-width: 420px; }
    }

    @media (max-width: 480px) {
      .right { padding: 1rem; }
      .login-wrap { padding: 1rem; }
      .header h3 { font-size: 20px; }
      .brand-title { font-size: 18px; white-space: normal; }
      .stat-value.time-range { font-size: 18px; }
    }
  </style>
</head>
<body>

<!-- ========================================================= -->
<!-- LEFT SIDE — QCPD BRAND (clean background) -->
<!-- ========================================================= -->
<div class="left">
  <div class="left-content">

    <!-- brand: QCPD Shooting Range Management System (one line) -->
    <div class="brand-header">
      <div class="shield-icon">
        <i class="bi bi-shield-fill-check"></i>
      </div>
      <div class="brand-title">
        QCPD <span>Shooting Range</span> <span class="light">Management System</span>
      </div>
    </div>

    <div class="desc">
      <i class="bi bi-dot" style="color: #4fc3ff;"></i> Secure range management — lane scheduling, ammunition tracking, qualification records, and personnel access in one centralized platform.
    </div>

    <!-- stats -->
    <div class="stats">
      <div class="stat-item">
        <div class="stat-value"><i class="bi bi-layers-fill"></i> 12</div>
        <div class="stat-label">Active Lanes</div>
      </div>
      <div class="stat-item">
        <div class="stat-value"><i class="bi bi-person-badge"></i> 20+</div>
        <div class="stat-label">Range Assistants</div>
      </div>
      <div class="stat-item">
        <div class="stat-value time-range">
          <i class="bi bi-clock"></i>
          <span class="time-block">08:00</span>
          <span class="sep">—</span>
          <span class="time-block">17:00</span>
        </div>
        <div class="stat-label">Range Operations</div>
      </div>
    </div>

    <!-- features -->
    <div class="features">
      <div class="feature-item">
        <i class="bi bi-check-circle-fill"></i>
        <span><strong>Real-time lane status</strong> &amp; reservation system</span>
      </div>
      <div class="feature-item">
        <i class="bi bi-check-circle-fill"></i>
        <span><strong>Firearm &amp; ammunition inventory</strong> with logging</span>
      </div>
      <div class="feature-item">
        <i class="bi bi-check-circle-fill"></i>
        <span><strong>Qualification tracking</strong> &amp; certification expiry</span>
      </div>
      <div class="feature-item">
        <i class="bi bi-check-circle-fill"></i>
        <span><strong>Incident reporting</strong> &amp; maintenance scheduler</span>
      </div>
    </div>
  </div>
</div>

<!-- ========================================================= -->
<!-- RIGHT SIDE — LOGIN FORM -->
<!-- ========================================================= -->
<div class="right">
  <div class="login-wrap">

    <div class="logo-area">
      <div class="logo-icon">
        <i class="bi bi-shield-lock-fill"></i>
      </div>
      <h2>RANGE COMMAND</h2>
      <span class="sub"><i class="bi bi-key-fill" style="margin-right: 6px;"></i> authorized access only</span>
    </div>

    <div class="header">
      <h3>Welcome back, Officer</h3>
      <p>Sign in to manage range operations</p>
    </div>

    <!-- FORM — action points to your CI controller -->
    <form action="<?= site_url(); ?>mylogin-auth" method="post" novalidate>
      <div class="form-group">
        <label><i class="bi bi-person-circle" style="margin-right: 6px;"></i> Username / Badge ID</label>
        <div class="input-wrapper">
          <i class="bi bi-person"></i>
          <input type="text" id="MyUsername" name="MyUsername" class="form-control" placeholder="Enter your username or badge" autocomplete="off">
        </div>
      </div>

      <div class="form-group">
        <label><i class="bi bi-lock" style="margin-right: 6px;"></i> Password</label>
        <div class="input-wrapper">
          <i class="bi bi-lock-fill"></i>
          <input type="password" id="MyPassword" name="MyPassword" class="form-control" placeholder="Enter your secure password">
        </div>
      </div>

      <div class="options">
        <label class="checkbox-label">
          <input type="checkbox" name="remember"> <span>Stay signed in</span>
        </label>
        <a href="#" class="forgot-link">Reset credentials</a>
      </div>

      <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </button>

      <div class="footer">
        <p><i class="bi bi-shield-check" style="color: #0a4b78;"></i> QCPD Shooting Range · Enterprise Management</p>
        <span class="badge-version"><i class="bi bi-dash-circle"></i> v3.2 · secure</span>
        <p style="margin-top: 8px;">© 2026 QCPD · all rights reserved</p>
      </div>
    </form>

  </div>
</div>

<!-- Toastr + jQuery (for flash feedback) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script>
  toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-top-right",
    timeOut: 4500,
    showDuration: 300,
    hideDuration: 1000
  };

  // Client-side validation
  $('form').on('submit', function(e) {
    const username = $('#MyUsername').val().trim();
    const password = $('#MyPassword').val();

    if (!username) {
      e.preventDefault();
      toastr.warning('Please enter your username or badge ID', 'Missing field');
      $('#MyUsername').focus();
    } else if (!password) {
      e.preventDefault();
      toastr.warning('Please enter your password', 'Missing field');
      $('#MyPassword').focus();
    }
  });

  // Flashdata error (from CI) — uncomment when backend ready
  <?php if(session()->getFlashdata('login_error')): ?>
    toastr.error('<?= session()->getFlashdata('login_error') ?>', 'Authentication failed');
  <?php endif; ?>
</script>

</body>
</html>