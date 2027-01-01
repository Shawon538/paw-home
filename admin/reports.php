<?php
$pageTitle = 'Reports - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');

// Monthly adoption stats (last 6 months)
$monthlyStats = [];
for($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    $requests = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetch_assoc()['c'];
    $approved = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE status='approved' AND DATE_FORMAT(updated_at,'%Y-%m')='$month'")->fetch_assoc()['c'];
    $monthlyStats[] = ['label'=>$label,'requests'=>$requests,'approved'=>$approved];
}

// Species breakdown
$speciesStats = $conn->query("SELECT species, COUNT(*) as total, SUM(status='available') as available, SUM(status='adopted') as adopted FROM pets GROUP BY species ORDER BY total DESC");

$totalUsers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$totalPets = $conn->query("SELECT COUNT(*) as c FROM pets")->fetch_assoc()['c'];
$totalAdopted = $conn->query("SELECT COUNT(*) as c FROM pets WHERE status='adopted'")->fetch_assoc()['c'];
$totalReqs = $conn->query("SELECT COUNT(*) as c FROM adoption_requests")->fetch_assoc()['c'];
$approvedReqs = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE status='approved'")->fetch_assoc()['c'];
$adoptionRate = $totalReqs > 0 ? round(($approvedReqs/$totalReqs)*100) : 0;

require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar"><h1 class="admin-title">📈 Reports & Analytics</h1></div>

  <!-- Summary Cards -->
  <div class="stats-grid" style="margin-bottom:30px;">
    <div class="stat-card" style="border-top:3px solid var(--primary)">
      <div style="font-size:1.8rem;margin-bottom:5px">👥</div>
      <div style="font-size:1.8rem;font-weight:800;font-family:'Baloo 2',cursive;color:var(--primary)"><?= $totalUsers ?></div>
      <div style="font-size:.8rem;color:var(--text-muted)">Total Users</div>
    </div>
    <div class="stat-card" style="border-top:3px solid var(--purple)">
      <div style="font-size:1.8rem;margin-bottom:5px">🐾</div>
      <div style="font-size:1.8rem;font-weight:800;font-family:'Baloo 2',cursive;color:var(--purple)"><?= $totalPets ?></div>
      <div style="font-size:.8rem;color:var(--text-muted)">Total Pets</div>
    </div>
    <div class="stat-card" style="border-top:3px solid var(--green)">
      <div style="font-size:1.8rem;margin-bottom:5px">🏠</div>
      <div style="font-size:1.8rem;font-weight:800;font-family:'Baloo 2',cursive;color:var(--green)"><?= $totalAdopted ?></div>
      <div style="font-size:.8rem;color:var(--text-muted)">Pets Adopted</div>
    </div>
    <div class="stat-card" style="border-top:3px solid var(--orange)">
      <div style="font-size:1.8rem;margin-bottom:5px">📋</div>
      <div style="font-size:1.8rem;font-weight:800;font-family:'Baloo 2',cursive;color:var(--orange)"><?= $adoptionRate ?>%</div>
      <div style="font-size:.8rem;color:var(--text-muted)">Adoption Rate</div>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:25px;">
    <!-- Monthly Chart -->
    <div class="admin-card">
      <div class="admin-card-header"><h3>📅 Monthly Adoption Activity</h3></div>
      <div style="padding:20px;">
        <?php
        $maxVal = max(array_column($monthlyStats, 'requests')) ?: 1;
        foreach($monthlyStats as $ms):
          $reqPct = round(($ms['requests']/$maxVal)*100);
          $appPct = $ms['requests'] > 0 ? round(($ms['approved']/$ms['requests'])*100) : 0;
        ?>
        <div style="margin-bottom:16px;">
          <div style="display:flex;justify-content:space-between;font-size:.83rem;margin-bottom:5px;">
            <span style="font-weight:600"><?= $ms['label'] ?></span>
            <span style="color:var(--text-muted)"><?= $ms['requests'] ?> requests · <?= $ms['approved'] ?> approved</span>
          </div>
          <div style="background:var(--bg);border-radius:20px;height:10px;overflow:hidden;">
            <div style="height:100%;width:<?= $reqPct ?>%;background:linear-gradient(90deg,var(--primary),var(--pink));border-radius:20px;transition:width .5s"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Species Breakdown -->
    <div class="admin-card">
      <div class="admin-card-header"><h3>🐾 Pets by Species</h3></div>
      <div style="padding:20px;">
        <div style="overflow-x:auto;">
          <table class="admin-table">
            <thead><tr><th>Species</th><th>Total</th><th>Available</th><th>Adopted</th><th>Rate</th></tr></thead>
            <tbody>
            <?php
            $emojis = ['dog'=>'🐕','cat'=>'🐈','bird'=>'🐦','rabbit'=>'🐇','other'=>'🐾'];
            while($s = $speciesStats->fetch_assoc()):
              $rate = $s['total'] > 0 ? round(($s['adopted']/$s['total'])*100) : 0;
            ?>
            <tr>
              <td><?= ($emojis[$s['species']]??'🐾').' '.ucfirst($s['species']) ?></td>
              <td style="font-weight:700"><?= $s['total'] ?></td>
              <td><span style="color:var(--green);font-weight:700"><?= $s['available'] ?></span></td>
              <td><span style="color:var(--purple);font-weight:700"><?= $s['adopted'] ?></span></td>
              <td>
                <div style="display:flex;align-items:center;gap:6px;">
                  <div style="flex:1;background:var(--bg);border-radius:10px;height:6px;overflow:hidden;min-width:60px">
                    <div style="width:<?= $rate ?>%;height:100%;background:var(--green);border-radius:10px"></div>
                  </div>
                  <span style="font-size:.78rem;font-weight:700;color:var(--green)"><?= $rate ?>%</span>
                </div>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
