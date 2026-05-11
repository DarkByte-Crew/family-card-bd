<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$user = getUser();
$wallet = getWallet($user['id']);
$unread = getUnreadNotificationCount($user['id']);
?>
<div class="user-sidebar" id="userSidebar">
  <div class="sidebar-header">
    <div class="user-avatar-wrap">
      <img src="<?php echo SITE_URL . '/uploads/profiles/' . ($user['profile_picture'] ?? 'default.png'); ?>" class="sidebar-avatar" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-avatar.png'" alt="">
      <div class="sidebar-user-info">
        <div class="sidebar-user-name"><?php echo htmlspecialchars($user['full_name']); ?></div>
        <div class="sidebar-user-email"><?php echo htmlspecialchars($user['email']); ?></div>
      </div>
    </div>
    <button class="sidebar-close d-lg-none" id="sidebarClose"><i class="bi bi-x-lg"></i></button>
  </div>
  <div class="sidebar-balance">
    <div class="balance-label">ওয়ালেট ব্যালেন্স</div>
    <div class="balance-amount"><?php echo formatTaka($wallet['balance']); ?></div>
  </div>
  <nav class="sidebar-nav">
    <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="sidebar-item <?php echo $currentPage==='dashboard.php'?'active':''; ?>">
      <i class="bi bi-speedometer2"></i><span>ড্যাশবোর্ড</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/apply.php" class="sidebar-item <?php echo $currentPage==='apply.php'?'active':''; ?>">
      <i class="bi bi-file-earmark-plus"></i><span>আবেদন করুন</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/my-application.php" class="sidebar-item <?php echo $currentPage==='my-application.php'?'active':''; ?>">
      <i class="bi bi-file-earmark-text"></i><span>আমার আবেদন</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/wallet.php" class="sidebar-item <?php echo $currentPage==='wallet.php'?'active':''; ?>">
      <i class="bi bi-wallet2"></i><span>ওয়ালেট</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/withdraw.php" class="sidebar-item <?php echo $currentPage==='withdraw.php'?'active':''; ?>">
      <i class="bi bi-arrow-up-circle"></i><span>উইথড্র</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/transactions.php" class="sidebar-item <?php echo $currentPage==='transactions.php'?'active':''; ?>">
      <i class="bi bi-clock-history"></i><span>লেনদেন</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/notifications.php" class="sidebar-item <?php echo $currentPage==='notifications.php'?'active':''; ?>">
      <i class="bi bi-bell"></i><span>নোটিফিকেশন</span>
      <?php if ($unread > 0): ?><span class="nav-badge"><?php echo $unread; ?></span><?php endif; ?>
    </a>
    <a href="<?php echo SITE_URL; ?>/user/profile.php" class="sidebar-item <?php echo $currentPage==='profile.php'?'active':''; ?>">
      <i class="bi bi-person-gear"></i><span>প্রোফাইল সেটিংস</span>
    </a>
    <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="sidebar-item text-danger-light">
      <i class="bi bi-box-arrow-right"></i><span>লগআউট</span>
    </a>
  </nav>
</div>
<div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>
<!-- Mobile Bottom Nav -->
<nav class="mobile-bottom-nav d-lg-none">
  <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="mobile-nav-item <?php echo $currentPage==='dashboard.php'?'active':''; ?>">
    <i class="bi bi-speedometer2"></i><span>হোম</span>
  </a>
  <a href="<?php echo SITE_URL; ?>/user/apply.php" class="mobile-nav-item <?php echo $currentPage==='apply.php'?'active':''; ?>">
    <i class="bi bi-file-earmark-plus"></i><span>আবেদন</span>
  </a>
  <a href="<?php echo SITE_URL; ?>/user/wallet.php" class="mobile-nav-item <?php echo $currentPage==='wallet.php'?'active':''; ?>">
    <i class="bi bi-wallet2"></i><span>ওয়ালেট</span>
  </a>
  <a href="<?php echo SITE_URL; ?>/user/notifications.php" class="mobile-nav-item <?php echo $currentPage==='notifications.php'?'active':''; ?> position-relative">
    <i class="bi bi-bell"></i>
    <?php if ($unread > 0): ?><span class="mobile-badge"><?php echo $unread; ?></span><?php endif; ?>
    <span>বিজ্ঞপ্তি</span>
  </a>
  <a href="<?php echo SITE_URL; ?>/user/profile.php" class="mobile-nav-item <?php echo $currentPage==='profile.php'?'active':''; ?>">
    <i class="bi bi-person"></i><span>প্রোফাইল</span>
  </a>
</nav>
