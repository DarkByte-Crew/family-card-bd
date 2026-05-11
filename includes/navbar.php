<?php
$siteName = getSetting('site_name') ?: SITE_NAME;
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>/">
      <span class="brand-icon">&#9679;</span> <?php echo $siteName; ?>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/">হোম</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/about.php">আমাদের সম্পর্কে</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/faq.php">প্রশ্নোত্তর</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/contact.php">যোগাযোগ</a></li>
        <?php if (isLoggedIn()): ?>
        <li class="nav-item">
          <a class="nav-link position-relative" href="<?php echo SITE_URL; ?>/user/notifications.php">
            <i class="bi bi-bell-fill"></i>
            <?php if ($unreadCount > 0): ?>
            <span class="badge-dot"><?php echo $unreadCount; ?></span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
            <img src="<?php echo SITE_URL . '/uploads/profiles/' . ($currentUser['profile_picture'] ?? 'default.png'); ?>" class="avatar-sm" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-avatar.png'" alt="প্রোফাইল">
            <?php echo htmlspecialchars($currentUser['full_name']); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end glass-dropdown">
            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>ড্যাশবোর্ড</a></li>
            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/profile.php"><i class="bi bi-person me-2"></i>প্রোফাইল</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>লগআউট</a></li>
          </ul>
        </li>
        <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>/auth/login.php">লগইন</a></li>
        <li class="nav-item"><a class="btn btn-gradient ms-2" href="<?php echo SITE_URL; ?>/auth/register.php">নিবন্ধন করুন</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
