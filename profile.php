<?php
$pageTitle = 'My Profile - PawHome';
require_once 'includes/config.php';
if(!isLoggedIn()) { $_SESSION['error'] = 'Please login first.'; redirect(SITE_URL.'/login.php'); }

$userId = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();
$errors = []; $success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $password = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if(empty($name)) $errors[] = 'Name is required';

    // Handle profile image upload
    $imgName = $user['profile_image'];
    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $file = $_FILES['profile_image'];
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        if(!in_array($file['type'], $allowed)) {
            $errors[] = 'Only JPG, PNG, GIF, WebP images allowed.';
        } elseif($file['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Image must be under 3MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $imgName = 'user_' . $userId . '_' . time() . '.' . $ext;
            $dest = UPLOAD_PATH . 'profiles/' . $imgName;
            if(!move_uploaded_file($file['tmp_name'], $dest)) {
                $errors[] = 'Failed to upload image. Check permissions on uploads/profiles/';
                $imgName = $user['profile_image'];
            }
        }
    }

    if(empty($errors)) {
        $update = "UPDATE users SET name='$name', phone='$phone', address='$address', profile_image='$imgName'";
        if(!empty($password)) {
            if(strlen($password) < 6) { $errors[] = 'Password must be 6+ chars'; }
            elseif($password !== $confirm) { $errors[] = 'Passwords do not match'; }
            else { $hash = password_hash($password, PASSWORD_BCRYPT); $update .= ", password='$hash'"; }
        }
        if(empty($errors)) {
            $conn->query("$update WHERE id=$userId");
            $_SESSION['name'] = $name;
            $_SESSION['profile_image'] = $imgName;
            logActivity($userId, 'Profile Updated', '');
            $_SESSION['success'] = 'Profile updated successfully! ✅';
            redirect(SITE_URL.'/profile.php');
        }
    }
    // Refresh user data
    $user = $conn->query("SELECT * FROM users WHERE id=$userId")->fetch_assoc();
}

// Stats
$totalAdoptions = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE user_id=$userId")->fetch_assoc()['c'];
$approved = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE user_id=$userId AND status='approved'")->fetch_assoc()['c'];
$favCount = $conn->query("SELECT COUNT(*) as c FROM favorites WHERE user_id=$userId")->fetch_assoc()['c'];

$profileImg = $user['profile_image'] === 'default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$user['profile_image'];

