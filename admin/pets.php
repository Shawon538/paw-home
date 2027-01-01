<?php
$pageTitle = 'Manage Pets - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');

if(isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pid = (int)$_GET['delete'];
    $conn->query("DELETE FROM pets WHERE id=$pid");
    $_SESSION['success'] = 'Pet deleted.';
    redirect(SITE_URL.'/admin/pets.php');
}
if(isset($_GET['toggle_featured']) && is_numeric($_GET['toggle_featured'])) {
    $pid = (int)$_GET['toggle_featured'];
    $conn->query("UPDATE pets SET featured = NOT featured WHERE id=$pid");
    redirect(SITE_URL.'/admin/pets.php');
}

$status = sanitize($_GET['status'] ?? '');
$search = sanitize($_GET['search'] ?? '');
$where = '1=1';
if($status) $where .= " AND p.status='$status'";
if($search) $where .= " AND (p.name LIKE '%$search%' OR p.breed LIKE '%$search%')";
$pets = $conn->query("SELECT p.*, pi.image_path FROM pets p LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE $where ORDER BY p.created_at DESC");
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar">
    <h1 class="admin-title">🐾 Manage Pets</h1>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <form method="GET" style="display:flex;gap:8px;">
        <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="width:180px;">
        <select name="status" class="form-control" style="width:140px;" onchange="this.form.submit()">
          <option value="">All Status</option>
          <option value="available" <?= $status=='available'?'selected':'' ?>>Available</option>
          <option value="pending" <?= $status=='pending'?'selected':'' ?>>Pending</option>
          <option value="adopted" <?= $status=='adopted'?'selected':'' ?>>Adopted</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
      </form>
      <a href="add-pet.php" class="btn btn-success"><i class="fas fa-plus"></i> Add Pet</a>
    </div>
  </div>
  <div class="admin-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead><tr><th>Photo</th><th>Name</th><th>Species/Breed</th><th>Age</th><th>Location</th><th>Vaccinated</th><th>Featured</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while($pet = $pets->fetch_assoc()):
          $imgSrc = $pet['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$pet['image_path']) ? UPLOAD_URL.'pets/'.$pet['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
          $age = ($pet['age_years']>0 ? $pet['age_years'].'y ' : '').($pet['age_months']>0 ? $pet['age_months'].'m' : '');
          if(!$age) $age = 'Young';
        ?>
        <tr>
          <td><img src="<?= $imgSrc ?>" style="width:48px;height:44px;object-fit:cover;border-radius:8px"></td>
          <td style="font-weight:700"><?= htmlspecialchars($pet['name']) ?></td>
          <td><?= ucfirst($pet['species']) ?> / <?= htmlspecialchars($pet['breed'] ?: '-') ?></td>
          <td><?= trim($age) ?></td>
          <td><?= htmlspecialchars($pet['location']) ?></td>
          <td><?= $pet['vaccinated'] ? '<span style="color:var(--green)">✅</span>' : '<span style="color:#EF4444">❌</span>' ?></td>
          <td><a href="?toggle_featured=<?= $pet['id'] ?>" style="font-size:1.1rem" title="Toggle featured"><?= $pet['featured'] ? '⭐' : '☆' ?></a></td>
          <td><span class="status-badge status-<?= $pet['status'] ?>"><?= ucfirst($pet['status']) ?></span></td>
          <td>
            <div style="display:flex;gap:5px;">
              <a href="edit-pet.php?id=<?= $pet['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
              <a href="<?= SITE_URL ?>/pet-detail.php?id=<?= $pet['id'] ?>" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
              <a href="?delete=<?= $pet['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this pet?')"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
