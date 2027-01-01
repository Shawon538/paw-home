<?php
$pageTitle = 'Blog Posts - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');
if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->query("DELETE FROM blog_posts WHERE id=".(int)$_GET['delete']);
    $_SESSION['success']='Post deleted.'; redirect(SITE_URL.'/admin/blog.php');
}
if(isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $conn->query("UPDATE blog_posts SET is_published = NOT is_published WHERE id=".(int)$_GET['toggle']);
    redirect(SITE_URL.'/admin/blog.php');
}
if($_SERVER['REQUEST_METHOD']==='POST') {
    $title = sanitize($_POST['title']??'');
    $content = $conn->real_escape_string($_POST['content']??'');
    $category = sanitize($_POST['category']??'');
    $slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $title)).'-'.time();
    $uid = $_SESSION['user_id'];
    if(isset($_POST['post_id']) && $_POST['post_id']) {
        $pid = (int)$_POST['post_id'];
        $conn->query("UPDATE blog_posts SET title='$title',content='$content',category='$category' WHERE id=$pid");
        $_SESSION['success']='Post updated!';
    } else {
        $conn->query("INSERT INTO blog_posts (title,slug,content,category,author_id) VALUES ('$title','$slug','$content','$category',$uid)");
        $_SESSION['success']='Post published!';
    }
    redirect(SITE_URL.'/admin/blog.php');
}
$edit = null;
if(isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit = $conn->query("SELECT * FROM blog_posts WHERE id=".(int)$_GET['edit'])->fetch_assoc();
}
$posts = $conn->query("SELECT bp.*, u.name as author FROM blog_posts bp LEFT JOIN users u ON bp.author_id=u.id ORDER BY bp.created_at DESC");
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar"><h1 class="admin-title">📰 Blog Posts</h1></div>
  <div style="display:grid;grid-template-columns:1fr 380px;gap:25px;align-items:start;">
    <div class="admin-card">
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Views</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php while($p = $posts->fetch_assoc()): ?>
          <tr>
            <td style="font-weight:600;max-width:200px"><?= htmlspecialchars(substr($p['title'],0,50)) ?></td>
            <td><span style="background:rgba(255,107,107,.1);color:var(--primary);padding:2px 8px;border-radius:8px;font-size:.75rem"><?= htmlspecialchars($p['category']) ?></span></td>
            <td style="font-size:.82rem"><?= htmlspecialchars($p['author']??'Admin') ?></td>
            <td><?= $p['views'] ?></td>
            <td><span class="status-badge status-<?= $p['is_published']?'approved':'rejected' ?>"><?= $p['is_published']?'Published':'Draft' ?></span></td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="?edit=<?= $p['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                <a href="?toggle=<?= $p['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye<?= $p['is_published']?'-slash':'' ?>"></i></a>
                <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="admin-card" style="padding:22px;">
      <h3 style="font-family:'Baloo 2',cursive;margin-bottom:18px"><?= $edit ? '✏️ Edit Post' : '✍️ New Post' ?></h3>
      <form method="POST">
        <?php if($edit): ?><input type="hidden" name="post_id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit['title']??'') ?>" required></div>
        <div class="form-group"><label>Category</label>
          <select name="category" class="form-control">
            <?php foreach(['Pet Care','Adoption Guide','Health & Wellness','Training','General'] as $c): ?>
            <option value="<?= $c ?>" <?= ($edit['category']??'')==$c?'selected':'' ?>><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Content</label><textarea name="content" class="form-control" rows="8"><?= htmlspecialchars($edit['content']??'') ?></textarea></div>
        <button type="submit" class="btn btn-primary"><?= $edit ? '<i class="fas fa-save"></i> Update' : '<i class="fas fa-paper-plane"></i> Publish' ?></button>
        <?php if($edit): ?><a href="blog.php" class="btn btn-outline" style="margin-left:8px">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