require_once 'includes/header.php';
?>
<section style="padding:40px 0 60px;">
  <div class="container">
    <div style="display:grid;grid-template-columns:300px 1fr;gap:30px;align-items:start;">
      <!-- Left Sidebar -->
      <div>
        <div class="card" style="padding:30px;text-align:center;margin-bottom:20px;">
          <div style="position:relative;display:inline-block;margin-bottom:15px;">
            <img id="profilePreview" src="<?= $profileImg ?>" style="width:110px;height:110px;border-radius:50%;object-fit:cover;border:4px solid var(--primary);box-shadow:0 4px 15px rgba(255,107,107,.3)">
            <label for="imgInput" style="position:absolute;bottom:0;right:0;width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:white;font-size:.85rem">
              <i class="fas fa-camera"></i>
            </label>
          </div>
          <h2 style="font-family:'Baloo 2',cursive;font-size:1.4rem;font-weight:800"><?= htmlspecialchars($user['name']) ?></h2>
          <p style="color:var(--text-muted);font-size:.85rem"><?= htmlspecialchars($user['email']) ?></p>
          <div style="display:inline-block;margin-top:8px;padding:3px 12px;border-radius:20px;background:<?= $user['role']==='admin'?'rgba(168,85,247,.15)':'rgba(255,107,107,.15)' ?>;color:<?= $user['role']==='admin'?'var(--purple)':'var(--primary)' ?>;font-size:.8rem;font-weight:700">
            <?= ucfirst($user['role']) ?>
          </div>
        </div>
        
        <!-- Stats -->
        <div class="card" style="padding:20px;margin-bottom:20px;">
          <h3 style="font-family:'Baloo 2',cursive;margin-bottom:15px">📊 My Stats</h3>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:var(--bg);border-radius:10px;">
              <span style="font-size:.9rem;color:var(--text-muted)"><i class="fas fa-paw" style="color:var(--primary)"></i> Adoption Requests</span>
              <span style="font-weight:700;color:var(--primary)"><?= $totalAdoptions ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:var(--bg);border-radius:10px;">
              <span style="font-size:.9rem;color:var(--text-muted)"><i class="fas fa-check-circle" style="color:var(--green)"></i> Approved</span>
              <span style="font-weight:700;color:var(--green)"><?= $approved ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:var(--bg);border-radius:10px;">
              <span style="font-size:.9rem;color:var(--text-muted)"><i class="fas fa-heart" style="color:var(--primary)"></i> Favorites</span>
              <span style="font-weight:700;color:var(--primary)"><?= $favCount ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:var(--bg);border-radius:10px;">
              <span style="font-size:.9rem;color:var(--text-muted)"><i class="fas fa-calendar" style="color:var(--purple)"></i> Member Since</span>
              <span style="font-weight:700;color:var(--text);font-size:.85rem"><?= date('M Y', strtotime($user['created_at'])) ?></span>
            </div>
          </div>
        </div>
        
        <!-- Quick Links -->
        <div class="card" style="padding:20px;">
          <h3 style="font-family:'Baloo 2',cursive;margin-bottom:15px">🔗 Quick Links</h3>
          <div style="display:flex;flex-direction:column;gap:8px;">
            <a href="favorites.php" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:10px;color:var(--text);font-weight:600;font-size:.9rem"><i class="fas fa-heart" style="color:var(--primary)"></i> My Favorites</a>
            <a href="my-adoptions.php" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:10px;color:var(--text);font-weight:600;font-size:.9rem"><i class="fas fa-paw" style="color:var(--orange)"></i> My Adoptions</a>
            <a href="messages.php" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:10px;color:var(--text);font-weight:600;font-size:.9rem"><i class="fas fa-envelope" style="color:var(--secondary)"></i> Messages</a>
            <a href="notifications.php" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--bg);border-radius:10px;color:var(--text);font-weight:600;font-size:.9rem"><i class="fas fa-bell" style="color:var(--purple)"></i> Notifications</a>
          </div>
        </div>
      </div>
      
      <!-- Edit Form -->
      <div class="card" style="padding:35px;">
        <h2 style="font-family:'Baloo 2',cursive;font-size:1.5rem;margin-bottom:25px;padding-bottom:15px;border-bottom:1px solid var(--border)">✏️ Edit Profile</h2>
        <?php if(!empty($errors)): ?>
        <div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> <div><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
          <input type="file" id="imgInput" name="profile_image" accept="image/*" style="display:none" onchange="previewImage(this)">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="form-group">
              <label><i class="fas fa-user" style="color:var(--primary)"></i> Full Name *</label>
              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            <div class="form-group">
              <label><i class="fas fa-envelope" style="color:var(--secondary)"></i> Email (read-only)</label>
              <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:.7">
            </div>
            <div class="form-group">
              <label><i class="fas fa-phone" style="color:var(--green)"></i> Phone</label>
              <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div class="form-group" style="grid-column:span 2">
              <label><i class="fas fa-map-marker-alt" style="color:var(--orange)"></i> Address</label>
              <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
            </div>
          </div>
          
          <div style="margin-top:10px;padding:20px;background:var(--bg);border-radius:12px;margin-bottom:20px;">
            <h3 style="font-size:1rem;margin-bottom:15px;color:var(--text-muted)">🔑 Change Password (optional)</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
              <div class="form-group" style="margin-bottom:0">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current">
              </div>
              <div class="form-group" style="margin-bottom:0">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password">
              </div>
            </div>
          </div>
          
          <button type="submit" class="btn btn-primary" style="padding:13px 30px;font-size:1rem;">
            <i class="fas fa-save"></i> Save Changes
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
<script>
function previewImage(input) {
    if(input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('profilePreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php require_once 'includes/footer.php'; ?>
