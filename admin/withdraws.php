<?php
$pageTitle = 'উইথড্র ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$withdraws = $pdo->query("SELECT w.*,u.full_name,u.email FROM withdraws w JOIN users u ON w.user_id=u.id ORDER BY w.created_at DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">উইথড্র ব্যবস্থাপনা</h5>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-end mb-3">
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>ইউজার</th><th>পরিমাণ</th><th>পদ্ধতি</th><th>অ্যাকাউন্ট</th><th>অবস্থা</th><th>তারিখ</th><th>অ্যাকশন</th></tr></thead>
          <tbody>
            <?php foreach ($withdraws as $i => $w): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><div style="font-weight:600;"><?php echo htmlspecialchars($w['full_name']); ?></div><div style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($w['email']); ?></div></td>
              <td style="font-weight:700;color:var(--warning);"><?php echo formatTaka($w['amount']); ?></td>
              <td><span style="font-weight:700;"><?php echo strtoupper($w['method']); ?></span></td>
              <td style="font-family:monospace;"><?php echo htmlspecialchars($w['account_number']); ?></td>
              <td><?php
                if ($w['status']==='approved') echo '<span class="badge-status badge-approved">অনুমোদিত</span>';
                elseif ($w['status']==='rejected') echo '<span class="badge-status badge-rejected">বাতিল</span>';
                else echo '<span class="badge-status badge-pending">পেন্ডিং</span>';
              ?></td>
              <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y', strtotime($w['created_at'])); ?></td>
              <td>
                <?php if ($w['status']==='pending'): ?>
                <button class="btn btn-sm btn-success-grad" onclick="approveWd(<?php echo $w['id']; ?>)"><i class="bi bi-check"></i> অনুমোদন</button>
                <button class="btn btn-sm btn-danger-grad" onclick="rejectWd(<?php echo $w['id']; ?>,<?php echo $w['user_id']; ?>,<?php echo $w['amount']; ?>)"><i class="bi bi-x"></i> বাতিল</button>
                <?php else: ?>
                <span style="font-size:12px;color:var(--text-muted);">সম্পন্ন</span>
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
<script>
var siteUrl='<?php echo SITE_URL; ?>';var csrf='<?php echo $csrfToken; ?>';
function approveWd(id){showConfirm('উইথড্র অনুমোদন','এই উইথড্র অনুরোধটি অনুমোদন করবেন?',function(){showLoading();$.post(siteUrl+'/api/admin/manage-withdraw.php',{id:id,action:'approve',csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});});}
function rejectWd(id,uid,amount){Swal.fire({title:'বাতিলের কারণ',input:'textarea',inputPlaceholder:'কারণ লিখুন...',background:'#1e293b',color:'#e2e8f0',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonText:'বাতিল',confirmButtonText:'বাতিল করুন'}).then(function(r){if(r.isConfirmed){showLoading();$.post(siteUrl+'/api/admin/manage-withdraw.php',{id:id,user_id:uid,amount:amount,action:'reject',reason:r.value||'',csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});}});}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
