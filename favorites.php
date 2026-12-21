<?php
$pageTitle = 'My Favorites - PawHome';
require_once 'includes/config.php';
if(!isLoggedIn()) { redirect(SITE_URL.'/login.php'); }
$userId = $_SESSION['user_id'];
$favs = $conn->query("SELECT p.*, pi.image_path FROM favorites f JOIN pets p ON f.pet_id=p.id LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE f.user_id=$userId ORDER BY f.created_at DESC");
require_once 'includes/header.php';
?>
<section style="padding:40px 0 60px;">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:15px;">
      <div>
        <h1 style="font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800">❤️ My Favorites</h1>
        <p style="color:var(--text-muted)">Pets you've saved for later</p>
      </div>
      <a href="pets.php" class="btn btn-primary"><i class="fas fa-search"></i> Browse More Pets</a>
    </div>
    <?php if($favs->num_rows === 0): ?>
    <div style="text-align:center;padding:80px 20px;">
      <div style="font-size:5rem;margin-bottom:20px">💔</div>
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.8rem;margin-bottom:10px">No Favorites Yet</h2>
      <p style="color:var(--text-muted);margin-bottom:25px">Click the ❤️ button on any pet to save them here.</p>
      <a href="pets.php" class="btn btn-primary"><i class="fas fa-paw"></i> Explore Pets</a>
    </div>
    <?php else: ?>
    <div class="pets-grid">
      <?php while($pet = $favs->fetch_assoc()):
        $imgSrc = $pet['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$pet['image_path']) ? UPLOAD_URL.'pets/'.$pet['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
        $age = '';
        if($pet['age_years'] > 0) $age .= $pet['age_years'].'y ';
        if($pet['age_months'] > 0) $age .= $pet['age_months'].'m';
        if(!$age) $age = 'Young';
      ?>
      <div class="card pet-card">
        <div class="pet-card-img">
          <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
          <div class="pet-card-badges">
            <span class="badge badge-<?= $pet['vaccinated']?'vaccinated':'not-vaccinated' ?>"><?= $pet['vaccinated']?'💉 Vaccinated':'❌ No Vaccine' ?></span>
          </div>
          <button class="heart-btn favorited" onclick="toggleFavorite(<?= $pet['id'] ?>, this)"><i class="fas fa-heart"></i></button>
        </div>
        <div class="pet-card-body">
          <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
          <div class="pet-card-info">
            <span><i class="fas fa-dna" style="color:var(--purple)"></i> <?= htmlspecialchars($pet['breed'] ?: ucfirst($pet['species'])) ?></span>
            <span><i class="fas fa-birthday-cake" style="color:var(--orange)"></i> <?= trim($age) ?></span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($pet['location']) ?></span>
          </div>
          <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fas fa-paw"></i> View & Adopt</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
