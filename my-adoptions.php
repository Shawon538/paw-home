<?php
$pageTitle = 'My Adoptions - PawHome';
require_once 'includes/config.php';
if(!isLoggedIn()) { redirect(SITE_URL.'/login.php'); }
$userId = $_SESSION['user_id'];
$requests = $conn->query("SELECT ar.*, p.name as pet_name, p.species, p.breed, p.location, pi.image_path FROM adoption_requests ar JOIN pets p ON ar.pet_id=p.id LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE ar.user_id=$userId ORDER BY ar.created_at DESC");
require_once 'includes/header.php';
?>
<section style="padding:40px 0 60px;">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:15px;">
      <div>
        <h1 style="font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800">🐾 My Adoption Requests</h1>
        <p style="color:var(--text-muted)">Track the status of your adoption applications</p>
      </div>
      <a href="pets.php" class="btn btn-primary"><i class="fas fa-search"></i> Browse More Pets</a>
    </div>
    
    <?php if($requests->num_rows === 0): ?>
    <div style="text-align:center;padding:80px 20px;">
      <div style="font-size:5rem;margin-bottom:20px">📋</div>
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.8rem;margin-bottom:10px">No Requests Yet</h2>
      <p style="color:var(--text-muted);margin-bottom:25px">You haven't submitted any adoption requests yet.</p>
      <a href="pets.php" class="btn btn-primary"><i class="fas fa-paw"></i> Find a Pet to Adopt</a>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:20px;">
      <?php while($req = $requests->fetch_assoc()):
        $imgSrc = $req['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$req['image_path']) ? UPLOAD_URL.'pets/'.$req['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$req['species'];
        $statusColors = ['pending'=>['#F59E0B','rgba(245,158,11,.1)','⏳'], 'approved'=>['#10B981','rgba(16,185,129,.1)','✅'], 'rejected'=>['#EF4444','rgba(239,68,68,.1)','❌']];
        $sc = $statusColors[$req['status']] ?? $statusColors['pending'];
      ?>
      <div class="card" style="padding:20px;display:flex;gap:20px;align-items:start;flex-wrap:wrap;">
        <a href="pet-detail.php?id=<?= $req['pet_id'] ?>">
          <img src="<?= $imgSrc ?>" style="width:100px;height:90px;border-radius:12px;object-fit:cover;flex-shrink:0" alt="<?= htmlspecialchars($req['pet_name']) ?>">
        </a>
        <div style="flex:1;min-width:200px;">
          <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:10px;">
            <div>
              <h3 style="font-family:'Baloo 2',cursive;font-size:1.3rem;margin-bottom:4px"><a href="pet-detail.php?id=<?= $req['pet_id'] ?>" style="color:var(--text)"><?= htmlspecialchars($req['pet_name']) ?></a></h3>
              <p style="color:var(--text-muted);font-size:.85rem"><?= htmlspecialchars($req['breed'] ?: ucfirst($req['species'])) ?> · <?= htmlspecialchars($req['location']) ?></p>
            </div>
            <div style="padding:6px 16px;border-radius:20px;background:<?= $sc[1] ?>;color:<?= $sc[0] ?>;font-weight:700;font-size:.85rem">
              <?= $sc[2] ?> <?= ucfirst($req['status']) ?>
            </div>
          </div>
          <p style="color:var(--text-muted);font-size:.88rem;margin-top:10px;line-height:1.6"><?= htmlspecialchars(substr($req['reason'], 0, 150)) ?><?= strlen($req['reason'])>150?'...':'' ?></p>
          <?php if($req['admin_note']): ?>
          <div style="margin-top:10px;padding:10px 14px;background:var(--bg);border-radius:8px;border-left:3px solid <?= $sc[0] ?>;">
            <div style="font-size:.8rem;font-weight:700;color:<?= $sc[0] ?>;margin-bottom:3px">Admin Note:</div>
            <div style="font-size:.88rem;color:var(--text-muted)"><?= htmlspecialchars($req['admin_note']) ?></div>
          </div>
          <?php endif; ?>
          <div style="margin-top:10px;font-size:.8rem;color:var(--text-muted)">
            <i class="fas fa-clock"></i> Submitted <span class="live-time" data-time="<?= $req['created_at'] ?>"><?= timeAgo($req['created_at']) ?></span>
            <?php if($req['updated_at'] !== $req['created_at']): ?> · Updated <span class="live-time" data-time="<?= $req['updated_at'] ?>"><?= timeAgo($req['updated_at']) ?></span><?php endif; ?>
          </div>
          <?php if($req['status'] === 'approved'): ?>
          <div style="margin-top:12px;">
            <a href="<?= SITE_URL ?>/ajax/get_certificate.php?req_id=<?= $req['id'] ?>" target="_blank"
               style="display:inline-flex;align-items:center;gap:8px;padding:8px 18px;background:linear-gradient(135deg,#7c3aed,#a855f7);color:#fff;border-radius:8px;font-size:.85rem;font-weight:600;text-decoration:none;">
              🐾 Download Adoption Agreement
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
