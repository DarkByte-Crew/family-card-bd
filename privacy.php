<?php
$pageTitle = 'গোপনীয়তা নীতি';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5 mt-5" style="background:var(--bg-darker);">
  <div class="container py-5">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">গোপনীয়তা <span class="gradient-text">নীতি</span></h2>
      <p style="color:var(--text-muted);">সর্বশেষ আপডেট: <?php echo date('d F Y'); ?></p>
    </div>
    <div class="col-lg-8 mx-auto" data-aos="fade-up">
      <div class="glass-card p-4" style="line-height:1.9;color:var(--text-secondary);">
        <h5 style="color:var(--text-primary);font-weight:700;margin-bottom:16px;">১. তথ্য সংগ্রহ</h5>
        <p>আমরা নিম্নলিখিত তথ্য সংগ্রহ করি: নাম, ইমেইল, মোবাইল নম্বর, জাতীয় পরিচয়পত্র, ঠিকানা এবং ছবি। এই তথ্যগুলো আবেদন যাচাইয়ের জন্য প্রয়োজন।</p>
        <h5 style="color:var(--text-primary);font-weight:700;margin:24px 0 16px;">২. তথ্য ব্যবহার</h5>
        <p>আপনার তথ্য শুধুমাত্র সেবা প্রদানের উদ্দেশ্যে ব্যবহার করা হয়। তৃতীয় পক্ষের সাথে কোনো তথ্য শেয়ার করা হয় না।</p>
        <h5 style="color:var(--text-primary);font-weight:700;margin:24px 0 16px;">৩. তথ্য সুরক্ষা</h5>
        <p>আপনার পাসওয়ার্ড bcrypt দিয়ে হ্যাশ করা হয়। ডকুমেন্ট নিরাপদ সার্ভারে সংরক্ষিত। SSL/TLS এনক্রিপশন ব্যবহার করা হয়।</p>
        <h5 style="color:var(--text-primary);font-weight:700;margin:24px 0 16px;">৪. কুকি নীতি</h5>
        <p>আমরা সেশন ম্যানেজমেন্টের জন্য কুকি ব্যবহার করি। "মনে রাখুন" অপশন ব্যবহার করলে একটি নিরাপদ কুকি সংরক্ষণ করা হয়।</p>
        <h5 style="color:var(--text-primary);font-weight:700;margin:24px 0 16px;">৫. আপনার অধিকার</h5>
        <ul>
          <li>আপনার তথ্য দেখার অধিকার</li>
          <li>তথ্য সংশোধনের অধিকার</li>
          <li>অ্যাকাউন্ট মুছে ফেলার অনুরোধ করার অধিকার</li>
        </ul>
        <h5 style="color:var(--text-primary);font-weight:700;margin:24px 0 16px;">৬. যোগাযোগ</h5>
        <p>গোপনীয়তা সংক্রান্ত যেকোনো প্রশ্নে <a href="<?php echo SITE_URL; ?>/contact.php" style="color:var(--primary);">আমাদের সাথে যোগাযোগ করুন</a>।</p>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
