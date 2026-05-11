<?php
$pageTitle = 'নোটিফিকেশন';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$pdo = getDB();
// Mark all as read
$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$user['id']]);
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$notifications = $stmt->fetchAll();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">বিজ্ঞপ্তি</h5>
    </div>
    <div class="glass-card" data-aos="fade-up">
      <?php if (empty($notifications)): ?>
      <div class="text-center py-5" style="color:var(--text-muted);">
        <div style="font-size:48px;margin-bottom:16px;">🔔</div>
        কোনো বিজ্ঞপ্তি নেই।
      </div>
      <?php else: ?>
      <?php foreach ($notifications as $n): ?>
      <div class="notification-item">
        <div class="d-flex gap-3">
          <div style="width:40px;height:40px;border-radius:12px;background:rgba(99,102,241,0.15);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🔔</div>
          <div style="flex:1;">
            <div class="notif-title"><?php echo htmlspecialchars($n['title']); ?></div>
            <div class="notif-msg"><?php echo htmlspecialchars($n['message']); ?></div>
            <div class="notif-time"><?php echo timeAgo($n['created_at']); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
