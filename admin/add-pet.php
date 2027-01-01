<?php
$pageTitle = 'Add Pet - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');

$errors = [];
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

    if(!$name) $errors[]='Name required';
    if(!$species) $errors[]='Species required';
    if(!$gender) $errors[]='Gender required';

    if(empty($errors)) {
        $conn->query("INSERT INTO pets (name,species,breed,age_years,age_months,gender,size,color,description,location,vaccinated,neutered,featured) VALUES ('$name','$species','$breed',$age_y,$age_m,'$gender','$size','$color','$desc','$location',$vaccinated,$neutered,$featured)");
        $petId = $conn->insert_id;

        // Handle multiple image uploads
        if(!empty($_FILES['images']['name'][0])) {
            $isPrimary = 1;
            foreach($_FILES['images']['tmp_name'] as $i => $tmp) {
                if($_FILES['images']['error'][$i] === 0) {
                    $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                    $fname = 'pet_'.$petId.'_'.time().'_'.$i.'.'.$ext;
                    if(move_uploaded_file($tmp, UPLOAD_PATH.'pets/'.$fname)) {
                        $conn->query("INSERT INTO pet_images (pet_id, image_path, is_primary) VALUES ($petId, '$fname', $isPrimary)");
                        $isPrimary = 0;
                    }
                }
            }
        }
        logActivity($_SESSION['user_id'], 'Add Pet', "Added pet: $name (ID $petId)");
        $_SESSION['success'] = "Pet '$name' added successfully!";
        redirect(SITE_URL.'/admin/pets.php');
    }
}
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar">
    <h1 class="admin-title">➕ Add New Pet</h1>
    <a href="pets.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
  <div class="admin-card" style="padding:30px;max-width:900px;">
    <?php if(!empty($errors)): ?><div class="flash flash-error"><i class="fas fa-times-circle"></i> <div><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px;">
        <div class="form-group">
          <label>Pet Name *</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Species *</label>
          <select name="species" class="form-control" required>
            <option value="">Select...</option>
            <option value="dog">🐕 Dog</option>
            <option value="cat">🐈 Cat</option>
            <option value="bird">🐦 Bird</option>
            <option value="rabbit">🐇 Rabbit</option>
            <option value="other">🐾 Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>Breed</label>
          <input type="text" name="breed" class="form-control" placeholder="e.g. Golden Retriever">
        </div>
        <div class="form-group">
          <label>Age (Years)</label>
          <input type="number" name="age_years" class="form-control" min="0" max="30" value="0">
        </div>
        <div class="form-group">
          <label>Age (Months)</label>
          <input type="number" name="age_months" class="form-control" min="0" max="11" value="0">
        </div>
        <div class="form-group">
          <label>Gender *</label>
          <select name="gender" class="form-control" required>
            <option value="">Select...</option>
            <option value="male">♂ Male</option>
            <option value="female">♀ Female</option>
          </select>
        </div>
        <div class="form-group">
          <label>Size</label>
          <select name="size" class="form-control">
            <option value="small">Small</option>
            <option value="medium" selected>Medium</option>
            <option value="large">Large</option>
          </select>
        </div>
        <div class="form-group">
          <label>Color</label>
          <input type="text" name="color" class="form-control" placeholder="e.g. Golden Brown">
        </div>
        <div class="form-group">
          <label>Location</label>
          <input type="text" name="location" class="form-control" placeholder="e.g. Dhaka">
        </div>
        <div class="form-group" style="grid-column:span 3">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="4" placeholder="Describe the pet's personality, habits, etc."></textarea>
        </div>
        <div class="form-group" style="grid-column:span 3">
          <label>Pet Photos (up to 5)</label>
          <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
          <small style="color:var(--text-muted)">First image will be the primary photo. JPG/PNG/WebP, max 3MB each.</small>
        </div>
      </div>
      <div style="display:flex;gap:20px;flex-wrap:wrap;margin-top:5px;">
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;font-size:.9rem">
          <input type="checkbox" name="vaccinated" value="1" style="accent-color:var(--green);width:16px;height:16px"> ✅ Vaccinated
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;font-size:.9rem">
          <input type="checkbox" name="neutered" value="1" style="accent-color:var(--purple);width:16px;height:16px"> ✂️ Neutered/Spayed
        </label>
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;font-size:.9rem">
          <input type="checkbox" name="featured" value="1" style="accent-color:var(--orange);width:16px;height:16px"> ⭐ Featured
        </label>
      </div>
      <div style="margin-top:22px;padding-top:20px;border-top:1px solid var(--border);display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;"><i class="fas fa-save"></i> Save Pet</button>
        <a href="pets.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
