<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$admin = getAdmin();
?>
<div class="admin-sidebar">
  <div class="admin-sidebar-header">
    <div class="admin-sidebar-title">&#9679; Family Card BD</div>
    <div class="admin-sidebar-sub">অ্যাডমিন প্যানেল</div>
  </div>
  <nav class="admin-nav">
    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="admin-nav-item <?php echo $currentPage==='dashboard.php'?'active':''; ?>">
      <i class="bi bi-speedometer2"></i> ড্যাশবোর্ড
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/users.php" class="admin-nav-item <?php echo $currentPage==='users.php'?'active':''; ?>">
      <i class="bi bi-people"></i> ব্যবহারকারী ব্যবস্থাপনা
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="admin-nav-item <?php echo $currentPage==='applications.php'?'active':''; ?>">
      <i class="bi bi-file-earmark-text"></i> আবেদন ব্যবস্থাপনা
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/payments.php" class="admin-nav-item <?php echo $currentPage==='payments.php'?'active':''; ?>">
      <i class="bi bi-credit-card"></i> পেমেন্ট ব্যবস্থাপনা
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/withdraws.php" class="admin-nav-item <?php echo $currentPage==='withdraws.php'?'active':''; ?>">
      <i class="bi bi-arrow-up-circle"></i> উইথড্র ব্যবস্থাপনা
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/wallet.php" class="admin-nav-item <?php echo $currentPage==='wallet.php'?'active':''; ?>">
      <i class="bi bi-wallet2"></i> ওয়ালেট ব্যবস্থাপনা
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/notices.php" class="admin-nav-item <?php echo $currentPage==='notices.php'?'active':''; ?>">
      <i class="bi bi-megaphone"></i> বিজ্ঞপ্তি
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="admin-nav-item <?php echo $currentPage==='settings.php'?'active':''; ?>">
      <i class="bi bi-gear"></i> সেটিংস
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/logs.php" class="admin-nav-item <?php echo $currentPage==='logs.php'?'active':''; ?>">
      <i class="bi bi-journal-text"></i> অ্যাডমিন লগ
    </a>
    <hr style="border-color:var(--border);margin:12px;">
    <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="admin-nav-item" style="color:var(--danger)!important;">
      <i class="bi bi-box-arrow-right"></i> লগআউট
    </a>
  </nav>
</div>
