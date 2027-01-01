<?php
$pageTitle = 'Manage FAQs - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->query("DELETE FROM faqs WHERE id=".(int)$_GET['delete']);
    $_SESSION['success']='FAQ deleted.';
    redirect(SITE_URL.'/admin/faqs.php');
}
if($_SERVER['REQUEST_METHOD']==='POST') {
    $q = sanitize($_POST['question']??'');
    $a = $conn->real_escape_string($_POST['answer']??'');
    $cat = sanitize($_POST['category']??'');
    $sort = (int)($_POST['sort_order']??0);
    if(isset($_POST['faq_id']) && $_POST['faq_id']) {
        $fid = (int)$_POST['faq_id'];
        $conn->query("UPDATE faqs SET question='$q',answer='$a',category='$cat',sort_order=$sort WHERE id=$fid");
        $_SESSION['success']='FAQ updated!';
    } else {
        $conn->query("INSERT INTO faqs (question,answer,category,sort_order) VALUES ('$q','$a','$cat',$sort)");
        $_SESSION['success']='FAQ added!';
    }
    redirect(SITE_URL.'/admin/faqs.php');
}
$edit = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM faqs WHERE id=".(int)$_GET['edit'])->fetch_assoc();
}
$faqs = $conn->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC");
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar"><h1 class="admin-title">❓ Manage FAQs</h1></div>
  <div style="display:grid;grid-template-columns:1fr 380px;gap:25px;align-items:start;">
    <div class="admin-card">
      <div class="admin-card-header"><h3>All FAQs</h3></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>#</th><th>Question</th><th>Category</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while($f = $faqs->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--text-muted)"><?= $f['sort_order'] ?></td>
            <td style="font-size:.87rem"><?= htmlspecialchars(substr($f['question'],0,70)) ?></td>
            <td><span style="background:rgba(168,85,247,.1);color:var(--purple);padding:2px 8px;border-radius:8px;font-size:.75rem"><?= htmlspecialchars($f['category']) ?></span></td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="?edit=<?= $f['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                <a href="?delete=<?= $f['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="admin-card" style="padding:22px;">
      <h3 style="font-family:'Baloo 2',cursive;margin-bottom:18px"><?= $edit ? '✏️ Edit FAQ' : '➕ Add FAQ' ?></h3>
      <form method="POST">
        <?php if($edit): ?><input type="hidden" name="faq_id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <div class="form-group"><label>Question *</label><textarea name="question" class="form-control" rows="2" required><?= htmlspecialchars($edit['question']??'') ?></textarea></div>
        <div class="form-group"><label>Answer *</label><textarea name="answer" class="form-control" rows="4" required><?= htmlspecialchars($edit['answer']??'') ?></textarea></div>
        <div class="form-group"><label>Category</label><input type="text" name="category" class="form-control" value="<?= htmlspecialchars($edit['category']??'') ?>" placeholder="e.g. Adoption Process"></div>
        <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order']??0 ?>"></div>
        <button type="submit" class="btn btn-primary"><?= $edit ? '<i class="fas fa-save"></i> Update' : '<i class="fas fa-plus"></i> Add FAQ' ?></button>
        <?php if($edit): ?><a href="faqs.php" class="btn btn-outline" style="margin-left:8px">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
