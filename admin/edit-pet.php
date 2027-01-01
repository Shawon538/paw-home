<?php
$pageTitle = 'Edit Pet - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');
$id = (int)($_GET['id'] ?? 0);
if(!$id) redirect(SITE_URL.'/admin/pets.php');
$pet = $conn->query("SELECT * FROM pets WHERE id=$id")->fetch_assoc();
if(!$pet) { $_SESSION['error']='Pet not found.'; redirect(SITE_URL.'/admin/pets.php'); }

$existingImages = $conn->query("SELECT * FROM pet_images WHERE pet_id=$id");

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']??'');
    $species = sanitize($_POST['species']??'');
    $breed = sanitize($_POST['breed']??'');
    $age_y = (int)($_POST['age_years']??0);
    $age_m = (int)($_POST['age_months']??0);
    $gender = sanitize($_POST['gender']??'');
    $size = sanitize($_POST['size']??'medium');
    $color = sanitize($_POST['color']??'');
    $location = sanitize($_POST['location']??'');
    $desc = $conn->real_escape_string($_POST['description']??'');
    $vaccinated = (int)($_POST['vaccinated']??0);
    $neutered = (int)($_POST['neutered']??0);
    $featured = (int)($_POST['featured']??0);
    $status = sanitize($_POST['status']??'available');

    $conn->query("UPDATE pets SET name='$name',species='$species',breed='$breed',age_years=$age_y,age_months=$age_m,gender='$gender',size='$size',color='$color',description='$desc',location='$location',vaccinated=$vaccinated,neutered=$neutered,featured=$featured,status='$status' WHERE id=$id");

    // Delete selected images
    if(!empty($_POST['delete_images'])) {
        foreach($_POST['delete_images'] as $imgId) {
            $imgId = (int)$imgId;
            $imgRes = $conn->query("SELECT image_path FROM pet_images WHERE id=$imgId");
            if($r = $imgRes->fetch_assoc()) @unlink(UPLOAD_PATH.'pets/'.$r['image_path']);
            $conn->query("DELETE FROM pet_images WHERE id=$imgId");
        }
    }

    // Upload new images
    if(!empty($_FILES['new_images']['name'][0])) {
        $hasImg = $conn->query("SELECT COUNT(*) as c FROM pet_images WHERE pet_id=$id")->fetch_assoc()['c'];
        foreach($_FILES['new_images']['tmp_name'] as $i => $tmp) {
            if($_FILES['new_images']['error'][$i] === 0) {
                $ext = pathinfo($_FILES['new_images']['name'][$i], PATHINFO_EXTENSION);
                $fname = 'pet_'.$id.'_'.time().'_'.$i.'.'.$ext;
                if(move_uploaded_file($tmp, UPLOAD_PATH.'pets/'.$fname)) {
                    $isPrimary = ($hasImg == 0 && $i == 0) ? 1 : 0;
                    $conn->query("INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES ($id, '$fname', $isPrimary)");
                    $hasImg++;
                }
            }
        }
    }
    $_SESSION['success'] = "Pet updated successfully!";
    redirect(SITE_URL.'/admin/edit-pet.php?id='.$id);
}
$pet = $conn->query("SELECT * FROM pets WHERE id=$id")->fetch_assoc();
$existingImages = $conn->query("SELECT * FROM pet_images WHERE pet_id=$id");
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar">
    <h1 class="admin-title">✏️ Edit: <?= htmlspecialchars($pet['name']) ?></h1>
    <div style="display:flex;gap:8px;">
      <a href="<?= SITE_URL ?>/pet-detail.php?id=<?= $id ?>" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i> View</a>
      <a href="pets.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
  </div>
  <div class="admin-card" style="padding:30px;max-width:900px;">
    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px;">
        <div class="form-group"><label>Name *</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($pet['name']) ?>" required></div>
        <div class="form-group">
          <label>Species *</label>
          <select name="species" class="form-control" required>
            <?php foreach(['dog','cat','bird','rabbit','other'] as $s): ?>
            <option value="<?= $s ?>" <?= $pet['species']==$s?'selected':'' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Breed</label><input type="text" name="breed" class="form-control" value="<?= htmlspecialchars($pet['breed']??'') ?>"></div>
        <div class="form-group"><label>Age (Years)</label><input type="number" name="age_years" class="form-control" min="0" max="30" value="<?= $pet['age_years'] ?>"></div>
        <div class="form-group"><label>Age (Months)</label><input type="number" name="age_months" class="form-control" min="0" max="11" value="<?= $pet['age_months'] ?>"></div>
        <div class="form-group">
          <label>Gender *</label>
          <select name="gender" class="form-control" required>
            <option value="male" <?= $pet['gender']=='male'?'selected':'' ?>>♂ Male</option>
            <option value="female" <?= $pet['gender']=='female'?'selected':'' ?>>♀ Female</option>
          </select>
        </div>
        <div class="form-group">
          <label>Size</label>
          <select name="size" class="form-control">
            <?php foreach(['small','medium','large'] as $sz): ?>
            <option value="<?= $sz ?>" <?= $pet['size']==$sz?'selected':'' ?>><?= ucfirst($sz) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Color</label><input type="text" name="color" class="form-control" value="<?= htmlspecialchars($pet['color']??'') ?>"></div>
        <div class="form-group"><label>Location</label><input type="text" name="location" class="form-control" value="<?= htmlspecialchars($pet['location']) ?>"></div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="available" <?= $pet['status']=='available'?'selected':'' ?>>Available</option>
            <option value="pending" <?= $pet['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="adopted" <?= $pet['status']=='adopted'?'selected':'' ?>>Adopted</option>
          </select>
        </div>
        <div class="form-group" style="grid-column:span 3"><label>Description</label><textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($pet['description']??'') ?></textarea></div>
      </div>

      <!-- Existing Images -->
      <?php $imgs = $conn->query("SELECT * FROM pet_images WHERE pet_id=$id"); if($imgs->num_rows > 0): ?>
      <div style="margin-bottom:18px;">
        <label style="font-weight:700;font-size:.85rem;display:block;margin-bottom:8px">Current Photos (check to delete)</label>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <?php while($img = $imgs->fetch_assoc()):
            $src = file_exists(UPLOAD_PATH.'pets/'.$img['image_path']) ? UPLOAD_URL.'pets/'.$img['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
          ?>
          <label style="position:relative;cursor:pointer;">
            <img src="<?= $src ?>" style="width:80px;height:70px;object-fit:cover;border-radius:8px;border:2px solid var(--border)">
            <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>" style="position:absolute;top:4px;right:4px;accent-color:#EF4444">
            <?php if($img['is_primary']): ?><span style="position:absolute;bottom:2px;left:2px;background:var(--primary);color:white;font-size:.6rem;padding:1px 4px;border-radius:4px">Primary</span><?php endif; ?>
          </label>
          <?php endwhile; ?>
        </div>
        <small style="color:var(--text-muted)">Check box on image to delete it</small>
      </div>
      <?php endif; ?>

      <div class="form-group"><label>Add New Photos</label><input type="file" name="new_images[]" class="form-control" accept="image/*" multiple></div>

      <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:20px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600"><input type="checkbox" name="vaccinated" value="1" <?= $pet['vaccinated']?'checked':'' ?> style="accent-color:var(--green);width:16px;height:16px"> ✅ Vaccinated</label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600"><input type="checkbox" name="neutered" value="1" <?= $pet['neutered']?'checked':'' ?> style="accent-color:var(--purple);width:16px;height:16px"> ✂️ Neutered</label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600"><input type="checkbox" name="featured" value="1" <?= $pet['featured']?'checked':'' ?> style="accent-color:var(--orange);width:16px;height:16px"> ⭐ Featured</label>
      </div>

      <div style="display:flex;gap:10px;padding-top:15px;border-top:1px solid var(--border);">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;"><i class="fas fa-save"></i> Update Pet</button>
        <a href="pets.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
