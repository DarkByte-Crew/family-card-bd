<?php
$pageTitle = 'আবেদন করুন';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$application = getApplication($user['id']);
$csrfToken = generateCSRF();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">Family Card আবেদন</h5>
    </div>

    <?php if ($application): ?>
    <div class="glass-card text-center py-5">
      <div style="font-size:60px;margin-bottom:20px;">
        <?php echo $application['status']==='approved'?'✅':($application['status']==='rejected'?'❌':'⏳'); ?>
      </div>
      <h4>আপনি ইতোমধ্যে আবেদন করেছেন</h4>
      <p style="color:var(--text-muted);margin-bottom:24px;">
        বর্তমান অবস্থা:
        <?php if ($application['status']==='pending'): ?><span class="badge-status badge-pending">পেন্ডিং</span>
        <?php elseif ($application['status']==='approved'): ?><span class="badge-status badge-approved">অনুমোদিত</span>
        <?php else: ?><span class="badge-status badge-rejected">বাতিল</span><?php endif; ?>
      </p>
      <a href="<?php echo SITE_URL; ?>/user/my-application.php" class="btn-gradient btn">আমার আবেদন দেখুন</a>
    </div>
    <?php else: ?>
    <div class="glass-card" data-aos="fade-up">
      <div class="mb-4">
        <div class="d-flex gap-2">
          <div class="step-indicator active" data-step="1">ব্যক্তিগত</div>
          <div class="step-indicator" data-step="2">ঠিকানা</div>
          <div class="step-indicator" data-step="3">পেমেন্ট</div>
          <div class="step-indicator" data-step="4">ডকুমেন্ট</div>
        </div>
      </div>
      <form id="applyForm" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

        <!-- Step 1: Personal -->
        <div class="form-step" id="formStep1">
          <h6 style="color:var(--primary);margin-bottom:20px;">ব্যক্তিগত তথ্য</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">পেশা <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="occupation" placeholder="আপনার পেশা লিখুন" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">মাসিক আয় (টাকা) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="monthly_income" placeholder="০" min="0" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">পরিবারের সদস্য সংখ্যা <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="family_members" placeholder="০" min="1" required>
            </div>
          </div>
          <div class="mt-4 text-end">
            <button type="button" class="btn-gradient btn" onclick="nextStep(2)">পরবর্তী <i class="bi bi-arrow-right"></i></button>
          </div>
        </div>

        <!-- Step 2: Address -->
        <div class="form-step" id="formStep2" style="display:none">
          <h6 style="color:var(--primary);margin-bottom:20px;">ঠিকানার তথ্য</h6>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">বর্তমান ঠিকানা <span class="text-danger">*</span></label>
              <textarea class="form-control" name="current_address" rows="3" placeholder="বর্তমান ঠিকানা বিস্তারিত লিখুন" required></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">স্থায়ী ঠিকানা <span class="text-danger">*</span></label>
              <textarea class="form-control" name="permanent_address" rows="3" placeholder="স্থায়ী ঠিকানা বিস্তারিত লিখুন" required></textarea>
            </div>
          </div>
          <div class="mt-4 d-flex justify-content-between">
            <button type="button" class="btn-glass btn" onclick="nextStep(1)"><i class="bi bi-arrow-left"></i> পূর্ববর্তী</button>
            <button type="button" class="btn-gradient btn" onclick="nextStep(3)">পরবর্তী <i class="bi bi-arrow-right"></i></button>
          </div>
        </div>

        <!-- Step 3: Payment Numbers -->
        <div class="form-step" id="formStep3" style="display:none">
          <h6 style="color:var(--primary);margin-bottom:20px;">পেমেন্ট তথ্য</h6>
          <div class="alert alert-info" style="font-size:13px;"><i class="bi bi-info-circle me-2"></i>উইথড্রের জন্য আপনার মোবাইল ব্যাংকিং নম্বর দিন।</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">বিকাশ নম্বর <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text" style="background:rgba(229,0,55,0.1);border-color:rgba(229,0,55,0.3);color:#e50037;">bKash</span>
                <input type="tel" class="form-control" name="bkash_number" placeholder="01XXXXXXXXX" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">নগদ নম্বর <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text" style="background:rgba(245,130,32,0.1);border-color:rgba(245,130,32,0.3);color:#f58220;">Nagad</span>
                <input type="tel" class="form-control" name="nagad_number" placeholder="01XXXXXXXXX" required>
              </div>
            </div>
          </div>
          <div class="mt-4 d-flex justify-content-between">
            <button type="button" class="btn-glass btn" onclick="nextStep(2)"><i class="bi bi-arrow-left"></i> পূর্ববর্তী</button>
            <button type="button" class="btn-gradient btn" onclick="nextStep(4)">পরবর্তী <i class="bi bi-arrow-right"></i></button>
          </div>
        </div>

        <!-- Step 4: Documents -->
        <div class="form-step" id="formStep4" style="display:none">
          <h6 style="color:var(--primary);margin-bottom:20px;">ডকুমেন্ট আপলোড</h6>
          <div class="alert alert-warning" style="font-size:13px;"><i class="bi bi-exclamation-triangle me-2"></i>শুধুমাত্র JPG, PNG, JPEG ফরম্যাটে ৫ MB পর্যন্ত ফাইল আপলোড করুন।</div>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">NID সামনের দিক <span class="text-danger">*</span></label>
              <div class="upload-area">
                <input type="file" class="file-input" name="nid_front" accept=".jpg,.jpeg,.png" required>
                <div class="upload-label">
                  <div style="font-size:32px;margin-bottom:8px;">📷</div>
                  <div style="font-size:13px;color:var(--text-muted);">ক্লিক করুন বা টেনে আনুন</div>
                </div>
                <img class="upload-preview" alt="">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">NID পেছনের দিক <span class="text-danger">*</span></label>
              <div class="upload-area">
                <input type="file" class="file-input" name="nid_back" accept=".jpg,.jpeg,.png" required>
                <div class="upload-label">
                  <div style="font-size:32px;margin-bottom:8px;">📷</div>
                  <div style="font-size:13px;color:var(--text-muted);">ক্লিক করুন বা টেনে আনুন</div>
                </div>
                <img class="upload-preview" alt="">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">সেলফি ছবি <span class="text-danger">*</span></label>
              <div class="upload-area">
                <input type="file" class="file-input" name="selfie" accept=".jpg,.jpeg,.png" required>
                <div class="upload-label">
                  <div style="font-size:32px;margin-bottom:8px;">🤳</div>
                  <div style="font-size:13px;color:var(--text-muted);">আপনার সেলফি আপলোড করুন</div>
                </div>
                <img class="upload-preview" alt="">
              </div>
            </div>
          </div>
          <div class="mt-4 d-flex justify-content-between">
            <button type="button" class="btn-glass btn" onclick="nextStep(3)"><i class="bi bi-arrow-left"></i> পূর্ববর্তী</button>
            <button type="submit" class="btn-success-grad btn"><i class="bi bi-send"></i> আবেদন জমা দিন</button>
          </div>
        </div>
      </form>
    </div>
    <?php endif; ?>
  </div>
</div>
<style>
.step-indicator { padding:8px 16px;border-radius:50px;font-size:13px;font-weight:600;background:var(--bg-card);border:1px solid var(--border);color:var(--text-muted);transition:all .3s; }
.step-indicator.active { background:var(--gradient);border-color:transparent;color:#fff; }
</style>
<script>
function nextStep(n) {
  $('.form-step').hide();
  $('#formStep'+n).show();
  $('.step-indicator').removeClass('active');
  for(var i=1;i<=n;i++) $('.step-indicator[data-step="'+i+'"]').addClass('active');
}
$('#applyForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/apply.php', function(data) {
    showSuccess(data.message, function() { window.location.href = '<?php echo SITE_URL; ?>/user/my-application.php'; });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
