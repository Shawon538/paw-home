<?php
$pageTitle = 'Pet Details - PawHome';
require_once 'includes/config.php';

$id = (int)($_GET['id'] ?? 0);
if(!$id) { redirect(SITE_URL.'/pets.php'); }

$pet = $conn->query("SELECT * FROM pets WHERE id=$id")->fetch_assoc();
if(!$pet) { $_SESSION['error'] = 'Pet not found.'; redirect(SITE_URL.'/pets.php'); }

// Update view count
$conn->query("UPDATE pets SET views=views+1 WHERE id=$id");

// Get all images
$images = $conn->query("SELECT * FROM pet_images WHERE pet_id=$id ORDER BY is_primary DESC");
$imgList = [];
while($img = $images->fetch_assoc()) {
    $p = UPLOAD_PATH.'pets/'.$img['image_path'];
    $imgList[] = file_exists($p) ? UPLOAD_URL.'pets/'.$img['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
}
if(empty($imgList)) $imgList[] = SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];

// Check if user already requested
$existingReq = null;
$isFav = false;
if(isLoggedIn()) {
    $r = $conn->query("SELECT * FROM adoption_requests WHERE user_id=".$_SESSION['user_id']." AND pet_id=$id LIMIT 1");
    if($r->num_rows > 0) $existingReq = $r->fetch_assoc();
    $f = $conn->query("SELECT id FROM favorites WHERE user_id=".$_SESSION['user_id']." AND pet_id=$id");
    $isFav = $f->num_rows > 0;
}

// Handle adoption request
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'adopt') {
    if(!isLoggedIn()) { $_SESSION['error'] = 'Please login to submit adoption request.'; redirect(SITE_URL.'/login.php'); }
    if($existingReq) { $_SESSION['error'] = 'You already submitted an adoption request for this pet.'; }
    else {
        $reason = $conn->real_escape_string($_POST['reason'] ?? '');
        $living = sanitize($_POST['living_situation'] ?? '');
        $otherPets = (int)($_POST['has_other_pets'] ?? 0);
        $children = (int)($_POST['has_children'] ?? 0);
        $uid = $_SESSION['user_id'];
        $conn->query("INSERT INTO adoption_requests (user_id, pet_id, reason, living_situation, has_other_pets, has_children) VALUES ($uid, $id, '$reason', '$living', $otherPets, $children)");
        // Admin notification
        $__uname = $conn->real_escape_string($_SESSION['name'] ?? 'Someone');
        $__pname = $conn->real_escape_string($pet['name'] ?? 'a pet');
        $__admins = $conn->query("SELECT id FROM users WHERE role='admin'");
        while($__a = $__admins->fetch_assoc()) {
            $__t = $conn->real_escape_string("New Adoption Request 🐾");
            $__m = $conn->real_escape_string("$__uname has submitted an adoption request for $__pname.");
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ({$__a['id']}, '$__t', '$__m', 'adoption')");
        }
        $conn->query("UPDATE pets SET status='pending' WHERE id=$id");
        // Notify user
        $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ($uid, 'Adoption Request Submitted! 🐾', 'Your adoption request for {$pet['name']} has been submitted. We will review it soon!', 'adoption')");
        logActivity($uid, 'Adoption Request', "Requested adoption of pet ID $id ({$pet['name']})");
        $_SESSION['success'] = 'Adoption request submitted! We\'ll review it shortly. 🎉';
        redirect(SITE_URL.'/pet-detail.php?id='.$id);
    }
}

// Similar pets (same species)
$similar = $conn->query("SELECT p.*, pi.image_path FROM pets p LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE p.species='{$pet['species']}' AND p.id != $id AND p.status='available' LIMIT 4");

$age = '';
if($pet['age_years'] > 0) $age .= $pet['age_years'].' year' . ($pet['age_years']>1?'s':'') . ' ';
if($pet['age_months'] > 0) $age .= $pet['age_months'].' month' . ($pet['age_months']>1?'s':'');
if(!$age) $age = 'Less than 1 month';

$pageTitle = htmlspecialchars($pet['name']) . ' - PawHome';
require_once 'includes/header.php';
?>

