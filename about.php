<?php
$pageTitle = 'আমাদের সম্পর্কে';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<section class="py-5 mt-5" style="background:var(--bg-darker);">
  <div class="container py-5">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-badge">সম্পর্কে জানুন</div>
      <h2 class="section-title">আমাদের সম্পর্কে</h2>
      <p class="section-subtitle">Family Card BD - বাংলাদেশের পরিবারগুলোর জন্য একটি বিশ্বস্ত সামাজিক সুরক্ষা প্ল্যাটফর্ম</p>
    </div>
    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6" data-aos="fade-right">
        <h3 style="font-weight:800;margin-bottom:20px;">আমাদের <span class="gradient-text">লক্ষ্য</span></h3>
        <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:16px;">Family Card BD বাংলাদেশের সাধারণ মানুষদের জন্য একটি ডিজিটাল সামাজিক সুরক্ষা ব্যবস্থা পরিচালনা করে। আমরা বিশ্বাস করি প্রতিটি পরিবার আর্থিক সহায়তার সুযোগ পাওয়ার যোগ্য।</p>
        <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:16px;">আমাদের প্ল্যাটফর্মের মাধ্যমে অনুমোদিত পরিবারগুলো নিয়মিত আর্থিক সহায়তা গ্রহণ করতে পারেন এবং সহজেই মোবাইল ব্যাংকিং এর মাধ্যমে উইথড্র করতে পারেন।</p>
        <div class="row g-3 mt-2">
          <?php
          $stats = [['১০,০০০+','নিবন্ধিত পরিবার'],['৫০,০০০+','লেনদেন সম্পন্ন'],['৫,০০,০০০+','টাকা বিতরণ'],['৯৮%','সন্তুষ্টি হার']];
          foreach ($stats as $s): ?>
          <div class="col-6">
            <div class="stat-card" style="padding:20px;">
              <div style="font-size:28px;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?php echo $s[0]; ?></div>
              <div style="font-size:13px;color:var(--text-muted);"><?php echo $s[1]; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="glass-card p-4">
          <h5 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-shield-check me-2" style="color:var(--success);"></i>আমাদের মূল্যবোধ</h5>
          <?php
          $values = [
            ['🎯','স্বচ্ছতা','আমরা সম্পূর্ণ স্বচ্ছ প্রক্রিয়ায় আবেদন যাচাই করি।'],
            ['🤝','বিশ্বাসযোগ্যতা','প্রতিটি পেমেন্ট নিরাপদ ও যাচাইযোগ্য।'],
            ['⚡','দ্রুত সেবা','আবেদন অনুমোদনের পর দ্রুত সুবিধা প্রদান।'],
            ['🛡️','নিরাপত্তা','আপনার তথ্য সম্পূর্ণ নিরাপদ ও এনক্রিপ্টেড।'],
          ];
          foreach ($values as $v): ?>
          <div class="d-flex gap-3 mb-3 pb-3" style="border-bottom:1px solid var(--border);">
            <div style="font-size:28px;"><?php echo $v[0]; ?></div>
            <div>
              <div style="font-weight:700;font-size:15px;"><?php echo $v[1]; ?></div>
              <div style="font-size:13px;color:var(--text-muted);"><?php echo $v[2]; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <!-- Team -->
    <div class="text-center mb-4" data-aos="fade-up"><h3 style="font-weight:800;">আমাদের <span class="gradient-text">দল</span></h3></div>
    <div class="row g-4 justify-content-center">
      <?php
      $team = [['CEO & প্রতিষ্ঠাতা','মোহাম্মদ রহিম'],['CTO','ফাতেমা বেগম'],['অপারেশন ম্যানেজার','করিম সাহেব']];
      foreach ($team as $i => $t): ?>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $i*100; ?>">
        <div class="glass-card text-center p-4">
          <div style="width:80px;height:80px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 16px;">👤</div>
          <h6 style="font-weight:700;margin-bottom:4px;"><?php echo $t[1]; ?></h6>
          <div style="font-size:13px;color:var(--primary);"><?php echo $t[0]; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
