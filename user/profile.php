<?php
$pageTitle = 'প্রোফাইল সেটিংস';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$csrfToken = generateCSRF();
$divisions = bangladeshDivisions();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">প্রোফাইল সেটিংস</h5>
    </div>
    <div class="row g-4">
      <!-- Profile Picture -->
      <div class="col-lg-4">
        <div class="glass-card text-center" data-aos="fade-up">
          <div style="position:relative;display:inline-block;margin-bottom:20px;">
            <img src="<?php echo SITE_URL.'/uploads/profiles/'.($user['profile_picture']??'default.png'); ?>" id="profilePreview" style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:4px solid var(--primary);" onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-avatar.png'" alt="">
            <label for="picInput" style="position:absolute;bottom:4px;right:4px;width:32px;height:32px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;color:#fff;">✏️</label>
          </div>
          <h5 style="font-weight:700;"><?php echo htmlspecialchars($user['full_name']); ?></h5>
          <p style="color:var(--text-muted);font-size:13px;"><?php echo htmlspecialchars($user['email']); ?></p>
          <form id="picForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="file" id="picInput" name="profile_picture" accept=".jpg,.jpeg,.png" style="display:none;" onchange="previewPic(this)">
            <button type="submit" class="btn-glass btn btn-sm mt-2" id="picSaveBtn" style="display:none;">ছবি সেভ করুন</button>
          </form>
        </div>
      </div>
      <!-- Profile Info -->
      <div class="col-lg-8">
        <div class="glass-card mb-3" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-person me-2" style="color:var(--primary);"></i>ব্যক্তিগত তথ্য আপডেট</h6>
          <form id="profileForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">পুরো নাম</label>
                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">মোবাইল নম্বর</label>
                <input type="tel" class="form-control" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">পিতার নাম</label>
                <input type="text" class="form-control" name="father_name" value="<?php echo htmlspecialchars($user['father_name']); ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">মাতার নাম</label>
                <input type="text" class="form-control" name="mother_name" value="<?php echo htmlspecialchars($user['mother_name']); ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">বিভাগ</label>
                <select class="form-select" id="division" name="division">
                  <?php foreach ($divisions as $d): ?>
                  <option value="<?php echo $d; ?>" <?php echo $user['division']==$d?'selected':''; ?>><?php echo $d; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">জেলা</label>
                <input type="text" class="form-control" name="district" value="<?php echo htmlspecialchars($user['district']); ?>">
              </div>
              <div class="col-12">
                <label class="form-label">পূর্ণ ঠিকানা</label>
                <textarea class="form-control" name="address" rows="2"><?php echo htmlspecialchars($user['address']); ?></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-gradient btn"><i class="bi bi-save"></i> তথ্য আপডেট করুন</button>
              </div>
            </div>
          </form>
        </div>
        <!-- Change Password -->
        <div class="glass-card" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-lock me-2" style="color:var(--primary);"></i>পাসওয়ার্ড পরিবর্তন</h6>
          <form id="passForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">বর্তমান পাসওয়ার্ড</label>
                <div class="input-group">
                  <input type="password" class="form-control" name="current_password" required>
                  <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label">নতুন পাসওয়ার্ড</label>
                <div class="input-group">
                  <input type="password" class="form-control" name="new_password" required>
                  <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label">নিশ্চিত করুন</label>
                <div class="input-group">
                  <input type="password" class="form-control" name="confirm_password" required>
                  <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-glass btn"><i class="bi bi-shield-lock"></i> পাসওয়ার্ড পরিবর্তন করুন</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function previewPic(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) { $('#profilePreview').attr('src', e.target.result); };
    reader.readAsDataURL(input.files[0]);
    $('#picSaveBtn').show();
  }
}
$('#picForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/update-profile-pic.php', function(data) {
    showSuccess(data.message, function() { location.reload(); });
  });
});
$('#profileForm').on('submit', function(e) {
  e.preventDefault();
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/update-profile.php', function(data) {
    showSuccess(data.message);
  });
});
$('#passForm').on('submit', function(e) {
  e.preventDefault();
  var np = $('[name="new_password"]').val();
  var cp = $('[name="confirm_password"]').val();
  if (np !== cp) { showError('নতুন পাসওয়ার্ড দুটি মিলছে না।'); return; }
  ajaxSubmit(this, '<?php echo SITE_URL; ?>/api/change-password.php', function(data) {
    showSuccess(data.message, function() { location.reload(); });
  });
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