<section style="padding:40px 0 60px;">
  <div class="container">
    <!-- Breadcrumb -->
    <div style="margin-bottom:25px;color:var(--text-muted);font-size:.9rem;">
      <a href="<?= SITE_URL ?>" style="color:var(--primary)">Home</a> &rsaquo;
      <a href="pets.php" style="color:var(--primary)">Pets</a> &rsaquo;
      <span><?= htmlspecialchars($pet['name']) ?></span>
    </div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-bottom:50px;">
      <!-- IMAGE GALLERY -->
      <div>
        <div style="border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);margin-bottom:12px;position:relative;">
          <img id="mainImg" src="<?= $imgList[0] ?>" style="width:100%;height:400px;object-fit:cover;transition:opacity .3s" alt="<?= htmlspecialchars($pet['name']) ?>">
          <?php if($pet['status'] === 'adopted'): ?>
          <div style="position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);display:flex;align-items:center;justify-content:center;">
            <div style="background:var(--green);color:white;padding:15px 30px;border-radius:12px;font-family:'Baloo 2',cursive;font-size:1.5rem;font-weight:800">🏠 Already Adopted!</div>
          </div>
          <?php endif; ?>
        </div>
        <?php if(count($imgList) > 1): ?>
        <div style="display:flex;gap:8px;overflow-x:auto;padding:4px 0">
          <?php foreach($imgList as $i => $img): ?>
          <img src="<?= $img ?>" onclick="document.getElementById('mainImg').src='<?= $img ?>'" style="width:75px;height:65px;object-fit:cover;border-radius:8px;cursor:pointer;border:2px solid <?= $i===0?'var(--primary)':'var(--border)' ?>;transition:all .2s;flex-shrink:0" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      
      <!-- PET INFO -->
      <div>
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;">
          <div>
            <h1 style="font-family:'Baloo 2',cursive;font-size:2.3rem;font-weight:800;margin-bottom:5px"><?= htmlspecialchars($pet['name']) ?></h1>
            <p style="color:var(--text-muted);font-size:1rem"><?= htmlspecialchars($pet['breed'] ?: ucfirst($pet['species'])) ?></p>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <button onclick="toggleFavorite(<?= $pet['id'] ?>, this)" class="btn <?= $isFav?'btn-primary':'btn-outline' ?>" style="padding:10px 14px;">
              <i class="<?= $isFav?'fas':'far' ?> fa-heart"></i>
            </button>
          </div>
        </div>
        
        <!-- Badges -->
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px;">
          <span class="badge badge-<?= $pet['vaccinated']?'vaccinated':'not-vaccinated' ?>" style="font-size:.85rem;padding:5px 14px"><?= $pet['vaccinated']?'💉 Vaccinated':'❌ Not Vaccinated' ?></span>
          <?php if($pet['neutered']): ?><span class="badge" style="background:rgba(99,102,241,.15);color:#6366F1;font-size:.85rem;padding:5px 14px">✂️ Neutered</span><?php endif; ?>
          <span class="badge badge-<?= $pet['status'] ?>" style="font-size:.85rem;padding:5px 14px"><?= ucfirst($pet['status']) ?></span>
        </div>
        
        <!-- Details Grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
          <?php
          $details = [
            ['fas fa-dna','#A855F7','Species',ucfirst($pet['species'])],
            ['fas fa-birthday-cake','#FF8C42','Age',$age],
            ['fas fa-'.($pet['gender']=='male'?'mars':'venus'),$pet['gender']=='male'?'#3B82F6':'#EC4899','Gender',ucfirst($pet['gender'])],
            ['fas fa-expand-arrows-alt','#10B981','Size',ucfirst($pet['size'])],
            ['fas fa-map-marker-alt','#FF6B6B','Location',$pet['location']],
            ['fas fa-palette','#F59E0B','Color',$pet['color'] ?: 'Mixed'],
            ['fas fa-eye','#6366F1','Views',$pet['views'].' views'],
            ['fas fa-clock','#94A3B8','Added','<span class="live-time" data-time="'.htmlspecialchars($pet['created_at']).'">' . timeAgo($pet['created_at']) . '</span>'],
          ];
          foreach($details as $d):
          ?>
          <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:var(--bg);border-radius:10px;">
            <i class="<?= $d[0] ?>" style="color:<?= $d[1] ?>;width:16px;font-size:1rem"></i>
            <div>
              <div style="font-size:.73rem;color:var(--text-muted);font-weight:700;letter-spacing:.5px"><?= $d[2] ?></div>
              <div style="font-weight:700;font-size:.9rem"><?= $d[3] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        
        <!-- About -->
        <div style="margin-bottom:25px;">
          <h3 style="font-family:'Baloo 2',cursive;font-size:1.2rem;margin-bottom:8px">📝 About <?= htmlspecialchars($pet['name']) ?></h3>
          <p style="color:var(--text-muted);line-height:1.8;font-size:.95rem"><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
        </div>
        
        <!-- Adoption Button -->
        <?php if($pet['status'] === 'available'): ?>
          <?php if(!isLoggedIn()): ?>
            <a href="login.php" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;"><i class="fas fa-paw"></i> Login to Adopt <?= htmlspecialchars($pet['name']) ?></a>
          <?php elseif($existingReq): ?>
            <div style="padding:15px;background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.3);border-radius:12px;text-align:center;">
              <div style="color:#D97706;font-weight:700"><i class="fas fa-clock"></i> Request <?= ucfirst($existingReq['status']) ?></div>
              <div style="font-size:.85rem;color:var(--text-muted);margin-top:4px">You submitted an adoption request on <?= date('M j, Y', strtotime($existingReq['created_at'])) ?></div>
              <?php if($existingReq['status'] === 'approved'): ?>
              <div style="margin-top:8px;color:var(--green);font-weight:700">🎉 Congratulations! Your adoption is approved!</div>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <button onclick="document.getElementById('adoptModal').style.display='flex'" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
              <i class="fas fa-paw"></i> Adopt <?= htmlspecialchars($pet['name']) ?>! 🏠
            </button>
          <?php endif; ?>
        <?php elseif($pet['status'] === 'adopted'): ?>
          <div style="padding:15px;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:12px;text-align:center;">
            <div style="color:var(--green);font-weight:700;font-size:1.1rem">🏠 <?= htmlspecialchars($pet['name']) ?> has found a forever home!</div>
          </div>
        <?php else: ?>
          <div style="padding:15px;background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.3);border-radius:12px;text-align:center;">
            <div style="color:#D97706;font-weight:700">⏳ Adoption Pending Review</div>
          </div>
        <?php endif; ?>
        
        <!-- Contact Admin -->
        <?php if(isLoggedIn()): ?>
        <a href="messages.php?to=1" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:12px;"><i class="fas fa-envelope"></i> Contact Us About <?= htmlspecialchars($pet['name']) ?></a>
        <?php endif; ?>
      </div>
    </div>
    
    <!-- SIMILAR PETS -->
    <?php if($similar->num_rows > 0): ?>
    <div style="margin-bottom:40px;">
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.8rem;margin-bottom:20px">🐾 Similar Pets You May Like</h2>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;">
        <?php while($sp = $similar->fetch_assoc()): 
          $spImg = $sp['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$sp['image_path']) ? UPLOAD_URL.'pets/'.$sp['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$sp['species'];
        ?>
        <a href="pet-detail.php?id=<?= $sp['id'] ?>" class="card pet-card" style="text-decoration:none;">
          <div class="pet-card-img" style="height:160px;">
            <img src="<?= $spImg ?>" alt="<?= htmlspecialchars($sp['name']) ?>" loading="lazy">
          </div>
          <div class="pet-card-body" style="padding:12px;">
            <div class="pet-card-name" style="font-size:1rem"><?= htmlspecialchars($sp['name']) ?></div>
            <div class="pet-card-info" style="font-size:.78rem"><?= htmlspecialchars($sp['breed'] ?: ucfirst($sp['species'])) ?> · <?= htmlspecialchars($sp['location']) ?></div>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ADOPTION MODAL -->
<div id="adoptModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;padding:20px;">
  <div class="card" style="max-width:540px;width:100%;max-height:90vh;overflow-y:auto;padding:35px;position:relative;">
    <button onclick="document.getElementById('adoptModal').style.display='none'" style="position:absolute;top:15px;right:15px;border:none;background:none;font-size:1.3rem;cursor:pointer;color:var(--text-muted)">✕</button>
    <div style="text-align:center;margin-bottom:25px;">
      <div style="font-size:2.5rem;margin-bottom:8px">🐾</div>
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.6rem">Adopt <?= htmlspecialchars($pet['name']) ?></h2>
      <p style="color:var(--text-muted);font-size:.9rem">Tell us a little about yourself</p>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="adopt">
      <div class="form-group">
        <label>Why do you want to adopt <?= htmlspecialchars($pet['name']) ?>? *</label>
        <textarea name="reason" class="form-control" rows="3" placeholder="Tell us why you'd be a great match..." required></textarea>
      </div>
      <div class="form-group">
        <label>Your Living Situation</label>
        <select name="living_situation" class="form-control">
          <option value="">Select...</option>
          <option value="house_with_yard">🏡 House with yard</option>
          <option value="house_no_yard">🏠 House without yard</option>
          <option value="apartment">🏢 Apartment</option>
          <option value="other">📍 Other</option>
        </select>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:18px;">
        <label style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--bg);border-radius:10px;cursor:pointer;">
          <input type="checkbox" name="has_other_pets" value="1" style="accent-color:var(--primary);width:16px;height:16px;">
          <span>🐾 I have other pets</span>
        </label>
        <label style="display:flex;align-items:center;gap:10px;padding:12px;background:var(--bg);border-radius:10px;cursor:pointer;">
          <input type="checkbox" name="has_children" value="1" style="accent-color:var(--primary);width:16px;height:16px;">
          <span>👶 I have children</span>
        </label>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;justify-content:center;">
        <i class="fas fa-paw"></i> Submit Adoption Request 🏠
      </button>
    </form>
  </div>
</div>

<style>
@media(max-width:768px) {
  section .container > div[style*="grid-template-columns:1fr 1fr;gap:40px"] { grid-template-columns:1fr!important; }
  section .container > div[style*="grid-template-columns:repeat(4,1fr)"] { grid-template-columns:repeat(2,1fr)!important; }
}
</style>
<?php require_once 'includes/footer.php'; ?>