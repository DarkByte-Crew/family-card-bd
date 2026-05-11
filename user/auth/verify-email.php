<?php
$pageTitle = 'ইমেইল যাচাই';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) { header('Location: ' . SITE_URL . '/user/dashboard.php'); exit; }
$email = isset($_GET['email']) ? sanitize($_GET['email']) : '';
$csrfToken = generateCSRF();
?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">📧</div>
      <h2 class="auth-title">ইমেইল যাচাই করুন</h2>
      <p class="auth-subtitle">আপনার ইমেইলে পাঠানো ৬ সংখ্যার কোডটি দিন</p>
    </div>
    <?php if ($email): ?>
    <div class="alert alert-info mb-3" style="font-size:13px;">
      <i class="bi bi-info-circle me-2"></i> কোড পাঠানো হয়েছে: <strong><?php echo $email; ?></strong>
    </div>
    <?php endif; ?>
    <form id="verifyForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
      <div class="mb-3">
        <label class="form-label">ইমেইল ঠিকানা</label>
        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>" placeholder="email@example.com" required>
      </div>
      <div class="mb-4">
        <label class="form-label">যাচাইকরণ কোড</label>
        <input type="text" class="form-control text-center" name="code" placeholder="000000" maxlength="6" style="font-size:24px;letter-spacing:8px;font-weight:700;" required>
      </div>
      <button type="submit" class="btn-gradient btn w-100 py-3 mb-3" style="font-size:16px;">
        <i class="bi bi-check-circle"></i> যাচাই করুন
      </button>
      <div class="text-center">
        <p style="color:var(--text-muted);font-size:13px;">কোড পাননি? <button type="button" id="resendBtn" class="btn btn-link p-0" style="color:var(--primary);font-size:13px;">পুনরায় পাঠান</button></p>
      </div>
    </form>
  </div>
</div>
<script>
$('#verifyForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/verify-email.php', function(data) {
    showSuccess(data.message, function() {
      window.location.href = '<?php echo SITE_URL; ?>/auth/login.php';
    });
  });
});
$('#resendBtn').on('click', function() {
  var email = $('[name="email"]').val();
  if (!email) { showError('ইমেইল ঠিকানা দিন।'); return; }
  showLoading('কোড পাঠানো হচ্ছে...');
  $.post('<?php echo SITE_URL; ?>/api/resend-verification.php', {email: email, csrf_token: '<?php echo $csrfToken; ?>'}, function(res) {
    Swal.close();
    var data = typeof res === 'string' ? JSON.parse(res) : res;
    if (data.success) showSuccess(data.message);
    else showError(data.message);
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
