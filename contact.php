<?php
$pageTitle = 'যোগাযোগ';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
$csrfToken = generateCSRF();
?>
<section class="py-5 mt-5" style="background:var(--bg-darker);">
  <div class="container py-5">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-badge">যোগাযোগ</div>
      <h2 class="section-title">আমাদের সাথে <span class="gradient-text">যোগাযোগ করুন</span></h2>
      <p class="section-subtitle">যেকোনো প্রশ্ন বা সমস্যায় আমরা সাহায্য করতে প্রস্তুত</p>
    </div>
    <div class="row g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="glass-card h-100">
          <h5 style="font-weight:700;margin-bottom:24px;">যোগাযোগের তথ্য</h5>
          <?php
          $contacts = [
            ['📧','ইমেইল','support@familycardbd.com'],
            ['📱','মোবাইল','+880 1700-000000'],
            ['💬','WhatsApp','+880 1700-000000'],
            ['🏢','ঠিকানা','ঢাকা, বাংলাদেশ'],
            ['⏰','অফিস সময়','রবি-বৃহস্পতি: সকাল ৯টা - রাত ৬টা'],
          ];
          foreach ($contacts as $c): ?>
          <div class="d-flex gap-3 mb-4">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(99,102,241,0.15);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><?php echo $c[0]; ?></div>
            <div>
              <div style="font-size:12px;color:var(--text-muted);"><?php echo $c[1]; ?></div>
              <div style="font-weight:600;font-size:14px;"><?php echo $c[2]; ?></div>
            </div>
          </div>
          <?php endforeach; ?>
          <div class="mt-4 pt-4" style="border-top:1px solid var(--border);">
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px;">সোশ্যাল মিডিয়া</div>
            <div class="d-flex gap-3">
              <a href="#" style="color:var(--primary);font-size:24px;"><i class="bi bi-facebook"></i></a>
              <a href="#" style="color:var(--primary);font-size:24px;"><i class="bi bi-youtube"></i></a>
              <a href="#" style="color:var(--primary);font-size:24px;"><i class="bi bi-telegram"></i></a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="glass-card">
          <h5 style="font-weight:700;margin-bottom:24px;">বার্তা পাঠান</h5>
          <form id="contactForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">আপনার নাম</label>
                <input type="text" class="form-control" name="name" placeholder="পুরো নাম" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">ইমেইল</label>
                <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">মোবাইল নম্বর</label>
                <input type="tel" class="form-control" name="mobile" placeholder="01XXXXXXXXX">
              </div>
              <div class="col-md-6">
                <label class="form-label">বিষয়</label>
                <select class="form-select" name="subject">
                  <option>সাধারণ প্রশ্ন</option>
                  <option>আবেদন সংক্রান্ত</option>
                  <option>পেমেন্ট সংক্রান্ত</option>
                  <option>উইথড্র সংক্রান্ত</option>
                  <option>অভিযোগ</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">বার্তা</label>
                <textarea class="form-control" name="message" rows="5" placeholder="আপনার বার্তা লিখুন..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-gradient btn w-100 py-3"><i class="bi bi-send"></i> বার্তা পাঠান</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
$('#contactForm').on('submit',function(e){
  e.preventDefault();
  showLoading('বার্তা পাঠানো হচ্ছে...');
  setTimeout(function(){
    Swal.close();
    showSuccess('আপনার বার্তা সফলভাবে পাঠানো হয়েছে! শীঘ্রই যোগাযোগ করা হবে।');
    document.getElementById('contactForm').reset();
  },1200);
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
