<?php
$pageTitle = 'হোম';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Stats
$pdo = getDB();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE email_verified=1")->fetchColumn();
$approvedCards = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='approved'")->fetchColumn();
$totalDistributed = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='credit'")->fetchColumn();

// Notices
$notices = $pdo->query("SELECT * FROM notices WHERE is_active=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();

// Testimonials (static for now)
$testimonials = [
    ['name'=>'রহিম উদ্দিন','city'=>'ঢাকা','text'=>'Family Card BD আমার পরিবারের জন্য অনেক উপকারী হয়েছে। প্রতি মাসে সহায়তা পাচ্ছি।','avatar'=>'র'],
    ['name'=>'করিম সাহেব','city'=>'চট্টগ্রাম','text'=>'আবেদন করার প্রক্রিয়া খুব সহজ ছিল। ২ দিনের মধ্যে অনুমোদন পেয়েছি।','avatar'=>'ক'],
    ['name'=>'ফাতেমা বেগম','city'=>'রাজশাহী','text'=>'bKash এ সরাসরি টাকা পাচ্ছি। সিস্টেম অনেক নিরাপদ এবং বিশ্বস্ত।','avatar'=>'ফ'],
];
?>

<?php if (!empty($notices)): ?>
<div class="notice-ticker" style="background:rgba(99,102,241,0.1);border-bottom:1px solid rgba(99,102,241,0.2);padding:8px 0;">
  <div class="container d-flex align-items-center gap-3">
    <span class="badge" style="background:var(--gradient);white-space:nowrap;">📢 বিজ্ঞপ্তি</span>
    <div class="notice-ticker-text" style="overflow:hidden;white-space:nowrap;font-size:13px;color:var(--text-secondary);">
      <?php foreach ($notices as $n): echo htmlspecialchars($n['title']) . ' &nbsp;&bull;&nbsp; '; endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="hero-bg"></div>
  <div class="hero-particles">
    <div class="particle" style="width:6px;height:6px;top:20%;left:10%;animation-duration:5s;"></div>
    <div class="particle" style="width:10px;height:10px;top:70%;left:80%;animation-duration:7s;background:var(--secondary);"></div>
    <div class="particle" style="width:8px;height:8px;top:40%;left:60%;animation-duration:6s;background:var(--accent);"></div>
    <div class="particle" style="width:5px;height:5px;top:80%;left:20%;animation-duration:8s;"></div>
  </div>
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="hero-badge"><i class="bi bi-shield-check-fill"></i> বিশ্বস্ত পারিবারিক সহায়তা প্ল্যাটফর্ম</div>
        <h1 class="hero-title">
          পরিবারের জন্য<br>
          <span class="gradient-text">নিরাপদ সহায়তা</span>
        </h1>
        <p class="hero-desc">Family Card BD-তে যোগ দিন এবং প্রতি মাসে আপনার পরিবারের জন্য আর্থিক সহায়তা গ্রহণ করুন। সহজ আবেদন, দ্রুত অনুমোদন।</p>
        <div class="hero-actions">
          <?php if (isLoggedIn()): ?>
          <a href="<?php echo SITE_URL; ?>/user/apply.php" class="btn-gradient btn btn-lg"><i class="bi bi-file-earmark-plus"></i> আবেদন করুন</a>
          <a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="btn-glass btn btn-lg"><i class="bi bi-speedometer2"></i> ড্যাশবোর্ড</a>
          <?php else: ?>
          <a href="<?php echo SITE_URL; ?>/auth/register.php" class="btn-gradient btn btn-lg"><i class="bi bi-person-plus"></i> আবেদন করুন</a>
          <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn-glass btn btn-lg"><i class="bi bi-box-arrow-in-right"></i> লগইন করুন</a>
          <?php endif; ?>
        </div>
        <div class="hero-stats" id="statsSection">
          <div class="hero-stat-item">
            <div class="hero-stat-value counter-val" data-target="<?php echo $totalUsers; ?>">০</div>
            <div class="hero-stat-label">মোট ইউজার</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-value counter-val" data-target="<?php echo $approvedCards; ?>">০</div>
            <div class="hero-stat-label">অনুমোদিত কার্ড</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-value gradient-text">৳<?php echo number_format($totalDistributed/1000,0); ?>K+</div>
            <div class="hero-stat-label">মোট বিতরণ</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="hero-card-preview">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <div>
              <div style="font-size:12px;opacity:0.7;margin-bottom:4px;">FAMILY CARD BD</div>
              <div style="font-size:20px;font-weight:700;">পারিবারিক কার্ড</div>
            </div>
            <div style="width:50px;height:50px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;">🏠</div>
          </div>
          <div style="font-size:24px;letter-spacing:3px;margin-bottom:8px;font-family:monospace;">XXXX XXXX XXXX</div>
          <div style="font-size:13px;opacity:0.7;margin-bottom:24px;">পরিবার সদস্য: ০৪</div>
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
              <div style="font-size:11px;opacity:0.7;">মাসিক সহায়তা</div>
              <div style="font-size:22px;font-weight:700;">৳ ৫,০০০</div>
            </div>
            <div style="text-align:right;">
              <div style="font-size:11px;opacity:0.7;">স্ট্যাটাস</div>
              <div style="font-size:14px;background:rgba(255,255,255,0.2);padding:4px 12px;border-radius:20px;">সক্রিয়</div>
            </div>
          </div>
          <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
          <div style="position:absolute;bottom:-30px;left:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.03);"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES SECTION -->
<section class="features-section" id="features">
  <div class="container">
    <div class="text-center" data-aos="fade-up">
      <h2 class="section-title">আমাদের <span class="gradient-text">সুবিধাসমূহ</span></h2>
      <p class="section-subtitle">Family Card BD-এর মাধ্যমে পরিবারের জন্য সহজেই সহায়তা পান</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-card">
          <div class="feature-icon" style="color:#6366f1;">💰</div>
          <h4 class="feature-title">মাসিক সহায়তা</h4>
          <p class="feature-desc">প্রতি মাসে নিয়মিত আর্থিক সহায়তা সরাসরি আপনার ওয়ালেটে জমা হবে।</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-card">
          <div class="feature-icon" style="color:#10b981;">🔒</div>
          <h4 class="feature-title">নিরাপদ সিস্টেম</h4>
          <p class="feature-desc">উন্নত নিরাপত্তা ব্যবস্থার মাধ্যমে আপনার তথ্য ও অর্থ সম্পূর্ণ সুরক্ষিত।</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-card">
          <div class="feature-icon" style="color:#f59e0b;">📱</div>
          <h4 class="feature-title">সহজ উইথড্র</h4>
          <p class="feature-desc">bKash বা Nagad এ মাত্র কয়েকটি স্টেপে সহজেই টাকা তুলুন।</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="feature-card">
          <div class="feature-icon" style="color:#06b6d4;">⚡</div>
          <h4 class="feature-title">দ্রুত অনুমোদন</h4>
          <p class="feature-desc">আবেদন জমা দেওয়ার পরে দ্রুততার সাথে যাচাই ও অনুমোদন প্রদান করা হয়।</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="steps-section" id="howItWorks">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">কীভাবে <span class="gradient-text">কাজ করে</span></h2>
      <p class="section-subtitle">মাত্র পাঁচটি ধাপে আপনার Family Card সক্রিয় করুন</p>
    </div>
    <div class="row g-4">
      <?php
      $steps = [
        ['num'=>1,'title'=>'অ্যাকাউন্ট তৈরি করুন','desc'=>'ইমেইল ও ফোন নম্বর দিয়ে নিবন্ধন করুন','icon'=>'👤'],
        ['num'=>2,'title'=>'আবেদন করুন','desc'=>'ফর্ম পূরণ করুন এবং ডকুমেন্ট আপলোড করুন','icon'=>'📋'],
        ['num'=>3,'title'=>'ফি জমা দিন','desc'=>'৫০০ টাকা আবেদন ফি bKash/Nagad-এ পরিশোধ করুন','icon'=>'💳'],
        ['num'=>4,'title'=>'অনুমোদন নিন','desc'=>'আপনার আবেদন যাচাই ও অনুমোদন করা হবে','icon'=>'✅'],
        ['num'=>5,'title'=>'সহায়তা গ্রহণ করুন','desc'=>'প্রতি মাসে ওয়ালেটে টাকা পান এবং উইথড্র করুন','icon'=>'🎉'],
      ];
      foreach ($steps as $i => $step): ?>
      <div class="col-6 col-md-4 col-lg" data-aos="fade-up" data-aos-delay="<?php echo $i*100; ?>">
        <div class="step-item">
          <div class="step-number"><?php echo $step['num']; ?></div>
          <div style="font-size:28px;margin-bottom:12px;"><?php echo $step['icon']; ?></div>
          <h5 class="step-title"><?php echo $step['title']; ?></h5>
          <p class="step-desc"><?php echo $step['desc']; ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section style="padding:80px 0;" id="testimonials">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">সদস্যদের <span class="gradient-text">মতামত</span></h2>
    </div>
    <div class="row g-4">
      <?php foreach ($testimonials as $i => $t): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $i*100; ?>">
        <div class="glass-card h-100">
          <div class="d-flex align-items-center gap-3 mb-16" style="margin-bottom:16px;">
            <div style="width:48px;height:48px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-size:20px;color:white;font-weight:700;"><?php echo $t['avatar']; ?></div>
            <div>
              <div style="font-weight:700;font-size:15px;"><?php echo $t['name']; ?></div>
              <div style="font-size:12px;color:var(--text-muted);"><?php echo $t['city']; ?></div>
            </div>
            <div class="ms-auto" style="color:#f59e0b;">★★★★★</div>
          </div>
          <p style="font-size:14px;color:var(--text-secondary);line-height:1.7;">"<?php echo $t['text']; ?>"</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="padding:80px 0;background:rgba(30,41,59,0.3);" id="faq">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">সাধারণ <span class="gradient-text">প্রশ্নোত্তর</span></h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="faqAccordion">
          <?php
          $faqs = [
            ['q'=>'Family Card BD কী?','a'=>'Family Card BD একটি পারিবারিক সহায়তা প্ল্যাটফর্ম যেখানে অনুমোদিত সদস্যরা প্রতি মাসে আর্থিক সহায়তা পান।'],
            ['q'=>'আবেদন ফি কত?','a'=>'আবেদন ফি ৫০০ টাকা। এটি একবারই প্রদান করতে হবে।'],
            ['q'=>'কোথায় টাকা পাঠানো হয়?','a'=>'টাকা আপনার ওয়ালেটে জমা হয় এবং সেখান থেকে bKash বা Nagad-এ উইথড্র করতে পারবেন।'],
            ['q'=>'আবেদন অনুমোদনে কতদিন লাগে?','a'=>'সাধারণত ২-৩ কার্যদিবসের মধ্যে আবেদন যাচাই করা হয়।'],
            ['q'=>'সর্বনিম্ন উইথড্র পরিমাণ কত?','a'=>'সর্বনিম্ন ১০০ টাকা উইথড্র করা যাবে।'],
          ];
          foreach ($faqs as $i => $faq): ?>
          <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?php echo $i*50; ?>">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>">
                <?php echo $faq['q']; ?>
              </button>
            </h2>
            <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body"><?php echo $faq['a']; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
          <a href="<?php echo SITE_URL; ?>/faq.php" class="btn-glass btn">আরও প্রশ্নোত্তর দেখুন</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT CTA -->
<section style="padding:80px 0;" id="contact">
  <div class="container">
    <div class="glass-card text-center" style="padding:60px 40px;" data-aos="zoom-in">
      <h2 class="section-title">আজই শুরু করুন</h2>
      <p class="section-subtitle mb-32" style="margin-bottom:32px;">Family Card BD-তে যোগ দিন এবং আপনার পরিবারের ভবিষ্যৎ সুরক্ষিত করুন।</p>
      <?php if (!isLoggedIn()): ?>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="<?php echo SITE_URL; ?>/auth/register.php" class="btn-gradient btn btn-lg"><i class="bi bi-person-plus"></i> এখনই নিবন্ধন করুন</a>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-glass btn btn-lg"><i class="bi bi-envelope"></i> যোগাযোগ করুন</a>
      </div>
      <?php else: ?>
      <a href="<?php echo SITE_URL; ?>/user/apply.php" class="btn-gradient btn btn-lg"><i class="bi bi-file-earmark-plus"></i> আবেদন করুন</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="main-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="footer-brand gradient-text"><?php echo $siteName; ?></div>
        <p class="footer-desc">পারিবারিক সহায়তার জন্য বিশ্বস্ত প্ল্যাটফর্ম। নিরাপদ, সহজ এবং স্বচ্ছ প্রক্রিয়ায় আর্থিক সহায়তা।</p>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="footer-title">কুইক লিংক</h6>
        <ul class="footer-links">
          <li><a href="<?php echo SITE_URL; ?>/">হোম</a></li>
          <li><a href="<?php echo SITE_URL; ?>/about.php">আমাদের সম্পর্কে</a></li>
          <li><a href="<?php echo SITE_URL; ?>/faq.php">প্রশ্নোত্তর</a></li>
          <li><a href="<?php echo SITE_URL; ?>/contact.php">যোগাযোগ</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="footer-title">আইনি তথ্য</h6>
        <ul class="footer-links">
          <li><a href="<?php echo SITE_URL; ?>/terms.php">শর্তাবলী</a></li>
          <li><a href="<?php echo SITE_URL; ?>/privacy.php">প্রাইভেসি পলিসি</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h6 class="footer-title">অ্যাকাউন্ট</h6>
        <ul class="footer-links">
          <?php if (!isLoggedIn()): ?>
          <li><a href="<?php echo SITE_URL; ?>/auth/register.php">নিবন্ধন করুন</a></li>
          <li><a href="<?php echo SITE_URL; ?>/auth/login.php">লগইন করুন</a></li>
          <?php else: ?>
          <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php">ড্যাশবোর্ড</a></li>
          <li><a href="<?php echo SITE_URL; ?>/auth/logout.php">লগআউট</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
      <p class="footer-copy mb-0">&copy; <?php echo date('Y'); ?> <?php echo $siteName; ?> - সকল অধিকার সংরক্ষিত</p>
      <p class="footer-copy mb-0">বাংলাদেশে তৈরি 🇧🇩</p>
    </div>
  </div>
</footer>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
