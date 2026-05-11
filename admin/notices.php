<?php
$pageTitle = 'বিজ্ঞপ্তি ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$notices = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">বিজ্ঞপ্তি ব্যবস্থাপনা</h5>
      <button class="btn-gradient btn btn-sm" data-bs-toggle="modal" data-bs-target="#addNoticeModal">
        <i class="bi bi-plus"></i> নতুন বিজ্ঞপ্তি
      </button>
    </div>
    <div class="glass-card">
      <?php if (empty($notices)): ?>
      <div class="text-center py-5" style="color:var(--text-muted);">কোনো বিজ্ঞপ্তি নেই।</div>
      <?php else: ?>
      <?php foreach ($notices as $n): ?>
      <div class="p-3 mb-3" style="background:var(--bg-dark);border-radius:var(--radius-sm);border:1px solid var(--border);">
        <div class="d-flex justify-content-between align-items-start">
          <div style="flex:1;">
            <h6 style="font-weight:700;margin-bottom:6px;"><?php echo htmlspecialchars($n['title']); ?></h6>
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:8px;"><?php echo htmlspecialchars($n['content']); ?></p>
            <div style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y', strtotime($n['created_at'])); ?></div>
          </div>
          <div class="d-flex gap-2 ms-3">
            <span class="badge-status <?php echo $n['is_active']?'badge-approved':'badge-rejected'; ?>"><?php echo $n['is_active']?'সক্রিয়':'নিষ্ক্রিয়'; ?></span>
            <button class="btn btn-sm btn-danger-grad" onclick="deleteNotice(<?php echo $n['id']; ?>)"><i class="bi bi-trash"></i></button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<!-- Add Notice Modal -->
<div class="modal fade" id="addNoticeModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border);">
      <div class="modal-header" style="border-color:var(--border);">
        <h5 class="modal-title" style="color:var(--text-primary);">নতুন বিজ্ঞপ্তি যোগ করুন</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="noticeForm">
          <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
          <div class="mb-3">
            <label class="form-label">শিরোনাম</label>
            <input type="text" class="form-control" name="title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">বিষয়বস্তু</label>
            <textarea class="form-control" name="content" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn-gradient btn w-100">বিজ্ঞপ্তি প্রকাশ করুন</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
var siteUrl='<?php echo SITE_URL; ?>';var csrf='<?php echo $csrfToken; ?>';
$('#noticeForm').on('submit',function(e){e.preventDefault();ajaxSubmit(this,siteUrl+'/api/admin/add-notice.php',function(data){showSuccess(data.message,function(){location.reload();});});});
function deleteNotice(id){showConfirm('বিজ্ঞপ্তি মুছুন','এই বিজ্ঞপ্তিটি মুছে ফেলবেন?',function(){$.post(siteUrl+'/api/admin/add-notice.php',{id:id,action:'delete',csrf_token:csrf},function(res){var d=typeof res==='string'?JSON.parse(res):res;if(d.success)location.reload();else showError(d.message);});});}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
