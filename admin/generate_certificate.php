<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
/**
 * PawHome - Adoption Certificate Generator
 * HTML to PDF via browser print / server-side HTML
 * No external library needed!
 */
require_once '../includes/config.php';
if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403); exit('Unauthorized');
}

$rid  = (int)($_GET['req_id'] ?? 0);
$copy = $_GET['copy'] ?? 'user'; // 'user' or 'admin'

if (!$rid) { http_response_code(400); exit('Invalid request'); }

// Fetch full details
$req = $conn->query("
    SELECT ar.*, 
           u.name as uname, u.email, u.phone,
           p.name as pname, p.species, p.breed, p.gender, p.color,
           pi.image_path
    FROM adoption_requests ar
    JOIN users u ON ar.user_id = u.id
    JOIN pets p ON ar.pet_id = p.id
    LEFT JOIN pet_images pi ON p.id = pi.pet_id AND pi.is_primary = 1
    WHERE ar.id = $rid AND ar.status = 'approved'
")->fetch_assoc();

if (!$req) { http_response_code(404); exit('Request not found or not approved'); }

$date        = date('d F Y');
$certNo      = 'PAW-' . str_pad($rid, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
$petImg      = $req['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$req['image_path'])
               ? UPLOAD_URL.'pets/'.$req['image_path']
               : SITE_URL.'/includes/pet_placeholder.php?species='.urlencode($req['species']);

$isAdmin     = ($copy === 'admin');
$copyLabel   = $isAdmin ? 'ADMIN COPY' : 'ADOPTER COPY';
$copyColor   = $isAdmin ? '#1e3a5f' : '#7c3aed';
$title       = $isAdmin ? 'Adoption Agreement — Admin Copy' : 'Adoption Certificate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $title ?> — <?= htmlspecialchars($req['pname']) ?></title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600&display=swap');

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    font-family: 'Inter', sans-serif;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    padding: 30px 20px;
  }

  .certificate {
    width: 794px;
    background: #fff;
    border: 3px solid <?= $copyColor ?>;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(0,0,0,.15);
    position: relative;
  }

  /* Watermark corner */
  .copy-badge {
    position: absolute;
    top: 18px; right: 18px;
    background: <?= $copyColor ?>;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 4px 14px;
    border-radius: 20px;
  }

  /* Header */
  .cert-header {
    background: linear-gradient(135deg, <?= $copyColor ?>, <?= $isAdmin ? '#2d6a9f' : '#a855f7' ?>);
    color: #fff;
    padding: 36px 40px 28px;
    text-align: center;
  }
  .cert-header .paw { font-size: 2.5rem; }
  .cert-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    margin: 8px 0 4px;
    letter-spacing: 1px;
  }
  .cert-header p { font-size: .85rem; opacity: .85; }

  /* Body */
  .cert-body { padding: 36px 40px; }

  .cert-intro {
    text-align: center;
    margin-bottom: 28px;
    color: #555;
    font-size: .95rem;
    line-height: 1.8;
  }
  .cert-intro strong { color: <?= $copyColor ?>; font-size: 1.15rem; }

  /* Info grid */
  .info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 28px;
  }
  .info-box {
    background: #f8f7ff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 14px 18px;
  }
  .info-box .label {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: <?= $copyColor ?>;
    margin-bottom: 4px;
  }
  .info-box .value {
    font-size: .95rem;
    font-weight: 600;
    color: #1f2937;
  }

  /* Pet section */
  .pet-section {
    display: flex;
    gap: 20px;
    align-items: flex-start;
    background: linear-gradient(135deg, #faf5ff, #eff6ff);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
    border: 1px solid #e5e7eb;
  }
  .pet-section img {
    width: 100px;
    height: 90px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid <?= $copyColor ?>;
  }
  .pet-info h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    color: <?= $copyColor ?>;
    margin-bottom: 8px;
  }
  .pet-tags { display: flex; gap: 8px; flex-wrap: wrap; }
  .pet-tag {
    background: <?= $copyColor ?>22;
    color: <?= $copyColor ?>;
    font-size: .75rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 20px;
  }

  /* Commitment */
  .commitment {
    background: #fffbeb;
    border-left: 4px solid #f59e0b;
    border-radius: 0 8px 8px 0;
    padding: 14px 18px;
    margin-bottom: 24px;
    font-size: .85rem;
    color: #78350f;
    line-height: 1.7;
  }

  /* Signature row */
  .sig-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    border-top: 1px dashed #d1d5db;
    padding-top: 24px;
    margin-top: 8px;
  }
  .sig-box { text-align: center; }
  .sig-line {
    width: 160px;
    border-bottom: 1.5px solid #374151;
    margin: 0 auto 6px;
  }
  .sig-label { font-size: .75rem; color: #6b7280; }

  /* Footer */
  .cert-footer {
    background: #f9fafb;
    border-top: 1px solid #e5e7eb;
    padding: 14px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: .75rem;
    color: #9ca3af;
  }

  /* Admin-only section */
  .admin-section {
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 20px;
    font-size: .85rem;
  }
  .admin-section h4 { color: #c2410c; margin-bottom: 8px; font-size: .85rem; }

  /* Print button */
  .print-btn {
    display: block;
    width: 200px;
    margin: 24px auto 0;
    padding: 12px 0;
    text-align: center;
    background: <?= $copyColor ?>;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: .95rem;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
  }

  @media print {
    body { background: #fff; padding: 0; }
    .certificate { box-shadow: none; border-radius: 0; }
    .print-btn { display: none; }
  }
</style>
</head>
<body>

<div>
<div class="certificate">
  <span class="copy-badge"><?= $copyLabel ?></span>

  <!-- Header -->
  <div class="cert-header">
    <div class="paw">🐾</div>
    <h1><?= $isAdmin ? 'Adoption Agreement' : 'Adoption Agreement' ?></h1>
    <p>PawHome Pet Adoption Platform &nbsp;|&nbsp; <?= SITE_URL ?></p>
  </div>

  <!-- Body -->
  <div class="cert-body">

    <div class="cert-intro">
      This agreement confirms that<br>
      <strong><?= htmlspecialchars($req['uname']) ?></strong><br>
      has officially adopted a beloved pet from PawHome<br>
      on <strong><?= $date ?></strong>
    </div>

    <!-- Pet info -->
    <div class="pet-section">
      <img src="<?= $petImg ?>" alt="<?= htmlspecialchars($req['pname']) ?>">
      <div class="pet-info">
        <h3><?= htmlspecialchars($req['pname']) ?></h3>
        <div class="pet-tags">
          <span class="pet-tag">🐾 <?= ucfirst(htmlspecialchars($req['species'])) ?></span>
          <?php if($req['breed']): ?><span class="pet-tag">🏷️ <?= htmlspecialchars($req['breed']) ?></span><?php endif; ?>

          <?php if($req['gender']): ?><span class="pet-tag"><?= $req['gender']==='male'?'♂':'♀' ?> <?= ucfirst($req['gender']) ?></span><?php endif; ?>
          <?php if($req['color']): ?><span class="pet-tag">🎨 <?= htmlspecialchars($req['color']) ?></span><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Adopter & Certificate info -->
    <div class="info-grid">
      <div class="info-box">
        <div class="label">Adopter Name</div>
        <div class="value"><?= htmlspecialchars($req['uname']) ?></div>
      </div>
      <div class="info-box">
        <div class="label">Email Address</div>
        <div class="value"><?= htmlspecialchars($req['email']) ?></div>
      </div>
      <?php if($req['phone']): ?>
      <div class="info-box">
        <div class="label">Phone Number</div>
        <div class="value"><?= htmlspecialchars($req['phone']) ?></div>
      </div>
      <?php endif; ?>
      <?php if($req['living_situation']): ?>
      <div class="info-box">
        <div class="label">Living Situation</div>
        <div class="value"><?= htmlspecialchars(str_replace('_',' ',ucfirst($req['living_situation']))) ?></div>
      </div>
      <?php endif; ?>
      <div class="info-box">
        <div class="label">Agreement No.</div>
        <div class="value"><?= $certNo ?></div>
      </div>
      <div class="info-box">
        <div class="label">Adoption Date</div>
        <div class="value"><?= $date ?></div>
      </div>
    </div>

    <?php if($isAdmin && $req['reason']): ?>
    <!-- Admin only: reason -->
    <div class="admin-section">
      <h4>📋 Adoption Reason (Admin Reference)</h4>
      <?= htmlspecialchars($req['reason']) ?>
    </div>
    <?php endif; ?>

    <!-- Commitment -->
    <?php if(!$isAdmin): ?>
    <div class="commitment">
      🤝 <strong>Adoption Commitment:</strong> By receiving this certificate, the adopter agrees to provide
      a safe, loving, and caring home for <?= htmlspecialchars($req['pname']) ?>,
      ensuring proper nutrition, veterinary care, and affection throughout the pet's life.
    </div>
    <?php endif; ?>

    <!-- Signature -->
    <div class="sig-row">
      <div class="sig-box">
        <div class="sig-line"></div>
        <div class="sig-label">Adopter Signature</div>
      </div>
      <div style="text-align:center;font-size:2rem">🐾</div>
      <div class="sig-box">
        <div class="sig-line"></div>
        <div class="sig-label">PawHome Authority</div>
      </div>
    </div>

  </div><!-- /cert-body -->

  <!-- Footer -->
  <div class="cert-footer">
    <span>Agreement No: <?= $certNo ?></span>
    <span>🐾 PawHome — <?= SITE_URL ?></span>
    <span>Issued: <?= $date ?></span>
  </div>

</div><!-- /certificate -->

<button class="print-btn" onclick="window.print()">🖨️ Print / Save PDF</button>

</div>
</body>
</html>
