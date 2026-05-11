<?php
$pageTitle = 'লগইন';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) { header('Location: ' . SITE_URL . '/user/dashboard.php'); exit; }
$csrfToken = generateCSRF();
?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">🔐</div>
      <h2 class="auth-title">লগইন করুন</h2>
      <p class="auth-subtitle">আপনার অ্যাকাউন্টে প্রবেশ করুন</p>
    </div>
    <form id="loginForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
      <div class="mb-3">
        <label class="form-label">ইমেইল ঠিকানা</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">পাসওয়ার্ড</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" name="password" placeholder="আপনার পাসওয়ার্ড" required>
          <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
        </div>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
          <input type="checkbox" class="form-check-input" name="remember" id="remember" style="background:var(--bg-card);border-color:var(--border);">
          <label class="form-check-label" for="remember" style="color:var(--text-secondary);font-size:14px;">মনে রাখুন</label>
        </div>
        <a href="<?php echo SITE_URL; ?>/auth/forgot-password.php" style="font-size:14px;color:var(--primary);">পাসওয়ার্ড ভুলে গেছেন?</a>
      </div>
      <button type="submit" class="btn-gradient btn w-100 py-3 mb-3" style="font-size:16px;">
        <i class="bi bi-box-arrow-in-right"></i> লগইন করুন
      </button>
      <p class="text-center" style="color:var(--text-muted);font-size:14px;">
        অ্যাকাউন্ট নেই? <a href="<?php echo SITE_URL; ?>/auth/register.php" style="color:var(--primary);">নিবন্ধন করুন</a>
      </p>
    </form>
  </div>
</div>
<script>
$('#loginForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/login.php', function(data) {
    showSuccess(data.message, function() {
      window.location.href = data.redirect || '<?php echo SITE_URL; ?>/user/dashboard.php';
    });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
