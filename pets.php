<?php
$pageTitle = 'Browse Pets - PawHome';
require_once 'includes/header.php';

// Filters
$species = sanitize($_GET['species'] ?? '');
$breed = sanitize($_GET['breed'] ?? '');
$age = sanitize($_GET['age'] ?? '');
$location = sanitize($_GET['location'] ?? '');
$vaccinated = isset($_GET['vaccinated']) && $_GET['vaccinated'] !== '' ? (int)$_GET['vaccinated'] : -1;
$gender = sanitize($_GET['gender'] ?? '');
$size = sanitize($_GET['size'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$search = sanitize($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = ["p.status='available'"];
if($species) $where[] = "p.species='$species'";
if($breed) $where[] = "p.breed LIKE '%$breed%'";
if($gender) $where[] = "p.gender='$gender'";
if($size) $where[] = "p.size='$size'";
if($location) $where[] = "p.location LIKE '%$location%'";
if($vaccinated >= 0) $where[] = "p.vaccinated=$vaccinated";
if($search) $where[] = "(p.name LIKE '%$search%' OR p.breed LIKE '%$search%' OR p.description LIKE '%$search%')";
if($age) {
    if($age === 'baby') $where[] = "(p.age_years = 0 OR (p.age_years = 1 AND p.age_months = 0))";
    elseif($age === 'young') $where[] = "(p.age_years BETWEEN 1 AND 3)";
    elseif($age === 'adult') $where[] = "(p.age_years BETWEEN 3 AND 7)";
    elseif($age === 'senior') $where[] = "(p.age_years > 7)";
}

$whereStr = 'WHERE ' . implode(' AND ', $where);
$orderBy = match($sort) {
    'oldest' => 'p.created_at ASC',
    'name_asc' => 'p.name ASC',
    'name_desc' => 'p.name DESC',
    'youngest' => 'p.age_years ASC, p.age_months ASC',
    default => 'p.created_at DESC'
};

$total = $conn->query("SELECT COUNT(*) as c FROM pets p $whereStr")->fetch_assoc()['c'];
$totalPages = ceil($total / $perPage);
$pets = $conn->query("SELECT p.*, pi.image_path FROM pets p LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 $whereStr ORDER BY $orderBy LIMIT $perPage OFFSET $offset");

$userFavs = [];
if(isLoggedIn()) {
    $res = $conn->query("SELECT pet_id FROM favorites WHERE user_id=".$_SESSION['user_id']);
    while($r = $res->fetch_assoc()) $userFavs[] = $r['pet_id'];
}

// All breeds for filter
$breeds = $conn->query("SELECT DISTINCT breed FROM pets WHERE breed IS NOT NULL AND breed != '' ORDER BY breed");
$locations = $conn->query("SELECT DISTINCT location FROM pets ORDER BY location");
?>

<section style="padding:40px 0 20px;background:linear-gradient(135deg,rgba(255,107,107,.06),rgba(168,85,247,.06))">
  <div class="container">
    <div style="text-align:center;margin-bottom:25px;">
      <h1 style="font-family:'Baloo 2',cursive;font-size:2.5rem;font-weight:800;background:linear-gradient(135deg,var(--primary),var(--purple));-webkit-background-clip:text;-webkit-text-fill-color:transparent">🐾 Browse All Pets</h1>
      <p style="color:var(--text-muted)">Find your perfect companion from <?= $total ?> available pets</p>
    </div>
    
    <!-- FILTER BAR -->
    <div class="card" style="padding:20px;margin-bottom:25px;">
      <form method="GET" id="filterForm">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;align-items:end;">
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">SEARCH</label>
            <input type="text" name="search" class="form-control" placeholder="Name, breed..." value="<?= htmlspecialchars($search) ?>" style="padding:9px 12px;">
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">SPECIES</label>
            <select name="species" class="form-control" style="padding:9px 12px;">
              <option value="">All Species</option>
              <?php foreach(['dog'=>'🐕 Dogs','cat'=>'🐈 Cats','bird'=>'🐦 Birds','rabbit'=>'🐇 Rabbits','other'=>'🐾 Other'] as $v=>$l): ?>
              <option value="<?= $v ?>" <?= $species==$v?'selected':'' ?>><?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">BREED</label>
            <select name="breed" class="form-control" style="padding:9px 12px;">
              <option value="">All Breeds</option>
              <?php while($b = $breeds->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($b['breed']) ?>" <?= $breed==$b['breed']?'selected':'' ?>><?= htmlspecialchars($b['breed']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">AGE</label>
            <select name="age" class="form-control" style="padding:9px 12px;">
              <option value="">Any Age</option>
              <option value="baby" <?= $age=='baby'?'selected':'' ?>>Baby (0-1yr)</option>
              <option value="young" <?= $age=='young'?'selected':'' ?>>Young (1-3yr)</option>
              <option value="adult" <?= $age=='adult'?'selected':'' ?>>Adult (3-7yr)</option>
              <option value="senior" <?= $age=='senior'?'selected':'' ?>>Senior (7+yr)</option>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">GENDER</label>
            <select name="gender" class="form-control" style="padding:9px 12px;">
              <option value="">Any</option>
              <option value="male" <?= $gender=='male'?'selected':'' ?>>♂ Male</option>
              <option value="female" <?= $gender=='female'?'selected':'' ?>>♀ Female</option>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">LOCATION</label>
            <select name="location" class="form-control" style="padding:9px 12px;">
              <option value="">Any Location</option>
              <?php while($loc = $locations->fetch_assoc()): ?>
              <option value="<?= htmlspecialchars($loc['location']) ?>" <?= $location==$loc['location']?'selected':'' ?>><?= htmlspecialchars($loc['location']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">VACCINATED</label>
            <select name="vaccinated" class="form-control" style="padding:9px 12px;">
              <option value="">Any</option>
              <option value="1" <?= $vaccinated===1?'selected':'' ?>>✅ Yes</option>
              <option value="0" <?= $vaccinated===0?'selected':'' ?>>❌ No</option>
            </select>
          </div>
          <div>
            <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:4px">SORT BY</label>
            <select name="sort" class="form-control" style="padding:9px 12px;">
              <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Newest First</option>
              <option value="oldest" <?= $sort=='oldest'?'selected':'' ?>>Oldest First</option>
              <option value="name_asc" <?= $sort=='name_asc'?'selected':'' ?>>Name A-Z</option>
              <option value="youngest" <?= $sort=='youngest'?'selected':'' ?>>Youngest First</option>
            </select>
          </div>
          <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary" style="flex:1;padding:9px;justify-content:center;"><i class="fas fa-search"></i></button>
            <a href="pets.php" class="btn btn-outline" style="padding:9px 12px;"><i class="fas fa-times"></i></a>
          </div>
        </div>
      </form>
    </div>
    
    <!-- RESULTS COUNT -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
      <div style="color:var(--text-muted);font-size:.9rem">
        Showing <strong style="color:var(--text)"><?= min($offset+1,$total) ?>-<?= min($offset+$perPage,$total) ?></strong> of <strong style="color:var(--primary)"><?= $total ?></strong> pets
      </div>
      <!-- Species Filter Pills -->
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <?php foreach([''=>'All','dog'=>'🐕','cat'=>'🐈','bird'=>'🐦','rabbit'=>'🐇'] as $v=>$l): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['species'=>$v,'page'=>1])) ?>" style="padding:5px 14px;border-radius:20px;font-size:.82rem;font-weight:700;background:<?= $species==$v ? 'var(--primary)' : 'var(--card)' ?>;color:<?= $species==$v ? 'white' : 'var(--text-muted)' ?>;border:1px solid <?= $species==$v ? 'var(--primary)' : 'var(--border)' ?>;transition:all .2s"><?= $l ?> <?= $v ? ucfirst($v) : 'All' ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section style="padding:20px 0 60px;">
  <div class="container">
    <?php if($pets->num_rows > 0): ?>
    <div class="pets-grid">
      <?php while($pet = $pets->fetch_assoc()): 
        $isFav = in_array($pet['id'], $userFavs);
        $imgSrc = $pet['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$pet['image_path']) ? UPLOAD_URL.'pets/'.$pet['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
        $age = '';
        if($pet['age_years'] > 0) $age .= $pet['age_years'].' yr ';
        if($pet['age_months'] > 0) $age .= $pet['age_months'].' mo';
        if(!$age) $age = 'Young';
      ?>
      <div class="card pet-card" style="animation:fadeUp .3s ease both">
        <div class="pet-card-img">
          <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($pet['name']) ?>" loading="lazy">
          <div class="pet-card-badges">
            <span class="badge badge-<?= $pet['vaccinated'] ? 'vaccinated' : 'not-vaccinated' ?>">
              <?= $pet['vaccinated'] ? '💉 Vaccinated' : '❌ No Vaccine' ?>
            </span>
            <?php if(strtotime($pet['created_at']) > strtotime('-7 days')): ?>
            <span class="badge badge-new">✨ New</span>
            <?php endif; ?>
          </div>
          <button class="heart-btn <?= $isFav ? 'favorited' : '' ?>" onclick="toggleFavorite(<?= $pet['id'] ?>, this)" title="Add to favorites">
            <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart"></i>
          </button>
        </div>
        <div class="pet-card-body">
          <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:5px;">
            <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
            <span style="font-size:.8rem;padding:3px 10px;border-radius:20px;background:<?= $pet['gender']=='male'?'rgba(59,130,246,.1)':'rgba(236,72,153,.1)' ?>;color:<?= $pet['gender']=='male'?'#3B82F6':'#EC4899' ?>;font-weight:700">
              <?= $pet['gender']=='male'?'♂':'♀' ?> <?= ucfirst($pet['gender']) ?>
            </span>
          </div>
          <div class="pet-card-info">
            <span><i class="fas fa-dna" style="color:var(--purple)"></i> <?= htmlspecialchars($pet['breed'] ?: ucfirst($pet['species'])) ?></span>
            <span><i class="fas fa-birthday-cake" style="color:var(--orange)"></i> <?= trim($age) ?></span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($pet['location']) ?></span>
            <span><i class="fas fa-expand-arrows-alt" style="color:var(--green)"></i> <?= ucfirst($pet['size']) ?></span>
          </div>
          <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:5px;">
            <i class="fas fa-paw"></i> View & Adopt
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    
    <!-- PAGINATION -->
    <?php if($totalPages > 1): ?>
    <div class="pagination">
      <?php if($page > 1): ?><a href="?<?= http_build_query(array_merge($_GET,['page'=>$page-1])) ?>" class="page-btn"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
      <?php for($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
      <a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>" class="page-btn <?= $i==$page?'active':'' ?>"><?= $i ?></a>
      <?php endfor; ?>
      <?php if($page < $totalPages): ?><a href="?<?= http_build_query(array_merge($_GET,['page'=>$page+1])) ?>" class="page-btn"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <div style="text-align:center;padding:80px 20px;">
      <div style="font-size:5rem;margin-bottom:20px;">🐾</div>
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.8rem;margin-bottom:10px">No Pets Found</h2>
      <p style="color:var(--text-muted);margin-bottom:25px">Try adjusting your filters to find more pets</p>
      <a href="pets.php" class="btn btn-primary"><i class="fas fa-redo"></i> Clear Filters</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<style>
@keyframes fadeUp { from{opacity:0;transform:translateY(15px)} to{opacity:1;transform:translateY(0)} }
@media(max-width:600px) {
  .pets-grid { grid-template-columns:repeat(2,1fr)!important;gap:12px!important; }
  .pet-card-img { height:160px!important; }
}
</style>
<?php require_once 'includes/footer.php'; ?>
