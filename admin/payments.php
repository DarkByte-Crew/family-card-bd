<?php
$pageTitle = 'পেমেন্ট ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$payments = $pdo->query("SELECT p.*,u.full_name,u.email FROM payments p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">পেমেন্ট ব্যবস্থাপনা</h5>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-end mb-3">
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>ইউজার</th><th>পদ্ধতি</th><th>Trx ID</th><th>পরিমাণ</th><th>অবস্থা</th><th>তারিখ</th><th>অ্যাকশন</th></tr></thead>
          <tbody>
            <?php foreach ($payments as $i => $p): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><div style="font-weight:600;"><?php echo htmlspecialchars($p['full_name']); ?></div><div style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($p['email']); ?></div></td>
              <td><span style="font-weight:700;"><?php echo strtoupper($p['method']); ?></span></td>
              <td style="font-family:monospace;font-size:13px;"><?php echo htmlspecialchars($p['transaction_id']); ?></td>
              <td style="font-weight:700;color:var(--success);"><?php echo formatTaka($p['amount']); ?></td>
              <td><?php
                if ($p['status']==='approved') echo '<span class="badge-status badge-approved">অনুমোদিত</span>';
                elseif ($p['status']==='rejected') echo '<span class="badge-status badge-rejected">বাতিল</span>';
                else echo '<span class="badge-status badge-pending">পেন্ডিং</span>';
              ?></td>
              <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y', strtotime($p['created_at'])); ?></td>
              <td>
                <a href="<?php echo SITE_URL.'/uploads/payments/'.$p['screenshot']; ?>" target="_blank" class="btn btn-sm btn-glass"><i class="bi bi-image"></i></a>
                <?php if ($p['status']==='pending'): ?>
                <button class="btn btn-sm btn-success-grad" onclick="approvePayment(<?php echo $p['id']; ?>,<?php echo $p['user_id']; ?>)"><i class="bi bi-check"></i></button>
                <button class="btn btn-sm btn-danger-grad" onclick="rejectPayment(<?php echo $p['id']; ?>)"><i class="bi bi-x"></i></button>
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
function approvePayment(id,uid){showConfirm('পেমেন্ট অনুমোদন','এই পেমেন্টটি অনুমোদন করবেন?',function(){showLoading();$.post(siteUrl+'/api/admin/manage-payment.php',{id:id,user_id:uid,action:'approve',csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});});}
function rejectPayment(id){Swal.fire({title:'বাতিলের কারণ',input:'textarea',inputPlaceholder:'কারণ লিখুন...',background:'#1e293b',color:'#e2e8f0',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonText:'বাতিল',confirmButtonText:'বাতিল করুন',preConfirm:function(v){if(!v)Swal.showValidationMessage('কারণ লিখুন');return v;}}).then(function(r){if(r.isConfirmed){showLoading();$.post(siteUrl+'/api/admin/manage-payment.php',{id:id,action:'reject',reason:r.value,csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});}});}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
