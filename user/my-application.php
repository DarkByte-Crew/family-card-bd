<?php
$pageTitle = 'আমার আবেদন';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$application = getApplication($user['id']);
$pdo = getDB();
$payment = null;
$bkashNum = getSetting('bkash_number');
$nagadNum = getSetting('nagad_number');
$appFee = getSetting('application_fee') ?: APPLICATION_FEE;
if ($application) {
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$user['id']]);
    $payment = $stmt->fetch();
}
$csrfToken = generateCSRF();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">আমার আবেদন</h5>
    </div>

    <?php if (!$application): ?>
    <div class="glass-card text-center py-5">
      <div style="font-size:60px;margin-bottom:16px;">📋</div>
      <h5>কোনো আবেদন নেই</h5>
      <p style="color:var(--text-muted);margin-bottom:24px;">আপনি এখনও Family Card এর জন্য আবেদন করেননি।</p>
      <a href="<?php echo SITE_URL; ?>/user/apply.php" class="btn-gradient btn">এখনই আবেদন করুন</a>
    </div>
    <?php else: ?>
    <!-- Application Details -->
    <div class="row g-3">
      <div class="col-lg-8">
        <div class="glass-card mb-3" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-file-person me-2" style="color:var(--primary);"></i>আবেদনের বিবরণ</h6>
          <div class="row g-3">
            <div class="col-6"><div style="font-size:12px;color:var(--text-muted);">পেশা</div><div style="font-weight:600;"><?php echo htmlspecialchars($application['occupation']); ?></div></div>
            <div class="col-6"><div style="font-size:12px;color:var(--text-muted);">মাসিক আয়</div><div style="font-weight:600;"><?php echo formatTaka($application['monthly_income']); ?></div></div>
            <div class="col-6"><div style="font-size:12px;color:var(--text-muted);">পরিবারের সদস্য</div><div style="font-weight:600;"><?php echo $application['family_members']; ?> জন</div></div>
            <div class="col-6"><div style="font-size:12px;color:var(--text-muted);">আবেদনের তারিখ</div><div style="font-weight:600;"><?php echo date('d M Y', strtotime($application['created_at'])); ?></div></div>
            <div class="col-12"><div style="font-size:12px;color:var(--text-muted);">বিকাশ নম্বর</div><div style="font-weight:600;"><?php echo htmlspecialchars($application['bkash_number']); ?></div></div>
            <div class="col-12"><div style="font-size:12px;color:var(--text-muted);">নগদ নম্বর</div><div style="font-weight:600;"><?php echo htmlspecialchars($application['nagad_number']); ?></div></div>
          </div>
          <?php if ($application['status']==='rejected' && $application['reject_reason']): ?>
          <div class="alert alert-danger mt-3" style="font-size:13px;">
            <i class="bi bi-x-circle me-2"></i><strong>বাতিলের কারণ:</strong> <?php echo htmlspecialchars($application['reject_reason']); ?>
          </div>
          <?php endif; ?>
        </div>
        <!-- Uploaded Documents -->
        <div class="glass-card" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-image me-2" style="color:var(--primary);"></i>আপলোড করা ডকুমেন্ট</h6>
          <div class="row g-3">
            <div class="col-4"><div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">NID সামনে</div>
              <a href="<?php echo SITE_URL.'/uploads/nid/'.$application['nid_front']; ?>" target="_blank">
                <img src="<?php echo SITE_URL.'/uploads/nid/'.$application['nid_front']; ?>" style="width:100%;border-radius:10px;border:1px solid var(--border);" alt="NID Front">
              </a></div>
            <div class="col-4"><div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">NID পেছনে</div>
              <a href="<?php echo SITE_URL.'/uploads/nid/'.$application['nid_back']; ?>" target="_blank">
                <img src="<?php echo SITE_URL.'/uploads/nid/'.$application['nid_back']; ?>" style="width:100%;border-radius:10px;border:1px solid var(--border);" alt="NID Back">
              </a></div>
            <div class="col-4"><div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">সেলফি</div>
              <a href="<?php echo SITE_URL.'/uploads/selfies/'.$application['selfie']; ?>" target="_blank">
                <img src="<?php echo SITE_URL.'/uploads/selfies/'.$application['selfie']; ?>" style="width:100%;border-radius:10px;border:1px solid var(--border);" alt="Selfie">
              </a></div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <!-- Status Card -->
        <div class="glass-card mb-3" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:16px;">আবেদনের অবস্থা</h6>
          <div class="text-center py-3">
            <?php if ($application['status']==='approved'): ?>
            <div style="font-size:48px;">✅</div>
            <div class="badge-status badge-approved mt-2">অনুমোদিত</div>
            <?php elseif ($application['status']==='rejected'): ?>
            <div style="font-size:48px;">❌</div>
            <div class="badge-status badge-rejected mt-2">বাতিল</div>
            <?php else: ?>
            <div style="font-size:48px;">⏳</div>
            <div class="badge-status badge-pending mt-2">পেন্ডিং - যাচাই চলছে</div>
            <?php endif; ?>
          </div>
        </div>
        <!-- Payment Section -->
        <?php if ($application['status'] !== 'rejected'): ?>
        <div class="glass-card" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:16px;"><i class="bi bi-credit-card me-2" style="color:var(--primary);"></i>আবেদন ফি পেমেন্ট</h6>
          <?php if ($payment): ?>
          <div class="text-center py-3">
            <?php if ($payment['status']==='approved'): ?>
            <div style="font-size:32px;">✅</div>
            <div class="badge-status badge-approved mt-2">পেমেন্ট অনুমোদিত</div>
            <?php elseif ($payment['status']==='rejected'): ?>
            <div style="font-size:32px;">❌</div>
            <div class="badge-status badge-rejected mt-2">পেমেন্ট বাতিল</div>
            <p style="font-size:12px;color:var(--text-muted);margin-top:8px;"><?php echo htmlspecialchars($payment['reject_reason'] ?? ''); ?></p>
            <?php else: ?>
            <div style="font-size:32px;">⏳</div>
            <div class="badge-status badge-pending mt-2">যাচাই চলছে</div>
            <?php endif; ?>
          </div>
          <?php else: ?>
          <div class="alert alert-warning mb-3" style="font-size:12px;"><i class="bi bi-exclamation-triangle me-1"></i>আবেদন ফি: <strong>৳<?php echo $appFee; ?></strong></div>
          <div class="mb-3">
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">bKash নম্বর:</div>
            <div style="font-weight:700;font-size:16px;color:#e50037;"><?php echo $bkashNum; ?></div>
          </div>
          <div class="mb-3">
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">নগদ নম্বর:</div>
            <div style="font-weight:700;font-size:16px;color:#f58220;"><?php echo $nagadNum; ?></div>
          </div>
          <form id="paymentForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
            <div class="mb-3">
              <label class="form-label" style="font-size:13px;">পেমেন্ট পদ্ধতি</label>
              <select class="form-select form-select-sm" name="method" required>
                <option value="bkash">bKash</option>
                <option value="nagad">Nagad</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" style="font-size:13px;">Transaction ID</label>
              <input type="text" class="form-control form-control-sm" name="transaction_id" placeholder="TrxID দিন" required>
            </div>
            <div class="mb-3">
              <label class="form-label" style="font-size:13px;">পেমেন্ট স্ক্রিনশট</label>
              <div class="upload-area" style="padding:16px;">
                <input type="file" class="file-input" name="screenshot" accept=".jpg,.jpeg,.png" required>
                <div class="upload-label"><div style="font-size:24px;">📸</div><div style="font-size:12px;color:var(--text-muted);">স্ক্রিনশট আপলোড করুন</div></div>
                <img class="upload-preview" alt="">
              </div>
            </div>
            <button type="submit" class="btn-gradient btn w-100"><i class="bi bi-send"></i> পেমেন্ট জমা দিন</button>
          </form>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<script>
$('#paymentForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/payment.php', function(data) {
    showSuccess(data.message, function() { location.reload(); });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
