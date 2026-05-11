<?php
$pageTitle = 'পাসওয়ার্ড পুনরুদ্ধার';
require_once __DIR__ . '/../includes/header.php';
if (isLoggedIn()) { header('Location: ' . SITE_URL . '/user/dashboard.php'); exit; }
$csrfToken = generateCSRF();
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
?>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon">🔑</div>
      <h2 class="auth-title">পাসওয়ার্ড পুনরুদ্ধার</h2>
      <p class="auth-subtitle">আপনার অ্যাকাউন্টে পুনরায় প্রবেশ করুন</p>
    </div>

    <!-- Step 1: Enter Email -->
    <div id="step1" <?php echo $step != 1 ? 'style="display:none"' : ''; ?>>
      <form id="forgotForm">
        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
        <div class="mb-4">
          <label class="form-label">ইমেইল ঠিকানা</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" name="email" id="forgotEmail" placeholder="আপনার ইমেইল দিন" required>
          </div>
        </div>
        <button type="submit" class="btn-gradient btn w-100 py-3 mb-3">
          <i class="bi bi-send"></i> রিসেট কোড পাঠান
        </button>
        <p class="text-center" style="font-size:14px;color:var(--text-muted);">
          মনে পড়েছে? <a href="<?php echo SITE_URL; ?>/auth/login.php" style="color:var(--primary);">লগইন করুন</a>
        </p>
      </form>
    </div>

    <!-- Step 2: Verify Code -->
    <div id="step2" style="display:none">
      <div class="alert alert-info mb-3" style="font-size:13px;">
        <i class="bi bi-info-circle me-2"></i> কোড পাঠানো হয়েছে আপনার ইমেইলে।
      </div>
      <form id="verifyResetForm">
        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
        <input type="hidden" name="email" id="resetEmail">
        <div class="mb-4">
          <label class="form-label">রিসেট কোড</label>
          <input type="text" class="form-control text-center" name="code" placeholder="000000" maxlength="6" style="font-size:24px;letter-spacing:8px;font-weight:700;" required>
        </div>
        <button type="submit" class="btn-gradient btn w-100 py-3">
          <i class="bi bi-check-circle"></i> কোড যাচাই করুন
        </button>
      </form>
    </div>

    <!-- Step 3: New Password -->
    <div id="step3" style="display:none">
      <form id="resetPassForm">
        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
        <input type="hidden" name="email" id="resetEmail3">
        <input type="hidden" name="code" id="resetCode3">
        <div class="mb-3">
          <label class="form-label">নতুন পাসওয়ার্ড</label>
          <div class="input-group">
            <input type="password" class="form-control" name="password" placeholder="কমপক্ষে ৬ অক্ষর" required>
            <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
          <div class="input-group">
            <input type="password" class="form-control" name="confirm_password" placeholder="পুনরায় পাসওয়ার্ড" required>
            <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="btn-gradient btn w-100 py-3">
          <i class="bi bi-lock-fill"></i> পাসওয়ার্ড পরিবর্তন করুন
        </button>
      </form>
    </div>
  </div>
</div>
<script>
$('#forgotForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/forgot-password.php', function(data) {
    $('#resetEmail').val($('#forgotEmail').val());
    $('#step1').hide(); $('#step2').show();
    Swal.close();
  });
});
$('#verifyResetForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/verify-reset.php', function(data) {
    $('#resetEmail3').val($('#resetEmail').val());
    $('#resetCode3').val($('[name="code"]').val());
    $('#step2').hide(); $('#step3').show();
    Swal.close();
  });
});
$('#resetPassForm').on('submit', function(e) {
  e.preventDefault();
  var p1 = $('[name="password"]').val();
  var p2 = $('[name="confirm_password"]').val();
  if (p1 !== p2) { showError('পাসওয়ার্ড দুটি মিলছে না।'); return; }
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/reset-password.php', function(data) {
    showSuccess(data.message, function() { window.location.href = '<?php echo SITE_URL; ?>/auth/login.php'; });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
