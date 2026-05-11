<?php
$pageTitle = 'উইথড্র';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$wallet = getWallet($user['id']);
$application = getApplication($user['id']);
$pdo = getDB();
$minWithdraw = getSetting('min_withdraw') ?: MIN_WITHDRAW;
$csrfToken = generateCSRF();
$stmt = $pdo->prepare("SELECT * FROM withdraws WHERE user_id=? ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$user['id']]);
$withdraws = $stmt->fetchAll();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">উইথড্র</h5>
    </div>
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="glass-card" data-aos="fade-up">
          <div class="text-center mb-4" style="padding:20px;background:var(--gradient);border-radius:var(--radius-sm);">
            <div style="color:rgba(255,255,255,0.8);font-size:13px;">উপলব্ধ ব্যালেন্স</div>
            <div style="color:#fff;font-size:36px;font-weight:800;"><?php echo formatTaka($wallet['balance']); ?></div>
          </div>
          <?php if (!$application || $application['status'] !== 'approved'): ?>
          <div class="alert alert-warning" style="font-size:13px;"><i class="bi bi-exclamation-triangle me-2"></i>শুধুমাত্র অনুমোদিত সদস্যরা উইথড্র করতে পারবেন।</div>
          <?php elseif ($wallet['balance'] < $minWithdraw): ?>
          <div class="alert alert-info" style="font-size:13px;"><i class="bi bi-info-circle me-2"></i>সর্বনিম্ন উইথড্র পরিমাণ ৳<?php echo $minWithdraw; ?>।</div>
          <?php else: ?>
          <form id="withdrawForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="mb-3">
              <label class="form-label">পরিমাণ (টাকা) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="amount" min="<?php echo $minWithdraw; ?>" max="<?php echo $wallet['balance']; ?>" placeholder="সর্বনিম্ন ৳<?php echo $minWithdraw; ?>" required>
              <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">সর্বনিম্ন: ৳<?php echo $minWithdraw; ?> | সর্বোচ্চ: <?php echo formatTaka($wallet['balance']); ?></div>
            </div>
            <div class="mb-3">
              <label class="form-label">পেমেন্ট পদ্ধতি <span class="text-danger">*</span></label>
              <select class="form-select" name="method" required>
                <option value="">নির্বাচন করুন</option>
                <option value="bkash">bKash</option>
                <option value="nagad">Nagad</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label">অ্যাকাউন্ট নম্বর <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" name="account_number" placeholder="01XXXXXXXXX" required>
            </div>
            <button type="submit" class="btn-gradient btn w-100 py-3">
              <i class="bi bi-arrow-up-circle"></i> উইথড্র অনুরোধ করুন
            </button>
          </form>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="glass-card" data-aos="fade-up" data-aos-delay="100">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-clock-history me-2" style="color:var(--primary);"></i>উইথড্র ইতিহাস</h6>
          <?php if (empty($withdraws)): ?>
          <div class="text-center py-4" style="color:var(--text-muted);">কোনো উইথড্র ইতিহাস নেই।</div>
          <?php else: ?>
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>পরিমাণ</th><th>পদ্ধতি</th><th>নম্বর</th><th>অবস্থা</th><th>তারিখ</th></tr></thead>
              <tbody>
                <?php foreach ($withdraws as $w): ?>
                <tr>
                  <td style="font-weight:700;color:var(--warning);"><?php echo formatTaka($w['amount']); ?></td>
                  <td><span style="font-weight:600;"><?php echo strtoupper($w['method']); ?></span></td>
                  <td><?php echo htmlspecialchars($w['account_number']); ?></td>
                  <td><?php
                    if ($w['status']==='approved') echo '<span class="badge-status badge-approved">অনুমোদিত</span>';
                    elseif ($w['status']==='rejected') echo '<span class="badge-status badge-rejected">বাতিল</span>';
                    else echo '<span class="badge-status badge-pending">পেন্ডিং</span>';
                  ?></td>
                  <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y', strtotime($w['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
$('#withdrawForm').on('submit', function(e) {
  e.preventDefault();
  var amount = parseFloat($('[name="amount"]').val());
  showConfirm('উইথড্র নিশ্চিত করুন', '৳'+amount+' উইথড্র করতে চান?', function() {
    ajaxSubmit(document.getElementById('withdrawForm'), '<?php echo SITE_URL; ?>/api/withdraw.php', function(data) {
      showSuccess(data.message, function() { location.reload(); });
    });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
