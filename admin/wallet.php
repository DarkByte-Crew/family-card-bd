<?php
$pageTitle = 'ওয়ালেট ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$wallets = $pdo->query("SELECT w.*,u.full_name,u.email FROM wallets w JOIN users u ON w.user_id=u.id JOIN applications a ON a.user_id=u.id WHERE a.status='approved' ORDER BY w.balance DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">ওয়ালেট ব্যবস্থাপনা</h5>
      <button class="btn-gradient btn btn-sm" onclick="addBulkBalance()">📤 সবাইকে টাকা দিন</button>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-end mb-3">
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>ইউজার</th><th>ব্যালেন্স</th><th>মোট প্রাপ্ত</th><th>মোট উইথড্র</th><th>অ্যাকশন</th></tr></thead>
          <tbody>
            <?php foreach ($wallets as $i => $w): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><div style="font-weight:600;"><?php echo htmlspecialchars($w['full_name']); ?></div><div style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($w['email']); ?></div></td>
              <td style="font-weight:700;color:var(--primary);"><?php echo formatTaka($w['balance']); ?></td>
              <td style="color:var(--success);"><?php echo formatTaka($w['total_received']); ?></td>
              <td style="color:var(--warning);"><?php echo formatTaka($w['total_withdrawn']); ?></td>
              <td>
                <button class="btn btn-sm btn-gradient" onclick="addBalance(<?php echo $w['user_id']; ?>,'<?php echo addslashes($w['full_name']); ?>')">
                  <i class="bi bi-plus-circle"></i> ব্যালেন্স যোগ করুন
                </button>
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
function addBalance(uid, name) {
  Swal.fire({
    title: name+' - ব্যালেন্স যোগ করুন',
    html: '<input type="number" id="balAmt" class="form-control" placeholder="পরিমাণ (টাকা)" min="1" style="background:#1e293b;border-color:rgba(99,102,241,0.3);color:#e2e8f0;border-radius:10px;padding:12px;">'+
          '<textarea id="balDesc" class="form-control mt-2" placeholder="বিবরণ (ঐচ্ছিক)" style="background:#1e293b;border-color:rgba(99,102,241,0.3);color:#e2e8f0;border-radius:10px;padding:12px;"></textarea>',
    background:'#1e293b',color:'#e2e8f0',showCancelButton:true,
    confirmButtonColor:'#6366f1',cancelButtonText:'বাতিল',confirmButtonText:'যোগ করুন',
    preConfirm:function(){var v=document.getElementById('balAmt').value;if(!v||v<1)Swal.showValidationMessage('পরিমাণ দিন');return{amount:v,desc:document.getElementById('balDesc').value};}
  }).then(function(r){if(r.isConfirmed){showLoading();$.post(siteUrl+'/api/admin/add-balance.php',{user_id:uid,amount:r.value.amount,description:r.value.desc,csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});}});
}
function addBulkBalance() {
  Swal.fire({
    title: 'সকল অনুমোদিত সদস্যকে টাকা দিন',
    html: '<input type="number" id="bulkAmt" class="form-control" placeholder="প্রতিজনের পরিমাণ (টাকা)" min="1" style="background:#1e293b;border-color:rgba(99,102,241,0.3);color:#e2e8f0;border-radius:10px;padding:12px;">'+
          '<textarea id="bulkDesc" class="form-control mt-2" placeholder="বিবরণ" style="background:#1e293b;border-color:rgba(99,102,241,0.3);color:#e2e8f0;border-radius:10px;padding:12px;"></textarea>',
    background:'#1e293b',color:'#e2e8f0',showCancelButton:true,
    confirmButtonColor:'#6366f1',cancelButtonText:'বাতিল',confirmButtonText:'সবাইকে দিন',
    preConfirm:function(){var v=document.getElementById('bulkAmt').value;if(!v||v<1)Swal.showValidationMessage('পরিমাণ দিন');return{amount:v,desc:document.getElementById('bulkDesc').value};}
  }).then(function(r){if(r.isConfirmed){showLoading();$.post(siteUrl+'/api/admin/bulk-balance.php',{amount:r.value.amount,description:r.value.desc,csrf_token:csrf},function(res){Swal.close();var d=typeof res==='string'?JSON.parse(res):res;if(d.success)showSuccess(d.message,function(){location.reload();});else showError(d.message);});}});
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
