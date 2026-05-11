<?php
$pageTitle = 'ওয়ালেট';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$wallet = getWallet($user['id']);
$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC LIMIT 20");
$stmt->execute([$user['id']]);
$transactions = $stmt->fetchAll();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">আমার ওয়ালেট</h5>
    </div>
    <!-- Wallet Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4" data-aos="fade-up">
        <div class="stat-card" style="background:var(--gradient);border:none;">
          <div class="stat-icon" style="background:rgba(255,255,255,0.2);color:#fff;">💰</div>
          <div class="stat-value" style="color:#fff;"><?php echo formatTaka($wallet['balance']); ?></div>
          <div class="stat-label" style="color:rgba(255,255,255,0.8);">বর্তমান ব্যালেন্স</div>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(16,185,129,0.15);color:var(--success);">📥</div>
          <div class="stat-value" style="color:var(--success);"><?php echo formatTaka($wallet['total_received']); ?></div>
          <div class="stat-label">মোট প্রাপ্ত টাকা</div>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:var(--warning);">📤</div>
          <div class="stat-value" style="color:var(--warning);"><?php echo formatTaka($wallet['total_withdrawn']); ?></div>
          <div class="stat-label">মোট উইথড্র</div>
        </div>
      </div>
    </div>
    <!-- Quick Actions -->
    <div class="glass-card mb-4" data-aos="fade-up">
      <h6 style="font-weight:700;margin-bottom:16px;">দ্রুত অ্যাকশন</h6>
      <div class="d-flex gap-3 flex-wrap">
        <a href="<?php echo SITE_URL; ?>/user/withdraw.php" class="btn-gradient btn"><i class="bi bi-arrow-up-circle"></i> উইথড্র করুন</a>
        <a href="<?php echo SITE_URL; ?>/user/transactions.php" class="btn-glass btn"><i class="bi bi-clock-history"></i> লেনদেন দেখুন</a>
      </div>
    </div>
    <!-- Recent Transactions -->
    <div class="glass-card" data-aos="fade-up">
      <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-clock-history me-2" style="color:var(--primary);"></i>সাম্প্রতিক লেনদেন</h6>
      <?php if (empty($transactions)): ?>
      <div class="text-center py-4" style="color:var(--text-muted);">কোনো লেনদেন নেই।</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table mb-0" id="dataTable">
          <thead><tr><th>বিবরণ</th><th>ধরন</th><th>পরিমাণ</th><th>তারিখ</th></tr></thead>
          <tbody>
            <?php foreach ($transactions as $t): ?>
            <tr>
              <td><?php echo htmlspecialchars($t['description']); ?></td>
              <td><?php
                $labels = ['credit'=>['ক্রেডিট','badge-approved'],'debit'=>['ডেবিট','badge-rejected'],'withdraw'=>['উইথড্র','badge-pending'],'payment'=>['পেমেন্ট','']];
                $l = $labels[$t['type']] ?? [$t['type'],''];
                echo '<span class="badge-status '.$l[1].'">'.$l[0].'</span>';
              ?></td>
              <td style="font-weight:700;color:<?php echo $t['type']==='credit'?'var(--success)':'var(--danger)'; ?>;">
                <?php echo ($t['type']==='credit'?'+':'-') . formatTaka($t['amount']); ?>
              </td>
              <td style="font-size:13px;color:var(--text-muted);"><?php echo date('d M Y, h:i A', strtotime($t['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
