<?php
$pageTitle = 'অ্যাডমিন লগইন';
require_once __DIR__ . '/../includes/header.php';
if (isAdminLoggedIn()) { header('Location: ' . SITE_URL . '/admin/dashboard.php'); exit; }
$csrfToken = generateCSRF();
?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon" style="background:linear-gradient(135deg,#ef4444,#dc2626);">🛡️</div>
      <h2 class="auth-title">অ্যাডমিন লগইন</h2>
      <p class="auth-subtitle">শুধুমাত্র অনুমোদিত অ্যাডমিনদের জন্য</p>
    </div>
    <form id="adminLoginForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
      <input type="hidden" name="is_admin" value="1">
      <div class="mb-3">
        <label class="form-label">অ্যাডমিন ইমেইল</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" name="email" placeholder="admin@example.com" required>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label">পাসওয়ার্ড</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" name="password" placeholder="পাসওয়ার্ড" required>
          <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn-danger-grad btn w-100 py-3" style="font-size:16px;">
        <i class="bi bi-shield-check"></i> অ্যাডমিন লগইন
      </button>
    </form>
    <p class="text-center mt-3" style="font-size:13px;color:var(--text-muted);">
      <a href="<?php echo SITE_URL; ?>/" style="color:var(--text-muted);">← মূল সাইটে ফিরে যান</a>
    </p>
  </div>
</div>
<script>
$('#adminLoginForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/admin-login.php', function(data) {
    showSuccess(data.message, function() {
      window.location.href = '<?php echo SITE_URL; ?>/admin/dashboard.php';
    });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
