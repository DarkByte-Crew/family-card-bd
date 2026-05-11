<?php
$pageTitle = 'নিবন্ধন';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/mailer.php';
if (isLoggedIn()) { header('Location: ' . SITE_URL . '/user/dashboard.php'); exit; }
$divisions = bangladeshDivisions();
$csrfToken = generateCSRF();
?>
<div class="auth-page" style="min-height:100vh;background:var(--bg-dark);padding:40px 20px;">
  <div style="width:100%;max-width:600px;margin:0 auto;">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">🏠</div>
        <h2 class="auth-title">নিবন্ধন করুন</h2>
        <p class="auth-subtitle">Family Card BD-তে আপনার অ্যাকাউন্ট তৈরি করুন</p>
      </div>
      <form id="registerForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label">পুরো নাম <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="full_name" placeholder="আপনার পুরো নাম লিখুন" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">পিতার নাম <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="father_name" placeholder="পিতার নাম" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">মাতার নাম <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="mother_name" placeholder="মাতার নাম" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" name="mobile" placeholder="01XXXXXXXXX" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">ইমেইল ঠিকানা <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">পাসওয়ার্ড <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" class="form-control" name="password" placeholder="কমপক্ষে ৬ অক্ষর" required>
              <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" class="form-control" name="confirm_password" placeholder="পুনরায় পাসওয়ার্ড" required>
              <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label">বিভাগ <span class="text-danger">*</span></label>
            <select class="form-select" id="division" name="division" required>
              <option value="">বিভাগ নির্বাচন করুন</option>
              <?php foreach ($divisions as $d): ?>
              <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">জেলা <span class="text-danger">*</span></label>
            <select class="form-select" id="district" name="district" required>
              <option value="">জেলা নির্বাচন করুন</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">পূর্ণ ঠিকানা <span class="text-danger">*</span></label>
            <textarea class="form-control" name="address" rows="2" placeholder="গ্রাম/মহল্লা, ডাকঘর, উপজেলা" required></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn-gradient btn w-100 py-3" style="font-size:16px;">
              <i class="bi bi-person-check"></i> নিবন্ধন করুন
            </button>
          </div>
          <div class="col-12 text-center">
            <p style="color:var(--text-muted);font-size:14px;">
              ইতোমধ্যে অ্যাকাউন্ট আছে? <a href="<?php echo SITE_URL; ?>/auth/login.php" style="color:var(--primary);">লগইন করুন</a>
            </p>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$('#registerForm').on('submit', function(e) {
  e.preventDefault();
  var pass = $('[name="password"]').val();
  var confirm = $('[name="confirm_password"]').val();
  if (pass !== confirm) { showError('পাসওয়ার্ড দুটি মিলছে না।'); return; }
  if (pass.length < 6) { showError('পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।'); return; }
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/register.php', function(data) {
    showSuccess(data.message, function() {
      window.location.href = '<?php echo SITE_URL; ?>/auth/verify-email.php?email=' + encodeURIComponent($('[name="email"]').val());
    });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
