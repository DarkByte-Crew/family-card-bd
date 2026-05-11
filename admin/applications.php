<?php
$pageTitle = 'আবেদন ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$where = $status ? "WHERE a.status='$status'" : '';
$applications = $pdo->query("SELECT a.*,u.full_name,u.email,u.mobile FROM applications a JOIN users u ON a.user_id=u.id $where ORDER BY a.created_at DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">আবেদন ব্যবস্থাপনা</h5>
      <div class="d-flex gap-2">
        <a href="?" class="btn-glass btn btn-sm <?php echo !$status?'active':''; ?>">সকল</a>
        <a href="?status=pending" class="btn btn-sm <?php echo $status==='pending'?'btn-gradient':'btn-glass'; ?>">পেন্ডিং</a>
        <a href="?status=approved" class="btn btn-sm <?php echo $status==='approved'?'btn-success-grad':'btn-glass'; ?>">অনুমোদিত</a>
        <a href="?status=rejected" class="btn btn-sm <?php echo $status==='rejected'?'btn-danger-grad':'btn-glass'; ?>">বাতিল</a>
      </div>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <span style="font-size:14px;color:var(--text-muted);">মোট: <?php echo count($applications); ?> টি আবেদন</span>
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>নাম</th><th>মোবাইল</th><th>পেশা</th><th>অবস্থা</th><th>তারিখ</th><th>অ্যাকশন</th></tr></thead>
          <tbody>
            <?php foreach ($applications as $i => $a): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><div style="font-weight:600;"><?php echo htmlspecialchars($a['full_name']); ?></div><div style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($a['email']); ?></div></td>
              <td><?php echo htmlspecialchars($a['mobile']); ?></td>
              <td><?php echo htmlspecialchars($a['occupation']); ?></td>
              <td><?php
                if ($a['status']==='approved') echo '<span class="badge-status badge-approved">অনুমোদিত</span>';
                elseif ($a['status']==='rejected') echo '<span class="badge-status badge-rejected">বাতিল</span>';
                else echo '<span class="badge-status badge-pending">পেন্ডিং</span>';
              ?></td>
              <td style="font-size:13px;"><?php echo date('d M Y', strtotime($a['created_at'])); ?></td>
              <td>
                <button class="btn btn-sm btn-glass" onclick="viewApp(<?php echo htmlspecialchars(json_encode($a)); ?>)"><i class="bi bi-eye"></i></button>
                <?php if ($a['status']==='pending'): ?>
                <button class="btn btn-sm btn-success-grad" onclick="approveApp(<?php echo $a['id']; ?>)"><i class="bi bi-check"></i></button>
                <button class="btn btn-sm btn-danger-grad" onclick="rejectApp(<?php echo $a['id']; ?>)"><i class="bi bi-x"></i></button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border);">
      <div class="modal-header" style="border-color:var(--border);">
        <h5 class="modal-title" style="color:var(--text-primary);">আবেদনের বিবরণ</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalBody"></div>
    </div>
  </div>
</div>
<script>
var siteUrl = '<?php echo SITE_URL; ?>';
var csrf = '<?php echo $csrfToken; ?>';
function viewApp(a) {
  var html = '<div class="row g-3">' +
    '<div class="col-6"><b>নাম:</b> '+a.full_name+'</div>' +
    '<div class="col-6"><b>পেশা:</b> '+a.occupation+'</div>' +
    '<div class="col-6"><b>মাসিক আয়:</b> ৳'+a.monthly_income+'</div>' +
    '<div class="col-6"><b>পরিবার সদস্য:</b> '+a.family_members+' জন</div>' +
    '<div class="col-6"><b>বিকাশ:</b> '+a.bkash_number+'</div>' +
    '<div class="col-6"><b>নগদ:</b> '+a.nagad_number+'</div>' +
    '<div class="col-12"><b>বর্তমান ঠিকানা:</b><br>'+a.current_address+'</div>' +
    '<div class="col-12"><b>স্থায়ী ঠিকানা:</b><br>'+a.permanent_address+'</div>' +
    '<div class="col-4"><div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">NID সামনে</div><a href="'+siteUrl+'/uploads/nid/'+a.nid_front+'" target="_blank"><img src="'+siteUrl+'/uploads/nid/'+a.nid_front+'" style="width:100%;border-radius:8px;"></a></div>' +
    '<div class="col-4"><div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">NID পেছনে</div><a href="'+siteUrl+'/uploads/nid/'+a.nid_back+'" target="_blank"><img src="'+siteUrl+'/uploads/nid/'+a.nid_back+'" style="width:100%;border-radius:8px;"></a></div>' +
    '<div class="col-4"><div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">সেলফি</div><a href="'+siteUrl+'/uploads/selfies/'+a.selfie+'" target="_blank"><img src="'+siteUrl+'/uploads/selfies/'+a.selfie+'" style="width:100%;border-radius:8px;"></a></div>' +
    '</div>';
  document.getElementById('modalBody').innerHTML = html;
  new bootstrap.Modal(document.getElementById('viewModal')).show();
}
function approveApp(id) {
  showConfirm('আবেদন অনুমোদন', 'এই আবেদনটি অনুমোদন করবেন?', function() {
    showLoading();
    $.post(siteUrl+'/api/admin/manage-application.php', {id:id, action:'approve', csrf_token:csrf}, function(res) {
      Swal.close();
      var d = typeof res==='string'?JSON.parse(res):res;
      if (d.success) showSuccess(d.message, function(){location.reload();});
      else showError(d.message);
    });
  });
}
function rejectApp(id) {
  Swal.fire({
    title: 'বাতিলের কারণ',
    input: 'textarea',
    inputPlaceholder: 'বাতিলের কারণ লিখুন...',
    background: '#1e293b', color: '#e2e8f0',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonText: 'বাতিল',
    confirmButtonText: 'বাতিল করুন',
    preConfirm: function(val) { if (!val) { Swal.showValidationMessage('কারণ লিখুন'); } return val; }
  }).then(function(result) {
    if (result.isConfirmed) {
      showLoading();
      $.post(siteUrl+'/api/admin/manage-application.php', {id:id, action:'reject', reason:result.value, csrf_token:csrf}, function(res) {
        Swal.close();
        var d = typeof res==='string'?JSON.parse(res):res;
        if (d.success) showSuccess(d.message, function(){location.reload();});
        else showError(d.message);
      });
    }
  });
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
