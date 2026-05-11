<?php
$pageTitle = 'সাধারণ প্রশ্নোত্তর';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
$faqs = [
  ['Family Card BD কী?','Family Card BD বাংলাদেশের পরিবারগুলোকে ডিজিটাল সামাজিক সুরক্ষা সুবিধা প্রদানকারী একটি অনলাইন প্ল্যাটফর্ম। অনুমোদিত পরিবারগুলো নিয়মিত আর্থিক সহায়তা পান।'],
  ['কীভাবে আবেদন করবো?','প্রথমে নিবন্ধন করুন, ইমেইল যাচাই করুন, তারপর ড্যাশবোর্ড থেকে "আবেদন করুন" বাটনে ক্লিক করুন এবং প্রয়োজনীয় তথ্য ও ডকুমেন্ট আপলোড করুন।'],
  ['আবেদন ফি কত?','আবেদন ফি মাত্র ৳৫০০। এটি একবারমাত্র প্রদান করতে হয়। bKash বা Nagad এর মাধ্যমে পেমেন্ট করা যায়।'],
  ['কতদিনের মধ্যে আবেদন অনুমোদিত হয়?','সাধারণত ৩-৭ কার্যদিবসের মধ্যে আবেদন যাচাই ও অনুমোদন করা হয়।'],
  ['কীভাবে টাকা উইথড্র করবো?','ড্যাশবোর্ডের "উইথড্র" মেনুতে গিয়ে পরিমাণ ও বিকাশ/নগদ নম্বর দিন। সর্বনিম্ন ৳১০০ উইথড্র করা যায়।'],
  ['কোন কোন মোবাইল ব্যাংকিং গ্রহণযোগ্য?','আমরা বর্তমানে bKash এবং Nagad সমর্থন করি।'],
  ['কোন কোন ডকুমেন্ট প্রয়োজন?','আবেদনের জন্য NID কার্ডের সামনে ও পেছনের ছবি এবং একটি স্পষ্ট সেলফি প্রয়োজন।'],
  ['আমার তথ্য কি নিরাপদ?','হ্যাঁ, আপনার সকল তথ্য এনক্রিপ্টেড আকারে সংরক্ষণ করা হয় এবং কারো সাথে শেয়ার করা হয় না।'],
];
?>
<section class="py-5 mt-5" style="background:var(--bg-darker);">
  <div class="container py-5">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-badge">FAQ</div>
      <h2 class="section-title">সাধারণ <span class="gradient-text">প্রশ্নোত্তর</span></h2>
      <p class="section-subtitle">আমাদের সম্পর্কে সাধারণ জিজ্ঞাসার উত্তর</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="accordion" id="faqAccordion">
          <?php foreach ($faqs as $i => $faq): ?>
          <div class="accordion-item glass-card mb-3" style="border:1px solid var(--border);" data-aos="fade-up" data-aos-delay="<?php echo $i*50; ?>">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i>0?'collapsed':''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>" style="background:transparent;color:var(--text-primary);font-weight:600;box-shadow:none;font-size:15px;">
                <span style="margin-right:12px;font-size:18px;">❓</span> <?php echo $faq[0]; ?>
              </button>
            </h2>
            <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i===0?'show':''; ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:var(--text-secondary);font-size:14px;line-height:1.8;padding-left:48px;"><?php echo $faq[1]; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
          <p style="color:var(--text-muted);margin-bottom:16px;">আপনার প্রশ্নের উত্তর পাননি?</p>
          <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-gradient btn"><i class="bi bi-chat-dots"></i> আমাদের সাথে যোগাযোগ করুন</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
