<?php
$pageTitle = 'ড্যাশবোর্ড';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$wallet = getWallet($user['id']);
$application = getApplication($user['id']);
$pdo = getDB();

// Recent transactions
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user['id']]);
$recentTrans = $stmt->fetchAll();

// Latest notifications
$stmt2 = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$stmt2->execute([$user['id']]);
$notifs = $stmt2->fetchAll();

// Payment status
$payment = null;
if ($application) {
    $stmt3 = $pdo->prepare("SELECT * FROM payments WHERE user_id=? ORDER BY created_at DESC LIMIT 1");
    $stmt3->execute([$user['id']]);
    $payment = $stmt3->fetch();
}

// Active notice
$activeNotice = $pdo->query("SELECT * FROM notices WHERE is_active=1 ORDER BY created_at DESC LIMIT 1")->fetch();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <!-- Topbar -->
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div>
          <h5 class="mb-0" style="font-weight:700;">স্বাগতম, <?php echo htmlspecialchars($user['full_name']); ?> 👋</h5>
          <p class="mb-0" style="color:var(--text-muted);font-size:13px;">আজকের তারিখ: <?php echo date('d F Y'); ?></p>
        </div>
      </div>
      <a href="<?php echo SITE_URL; ?>/user/notifications.php" class="position-relative" style="color:var(--text-secondary);">
        <i class="bi bi-bell fs-5"></i>
        <?php if ($unreadCount > 0): ?><span class="badge-dot" style="top:-6px;right:-6px;"><?php echo $unreadCount; ?></span><?php endif; ?>
      </a>
    </div>

    <?php if ($activeNotice): ?>
    <div class="alert alert-info d-flex align-items-center gap-2 mb-4" data-aos="fade-down">
      <i class="bi bi-megaphone-fill"></i>
      <strong><?php echo htmlspecialchars($activeNotice['title']); ?>:</strong>
      <?php echo htmlspecialchars(substr($activeNotice['content'],0,120)); ?>...
    </div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(99,102,241,0.15);color:var(--primary);">💰</div>
          <div class="stat-value"><?php echo formatTaka($wallet['balance']); ?></div>
          <div class="stat-label">ওয়ালেট ব্যালেন্স</div>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(16,185,129,0.15);color:var(--success);">📈</div>
          <div class="stat-value"><?php echo formatTaka($wallet['total_received']); ?></div>
          <div class="stat-label">মোট প্রাপ্ত</div>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:var(--warning);">📤</div>
          <div class="stat-value"><?php echo formatTaka($wallet['total_withdrawn']); ?></div>
          <div class="stat-label">মোট উইথড্র</div>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-card">
          <div class="stat-icon" style="background:rgba(6,182,212,0.15);color:var(--accent);">📋</div>
          <div class="stat-value" style="font-size:18px;">
            <?php
            if (!$application) echo '<span style="color:var(--text-muted)">নেই</span>';
            elseif ($application['status']==='approved') echo '<span style="color:var(--success)">অনুমোদিত</span>';
            elseif ($application['status']==='rejected') echo '<span style="color:var(--danger)">বাতিল</span>';
            else echo '<span style="color:var(--warning)">পেন্ডিং</span>';
            ?>
          </div>
          <div class="stat-label">আবেদনের অবস্থা</div>
        </div>
      </div>
    </div>

    <!-- Application & Payment Status -->
    <div class="row g-3 mb-4">
      <div class="col-lg-6" data-aos="fade-up">
        <div class="glass-card h-100">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-file-earmark-text me-2" style="color:var(--primary);"></i>আবেদনের অবস্থা</h6>
          <?php if (!$application): ?>
          <div class="text-center py-4">
            <div style="font-size:48px;margin-bottom:16px;">📋</div>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">আপনি এখনও আবেদন করেননি।</p>
            <a href="<?php echo SITE_URL; ?>/user/apply.php" class="btn-gradient btn btn-sm"><i class="bi bi-plus"></i> এখনই আবেদন করুন</a>
          </div>
          <?php else: ?>
          <div class="timeline">
            <div class="timeline-item <?php echo 'success'; ?>">
              <div class="timeline-dot"></div>
              <div class="timeline-title">আবেদন জমা</div>
              <div class="timeline-time"><?php echo date('d M Y', strtotime($application['created_at'])); ?></div>
            </div>
            <?php if ($payment): ?>
            <div class="timeline-item <?php echo $payment['status']==='approved'?'success':($payment['status']==='rejected'?'danger':'warning'); ?>">
              <div class="timeline-dot"></div>
              <div class="timeline-title">পেমেন্ট: <?php echo $payment['status']==='approved'?'অনুমোদিত':($payment['status']==='rejected'?'বাতিল':'পেন্ডিং'); ?></div>
              <div class="timeline-time"><?php echo date('d M Y', strtotime($payment['created_at'])); ?></div>
            </div>
            <?php else: ?>
            <div class="timeline-item warning">
              <div class="timeline-dot"></div>
              <div class="timeline-title">পেমেন্ট বাকি</div>
              <div><a href="<?php echo SITE_URL; ?>/user/my-application.php" style="font-size:13px;color:var(--primary);">এখনই পরিশোধ করুন →</a></div>
            </div>
            <?php endif; ?>
            <div class="timeline-item <?php echo $application['status']==='approved'?'success':($application['status']==='rejected'?'danger':''); ?>">
              <div class="timeline-dot"></div>
              <div class="timeline-title">চূড়ান্ত অনুমোদন: <?php echo $application['status']==='approved'?'✅ অনুমোদিত':($application['status']==='rejected'?'❌ বাতিল':'⏳ অপেক্ষামান'); ?></div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="glass-card h-100">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-bell me-2" style="color:var(--primary);"></i>সাম্প্রতিক বিজ্ঞপ্তি</h6>
          <?php if (empty($notifs)): ?>
          <div class="text-center py-4" style="color:var(--text-muted);font-size:14px;">কোনো বিজ্ঞপ্তি নেই।</div>
          <?php else: ?>
          <?php foreach ($notifs as $n): ?>
          <div class="d-flex gap-3 mb-3 pb-3" style="border-bottom:1px solid var(--border);">
            <div style="width:36px;height:36px;border-radius:10px;background:rgba(99,102,241,0.15);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">🔔</div>
            <div>
              <div style="font-size:13px;font-weight:600;color:var(--text-primary);"><?php echo htmlspecialchars($n['title']); ?></div>
              <div style="font-size:12px;color:var(--text-muted);"><?php echo timeAgo($n['created_at']); ?></div>
            </div>
            <?php if (!$n['is_read']): ?><div style="width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;margin-top:4px;"></div><?php endif; ?>
          </div>
          <?php endforeach; ?>
          <a href="<?php echo SITE_URL; ?>/user/notifications.php" style="font-size:13px;color:var(--primary);">সব বিজ্ঞপ্তি দেখুন →</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Recent Transactions -->
    <div class="glass-card" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="font-weight:700;margin:0;"><i class="bi bi-clock-history me-2" style="color:var(--primary);"></i>সাম্প্রতিক লেনদেন</h6>
        <a href="<?php echo SITE_URL; ?>/user/transactions.php" style="font-size:13px;color:var(--primary);">সব দেখুন →</a>
      </div>
      <?php if (empty($recentTrans)): ?>
      <div class="text-center py-4" style="color:var(--text-muted);font-size:14px;">কোনো লেনদেন নেই।</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-borderless mb-0">
          <thead><tr><th>বিবরণ</th><th>ধরন</th><th>পরিমাণ</th><th>তারিখ</th></tr></thead>
          <tbody>
            <?php foreach ($recentTrans as $t): ?>
            <tr>
              <td><?php echo htmlspecialchars($t['description']); ?></td>
              <td>
                <?php if ($t['type']==='credit'): ?><span class="badge-status badge-approved">ক্রেডিট</span>
                <?php elseif ($t['type']==='debit'): ?><span class="badge-status badge-rejected">ডেবিট</span>
                <?php elseif ($t['type']==='withdraw'): ?><span class="badge-status badge-pending">উইথড্র</span>
                <?php else: ?><span class="badge-status" style="background:rgba(6,182,212,0.15);color:var(--accent);border:1px solid rgba(6,182,212,0.3);">পেমেন্ট</span>
                <?php endif; ?>
              </td>
              <td style="color:<?php echo in_array($t['type'],['credit']) ? 'var(--success)' : 'var(--danger)'; ?>;font-weight:600;">
                <?php echo ($t['type']==='credit'?'+':'-') . formatTaka($t['amount']); ?>
              </td>
              <td style="font-size:13px;color:var(--text-muted);"><?php echo timeAgo($t['created_at']); ?></td>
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
