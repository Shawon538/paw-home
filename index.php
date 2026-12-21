<?php
$pageTitle = 'PawHome - Find Your Perfect Pet Companion';
require_once 'includes/header.php';

// Fetch stats
$totalPets = $conn->query("SELECT COUNT(*) as c FROM pets WHERE status='available'")->fetch_assoc()['c'];
$totalAdopted = $conn->query("SELECT COUNT(*) as c FROM pets WHERE status='adopted'")->fetch_assoc()['c'];
$totalUsers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];

// Featured pets
$featured = $conn->query("SELECT p.*, pi.image_path FROM pets p LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE p.status='available' AND p.featured=1 LIMIT 8");

// Recent pets
$recent = $conn->query("SELECT p.*, pi.image_path FROM pets p LEFT JOIN pet_images pi ON p.id=pi.pet_id AND pi.is_primary=1 WHERE p.status='available' ORDER BY p.created_at DESC LIMIT 4");

// Reviews
$reviews = $conn->query("SELECT r.*, u.name, u.profile_image FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.is_approved=1 ORDER BY r.created_at DESC LIMIT 6");

// Success stories
$stories = $conn->query("SELECT * FROM success_stories WHERE is_approved=1 ORDER BY created_at DESC LIMIT 2");

// Check favorites
$userFavs = [];
if(isLoggedIn()) {
    $res = $conn->query("SELECT pet_id FROM favorites WHERE user_id=".$_SESSION['user_id']);
    while($r = $res->fetch_assoc()) $userFavs[] = $r['pet_id'];
}
?>

<!-- HERO SECTION -->
<section style="background:linear-gradient(160deg,#0D1117 0%,#161B27 40%,#1A1033 100%);padding:90px 0 0;position:relative;overflow:hidden;min-height:620px;">

  <!-- ===== SVG SCENE BACKGROUND ===== -->
  <div style="position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden;">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 620" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;position:absolute;top:0;left:0;">
    <defs>
      <radialGradient id="sky" cx="50%" cy="0%" r="80%">
        <stop offset="0%" stop-color="#1a1040" stop-opacity="1"/>
        <stop offset="100%" stop-color="#0D1117" stop-opacity="1"/>
      </radialGradient>
      <radialGradient id="moon" cx="50%" cy="50%" r="50%">
        <stop offset="0%" stop-color="#FFF9C4"/>
        <stop offset="100%" stop-color="#FFE082"/>
      </radialGradient>
      <filter id="glow">
        <feGaussianBlur stdDeviation="4" result="blur"/>
        <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
      </filter>
      <filter id="softglow">
        <feGaussianBlur stdDeviation="8" result="blur"/>
        <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
      </filter>
      <linearGradient id="grassGrad" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" stop-color="#1a4a2e"/>
        <stop offset="100%" stop-color="#0d2a1a"/>
      </linearGradient>
      <linearGradient id="houseGrad" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" stop-color="#2D2D5E"/>
        <stop offset="100%" stop-color="#1a1a3e"/>
      </linearGradient>
      <linearGradient id="roofGrad" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" stop-color="#FF6B6B"/>
        <stop offset="100%" stop-color="#CC3333"/>
      </linearGradient>
      <linearGradient id="pathGrad" x1="0%" y1="0%" x2="0%" y2="100%">
        <stop offset="0%" stop-color="#8B7355" stop-opacity=".6"/>
        <stop offset="100%" stop-color="#6B5335" stop-opacity=".3"/>
      </linearGradient>
    </defs>

    <!-- Sky background -->
    <rect width="1440" height="620" fill="url(#sky)"/>

    <!-- Stars -->
    <g opacity=".7">
      <circle cx="80" cy="40" r="1.2" fill="white" opacity=".8"/>
      <circle cx="150" cy="80" r="1" fill="white" opacity=".6"/>
      <circle cx="220" cy="30" r="1.5" fill="white" opacity=".9"/>
      <circle cx="300" cy="60" r="1" fill="white" opacity=".7"/>
      <circle cx="380" cy="25" r="1.2" fill="white" opacity=".8"/>
      <circle cx="450" cy="70" r="1" fill="white" opacity=".5"/>
      <circle cx="520" cy="35" r="1.5" fill="white"/>
      <circle cx="600" cy="55" r="1" fill="white" opacity=".6"/>
      <circle cx="680" cy="20" r="1.2" fill="white" opacity=".9"/>
      <circle cx="750" cy="65" r="1" fill="white" opacity=".7"/>
      <circle cx="820" cy="30" r="1.5" fill="white" opacity=".8"/>
      <circle cx="900" cy="50" r="1" fill="white" opacity=".6"/>
      <circle cx="970" cy="22" r="1.2" fill="white"/>
      <circle cx="1050" cy="75" r="1" fill="white" opacity=".7"/>
      <circle cx="1120" cy="35" r="1.5" fill="white" opacity=".8"/>
      <circle cx="1200" cy="55" r="1" fill="white" opacity=".6"/>
      <circle cx="1280" cy="28" r="1.2" fill="white" opacity=".9"/>
      <circle cx="1360" cy="65" r="1" fill="white" opacity=".7"/>
      <circle cx="120" cy="110" r="1" fill="white" opacity=".5"/>
      <circle cx="260" cy="100" r="1.2" fill="white" opacity=".7"/>
      <circle cx="440" cy="95" r="1" fill="white" opacity=".6"/>
      <circle cx="640" cy="105" r="1.5" fill="white" opacity=".8"/>
      <circle cx="850" cy="90" r="1" fill="white" opacity=".5"/>
      <circle cx="1000" cy="115" r="1.2" fill="white" opacity=".7"/>
      <circle cx="1180" cy="95" r="1" fill="white" opacity=".6"/>
      <circle cx="1380" cy="108" r="1.2" fill="white" opacity=".8"/>
    </g>

    <!-- Moon -->
    <circle cx="1280" cy="90" r="45" fill="url(#moon)" opacity=".15" filter="url(#softglow)"/>
    <circle cx="1280" cy="90" r="35" fill="url(#moon)" opacity=".3" filter="url(#glow)"/>
    <circle cx="1280" cy="90" r="28" fill="#FFF9C4" opacity=".6"/>

    <!-- Far mountains / hills silhouette -->
    <path d="M0 350 Q180 200 360 320 Q540 260 720 310 Q900 250 1080 300 Q1260 230 1440 280 L1440 620 L0 620Z" fill="#0a0a1a" opacity=".8"/>
    <path d="M0 380 Q200 280 400 340 Q600 270 800 330 Q1000 260 1200 320 Q1350 270 1440 300 L1440 620 L0 620Z" fill="#0f0f22" opacity=".9"/>

    <!-- Ground / Grass hill -->
    <path d="M0 480 Q360 430 720 460 Q1080 440 1440 455 L1440 620 L0 620Z" fill="url(#grassGrad)"/>
    <path d="M0 500 Q360 470 720 485 Q1080 465 1440 478 L1440 620 L0 620Z" fill="#12391f"/>

    <!-- Pathway -->
    <path d="M680 620 Q710 560 700 500 Q695 480 710 470 Q725 460 740 470 Q755 480 750 500 Q760 560 780 620Z" fill="url(#pathGrad)"/>

    <!-- HOUSE (left side) -->
    <!-- House body -->
    <rect x="80" y="400" width="180" height="160" rx="4" fill="url(#houseGrad)"/>
    <!-- Roof -->
    <polygon points="60,405 170,320 280,405" fill="url(#roofGrad)"/>
    <!-- Door -->
    <rect x="148" y="490" width="44" height="70" rx="22" fill="#FF6B6B" opacity=".7"/>
    <circle cx="186" cy="527" r="4" fill="#FFD700" opacity=".8"/>
    <!-- Windows with light glow -->
    <rect x="95" y="430" width="50" height="45" rx="6" fill="#FFE082" opacity=".25" filter="url(#glow)"/>
    <rect x="95" y="430" width="50" height="45" rx="6" fill="#FFD700" opacity=".15"/>
    <rect x="195" y="430" width="50" height="45" rx="6" fill="#FFE082" opacity=".25" filter="url(#glow)"/>
    <rect x="195" y="430" width="50" height="45" rx="6" fill="#FFD700" opacity=".15"/>
    <!-- Warm window glow -->
    <ellipse cx="120" cy="453" rx="30" ry="25" fill="#FFD700" opacity=".06" filter="url(#softglow)"/>
    <ellipse cx="220" cy="453" rx="30" ry="25" fill="#FFD700" opacity=".06" filter="url(#softglow)"/>
    <!-- Chimney -->
    <rect x="210" y="330" width="22" height="50" rx="3" fill="#CC3333"/>
    <!-- Smoke puffs -->
    <circle cx="221" cy="322" r="10" fill="#888" opacity=".2"/>
    <circle cx="228" cy="308" r="13" fill="#888" opacity=".15"/>
    <circle cx="218" cy="295" r="9" fill="#888" opacity=".1"/>

    <!-- HOUSE 2 (right back, smaller) -->
    <rect x="1160" y="430" width="140" height="130" rx="4" fill="#1a1a3a" opacity=".8"/>
    <polygon points="1145,435 1230,365 1315,435" fill="#CC4444" opacity=".7"/>
    <rect x="1175" y="455" width="38" height="35" rx="4" fill="#FFE082" opacity=".2" filter="url(#glow)"/>
    <rect x="1240" y="455" width="38" height="35" rx="4" fill="#FFE082" opacity=".2" filter="url(#glow)"/>
    <rect x="1200" y="508" width="32" height="52" rx="16" fill="#CC4444" opacity=".5"/>

    <!-- Trees (left) -->
    <g>
      <!-- Tree 1 -->
      <rect x="305" y="435" width="12" height="60" rx="4" fill="#2d1a0a"/>
      <ellipse cx="311" cy="425" rx="30" ry="38" fill="#0d2a15" opacity=".9"/>
      <ellipse cx="311" cy="410" rx="22" ry="28" fill="#0f3319" opacity=".9"/>
      <!-- Tree 2 -->
      <rect x="360" y="450" width="10" height="48" rx="3" fill="#2d1a0a"/>
      <ellipse cx="365" cy="440" rx="24" ry="32" fill="#0d2a15" opacity=".9"/>
      <ellipse cx="365" cy="425" rx="18" ry="22" fill="#0f3319" opacity=".9"/>
    </g>

    <!-- Trees (right) -->
    <g>
      <rect x="1080" y="440" width="12" height="55" rx="4" fill="#2d1a0a"/>
      <ellipse cx="1086" cy="428" rx="28" ry="36" fill="#0d2a15" opacity=".9"/>
      <ellipse cx="1086" cy="414" rx="20" ry="26" fill="#0f3319" opacity=".9"/>
      <rect x="1125" y="455" width="10" height="42" rx="3" fill="#2d1a0a"/>
      <ellipse cx="1130" cy="444" rx="22" ry="30" fill="#0d2a15" opacity=".9"/>
    </g>

    <!-- Fireflies / floating dots -->
    <g filter="url(#glow)" opacity=".8">
      <circle cx="420" cy="440" r="2.5" fill="#FFE082"><animate attributeName="opacity" values="0;1;0" dur="2.5s" repeatCount="indefinite"/></circle>
      <circle cx="580" cy="420" r="2" fill="#A8FF78"><animate attributeName="opacity" values="0;1;0" dur="3s" begin="0.8s" repeatCount="indefinite"/></circle>
      <circle cx="860" cy="445" r="2.5" fill="#FFE082"><animate attributeName="opacity" values="0;1;0" dur="2s" begin="1.2s" repeatCount="indefinite"/></circle>
      <circle cx="1000" cy="430" r="2" fill="#78FFEF"><animate attributeName="opacity" values="0;1;0" dur="3.5s" begin="0.4s" repeatCount="indefinite"/></circle>
      <circle cx="500" cy="455" r="2" fill="#FFB3C6"><animate attributeName="opacity" values="0;1;0" dur="2.8s" begin="1.8s" repeatCount="indefinite"/></circle>
      <circle cx="940" cy="415" r="2.5" fill="#FFE082"><animate attributeName="opacity" values="0;1;0" dur="2.2s" begin="0.6s" repeatCount="indefinite"/></circle>
    </g>

    <!-- Paw print path on ground -->
    <g opacity=".25" fill="#FF6B6B">
      <!-- Paw 1 -->
      <ellipse cx="680" cy="510" rx="8" ry="6" transform="rotate(-15,680,510)"/>
      <circle cx="674" cy="503" r="3.5"/>
      <circle cx="685" cy="502" r="3.5"/>
      <circle cx="679" cy="499" r="3"/>
      <!-- Paw 2 -->
      <ellipse cx="720" cy="495" rx="8" ry="6" transform="rotate(10,720,495)"/>
      <circle cx="713" cy="489" r="3.5"/>
      <circle cx="724" cy="488" r="3.5"/>
      <circle cx="718" cy="484" r="3"/>
      <!-- Paw 3 -->
      <ellipse cx="700" cy="478" rx="7" ry="5" transform="rotate(-10,700,478)"/>
      <circle cx="694" cy="472" r="3"/>
      <circle cx="704" cy="471" r="3"/>
      <circle cx="699" cy="468" r="2.5"/>
    </g>

    <!-- Foreground grass blades -->
    <g fill="#1a5c2a" opacity=".6">
      <path d="M0 580 Q5 540 10 580"/>
      <path d="M20 590 Q28 545 35 590"/>
      <path d="M50 575 Q56 538 62 575"/>
      <path d="M350 572 Q356 535 362 572"/>
      <path d="M370 585 Q378 542 385 585"/>
      <path d="M800 570 Q806 533 812 570"/>
      <path d="M820 582 Q828 540 835 582"/>
      <path d="M1100 574 Q1106 537 1112 574"/>
      <path d="M1400 578 Q1406 541 1412 578"/>
      <path d="M1420 588 Q1428 548 1435 588"/>
    </g>

    <!-- Adoption heart sign -->
    <g transform="translate(690,390)" filter="url(#glow)" opacity=".5">
      <path d="M0,-12 C-12,-24 -30,-14 -30,0 C-30,14 0,30 0,30 C0,30 30,14 30,0 C30,-14 12,-24 0,-12Z" fill="#FF6B6B"/>
    </g>

    <!-- Bottom gradient fade -->
    <rect width="1440" height="80" y="540" fill="url(#sky)" opacity=".4"/>
  </svg>
  </div>
  <!-- ===== END SVG SCENE ===== -->

  <!-- Color blobs -->
  <div style="position:absolute;top:-60px;right:10%;width:350px;height:350px;background:radial-gradient(circle,rgba(255,107,107,.1),transparent 70%);border-radius:50%;pointer-events:none;z-index:1;"></div>
  <div style="position:absolute;bottom:20%;left:5%;width:280px;height:280px;background:radial-gradient(circle,rgba(168,85,247,.1),transparent 70%);border-radius:50%;pointer-events:none;z-index:1;"></div>

  <div class="container" style="position:relative;z-index:2;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
      <div>
        <!-- Badge -->
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,107,107,.15);border:1px solid rgba(255,107,107,.35);padding:7px 18px;border-radius:25px;margin-bottom:24px;backdrop-filter:blur(10px);">
          <span style="font-size:1rem;">🐾</span>
          <span style="font-size:.83rem;font-weight:700;color:#FF9999;letter-spacing:.3px">Bangladesh's #1 Pet Adoption Platform</span>
        </div>

        <!-- Heading -->
        <h1 style="font-family:'Baloo 2',cursive;font-size:3.4rem;font-weight:800;line-height:1.1;margin-bottom:22px;color:#FFFFFF;">
          Find Your
          <span style="background:linear-gradient(135deg,#FF6B6B,#FF6FB7,#A855F7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;display:inline-block;"> Perfect</span><br>
          <span style="color:#F1F5F9;">Furry Friend 🐶</span>
        </h1>

        <!-- Subtitle -->
        <p style="font-size:1.05rem;color:#94A3B8;margin-bottom:32px;line-height:1.8;max-width:480px;">
          Give a loving pet a forever home. Browse hundreds of adorable animals waiting to bring joy into your life. Adoption made simple, safe & sweet!
        </p>

        <!-- Buttons -->
        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:44px;">
          <a href="pets.php" class="btn btn-primary" style="font-size:1rem;padding:14px 28px;box-shadow:0 0 25px rgba(255,107,107,.4);">
            <i class="fas fa-paw"></i> Browse Pets
          </a>
          <a href="stories.php" class="btn" style="font-size:1rem;padding:14px 28px;background:rgba(255,255,255,.08);color:white;border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(10px);border-radius:25px;">
            <i class="fas fa-heart" style="color:#FF6B6B"></i> Success Stories
          </a>
        </div>

        <!-- Stats -->
        <div style="display:flex;gap:0;flex-wrap:wrap;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:16px;overflow:hidden;backdrop-filter:blur(10px);">
          <div style="flex:1;text-align:center;padding:16px 10px;border-right:1px solid rgba(255,255,255,.1);">
            <div style="font-family:'Baloo 2',cursive;font-size:1.8rem;font-weight:800;color:#FF6B6B;"><?= $totalPets ?>+</div>
            <div style="font-size:.78rem;color:#64748B;font-weight:600;margin-top:2px;">Pets Available</div>
          </div>
          <div style="flex:1;text-align:center;padding:16px 10px;border-right:1px solid rgba(255,255,255,.1);">
            <div style="font-family:'Baloo 2',cursive;font-size:1.8rem;font-weight:800;color:#4ECDC4;"><?= $totalAdopted ?>+</div>
            <div style="font-size:.78rem;color:#64748B;font-weight:600;margin-top:2px;">Happy Adoptions</div>
          </div>
          <div style="flex:1;text-align:center;padding:16px 10px;">
            <div style="font-family:'Baloo 2',cursive;font-size:1.8rem;font-weight:800;color:#A855F7;"><?= $totalUsers ?>+</div>
            <div style="font-size:.78rem;color:#64748B;font-weight:600;margin-top:2px;">Happy Families</div>
          </div>
        </div>
      </div>

      <!-- Right side -->
      <div style="position:relative;text-align:center;">
        <!-- Glow ring -->
        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:380px;height:380px;border-radius:50%;background:conic-gradient(from 0deg,rgba(255,107,107,.4),rgba(168,85,247,.4),rgba(78,205,196,.4),rgba(255,107,107,.4));animation:spin 8s linear infinite;filter:blur(2px);"></div>
        <!-- Main circle -->
        <div style="position:relative;width:320px;height:320px;background:linear-gradient(135deg,rgba(255,107,107,.2),rgba(168,85,247,.2));border-radius:50%;margin:0 auto;display:flex;align-items:center;justify-content:center;font-size:140px;box-shadow:0 0 60px rgba(255,107,107,.2),inset 0 0 60px rgba(168,85,247,.1);border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(20px);animation:float 3s ease-in-out infinite;">🐕</div>
        <!-- Floating badge 1 -->
        <div style="position:absolute;top:15px;left:-10px;background:rgba(30,27,75,.9);border:1px solid rgba(255,255,255,.15);border-radius:14px;padding:10px 15px;box-shadow:0 8px 32px rgba(0,0,0,.3);display:flex;align-items:center;gap:10px;animation:float 2.5s ease-in-out infinite .5s;backdrop-filter:blur(10px);">
          <span style="font-size:1.3rem;">❤️</span>
          <div>
            <div style="font-weight:700;font-size:.85rem;color:white;">Just Adopted!</div>
            <div style="font-size:.75rem;color:#94A3B8;">Buddy the Retriever</div>
          </div>
        </div>
        <!-- Floating badge 2 -->
        <div style="position:absolute;bottom:20px;right:-10px;background:rgba(30,27,75,.9);border:1px solid rgba(255,255,255,.15);border-radius:14px;padding:10px 15px;box-shadow:0 8px 32px rgba(0,0,0,.3);display:flex;align-items:center;gap:10px;animation:float 2.8s ease-in-out infinite .2s;backdrop-filter:blur(10px);">
          <span style="font-size:1.3rem;">⭐</span>
          <div>
            <div style="font-weight:700;font-size:.85rem;color:white;">5.0 Rating</div>
            <div style="font-size:.75rem;color:#94A3B8;">100+ Reviews</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- QUICK SEARCH -->
<section style="padding:30px 0;background:var(--card);border-bottom:1px solid var(--border);">
  <div class="container">
    <form action="pets.php" method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end;">
      <div style="flex:1;min-width:200px;">
        <label style="font-size:.8rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:5px;">PET TYPE</label>
        <select name="species" class="form-control" style="padding:10px 14px;">
          <option value="">🐾 All Pets</option>
          <option value="dog">🐕 Dogs</option>
          <option value="cat">🐈 Cats</option>
          <option value="bird">🐦 Birds</option>
          <option value="rabbit">🐇 Rabbits</option>
          <option value="other">🐾 Other</option>
        </select>
      </div>
      <div style="flex:1;min-width:150px;">
        <label style="font-size:.8rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:5px;">AGE</label>
        <select name="age" class="form-control" style="padding:10px 14px;">
          <option value="">Any Age</option>
          <option value="baby">Baby (0-1yr)</option>
          <option value="young">Young (1-3yr)</option>
          <option value="adult">Adult (3-7yr)</option>
          <option value="senior">Senior (7+yr)</option>
        </select>
      </div>
      <div style="flex:1;min-width:150px;">
        <label style="font-size:.8rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:5px;">LOCATION</label>
        <input type="text" name="location" class="form-control" placeholder="🗺 City..." style="padding:10px 14px;">
      </div>
      <div style="flex:1;min-width:150px;">
        <label style="font-size:.8rem;font-weight:700;color:var(--text-muted);display:block;margin-bottom:5px;">VACCINATED</label>
        <select name="vaccinated" class="form-control" style="padding:10px 14px;">
          <option value="">Any</option>
          <option value="1">✅ Vaccinated</option>
          <option value="0">❌ Not Vaccinated</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary" style="padding:10px 24px;white-space:nowrap;"><i class="fas fa-search"></i> Find Pets</button>
    </form>
  </div>
</section>

<!-- PET CATEGORIES -->
<section style="padding:60px 0;">
  <div class="container">
    <div class="section-header">
      <h2>Browse by Species</h2>
      <p>Find your perfect companion from our diverse family of pets</p>
      <div class="line"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;">
      <?php
      $species = [
        ['dog','🐕','Dogs','#FF6B6B'],
        ['cat','🐈','Cats','#A855F7'],
        ['bird','🐦','Birds','#10B981'],
        ['rabbit','🐇','Rabbits','#EC4899'],
        ['other','🐾','Others','#F59E0B']
      ];
      foreach($species as $s):
        $cnt = $conn->query("SELECT COUNT(*) as c FROM pets WHERE species='{$s[0]}' AND status='available'")->fetch_assoc()['c'];
      ?>
      <a href="pets.php?species=<?= $s[0] ?>" style="text-align:center;padding:25px 15px;background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);transition:all .3s;text-decoration:none;border:2px solid transparent;" onmouseover="this.style.borderColor='<?= $s[3] ?>';this.style.transform='translateY(-5px)'" onmouseout="this.style.borderColor='transparent';this.style.transform='translateY(0)'">
        <div style="font-size:2.5rem;margin-bottom:10px;"><?= $s[1] ?></div>
        <div style="font-weight:700;color:var(--text);font-size:.95rem"><?= $s[2] ?></div>
        <div style="font-size:.8rem;color:<?= $s[3] ?>;font-weight:600;margin-top:4px"><?= $cnt ?> Available</div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PETS -->
<section style="padding:20px 0 60px;background:linear-gradient(180deg,var(--bg) 0%,rgba(255,107,107,.05) 100%);">
  <div class="container">
    <div class="section-header">
      <h2>⭐ Featured Pets</h2>
      <p>These lovely pets are waiting for a forever home</p>
      <div class="line"></div>
    </div>
    <div class="pets-grid">
      <?php while($pet = $featured->fetch_assoc()): 
        $isFav = in_array($pet['id'], $userFavs);
        $imgSrc = $pet['image_path'] && file_exists(UPLOAD_PATH.'pets/'.$pet['image_path']) ? UPLOAD_URL.'pets/'.$pet['image_path'] : SITE_URL.'/includes/pet_placeholder.php?species='.$pet['species'];
        $age = '';
        if($pet['age_years'] > 0) $age .= $pet['age_years'].'y ';
        if($pet['age_months'] > 0) $age .= $pet['age_months'].'m';
        if(!$age) $age = 'Young';
      ?>
      <div class="card pet-card" style="animation:fadeUp .4s ease both;animation-delay:<?= ($featured->current_field * .1) ?>s">
        <div class="pet-card-img">
          <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($pet['name']) ?>">
          <div class="pet-card-badges">
            <span class="badge badge-<?= $pet['vaccinated'] ? 'vaccinated' : 'not-vaccinated' ?>">
              <?= $pet['vaccinated'] ? '💉 Vaccinated' : 'No Vaccine' ?>
            </span>
          </div>
          <button class="heart-btn <?= $isFav ? 'favorited' : '' ?>" onclick="toggleFavorite(<?= $pet['id'] ?>, this)">
            <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart"></i>
          </button>
        </div>
        <div class="pet-card-body">
          <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
          <div class="pet-card-info">
            <span><i class="fas fa-dna" style="color:var(--purple)"></i> <?= htmlspecialchars($pet['breed'] ?: ucfirst($pet['species'])) ?></span>
            <span><i class="fas fa-birthday-cake" style="color:var(--orange)"></i> <?= $age ?></span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($pet['location']) ?></span>
            <span><i class="fas fa-<?= $pet['gender']=='male'?'mars':'venus' ?>" style="color:<?= $pet['gender']=='male'?'#3B82F6':'#EC4899' ?>"></i> <?= ucfirst($pet['gender']) ?></span>
          </div>
          <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-primary" style="width:100%;justify-content:center;">
            <i class="fas fa-paw"></i> Adopt Me!
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <div style="text-align:center;margin-top:35px;">
      <a href="pets.php" class="btn btn-outline" style="font-size:1rem;padding:12px 30px;"><i class="fas fa-th-large"></i> View All Pets</a>
    </div>
  </div>
</section>

<!-- RECENTLY ADDED -->
<section style="padding:40px 0 60px;">
  <div class="container">
    <div class="section-header">
      <h2>🆕 Recently Added</h2>
      <p>Fresh faces looking for their first forever home</p>
      <div class="line"></div>
    </div>
    <div class="pets-grid" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr));">
      <?php while($pet = $recent->fetch_assoc()): 
        $isFav = in_array($pet['id'], $userFavs);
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
            <span class="badge badge-new">✨ New</span>
            <?php if($pet['vaccinated']): ?><span class="badge badge-vaccinated">💉 Vaccinated</span><?php endif; ?>
          </div>
          <button class="heart-btn <?= $isFav ? 'favorited' : '' ?>" onclick="toggleFavorite(<?= $pet['id'] ?>, this)">
            <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart"></i>
          </button>
        </div>
        <div class="pet-card-body">
          <div class="pet-card-name"><?= htmlspecialchars($pet['name']) ?></div>
          <div class="pet-card-info">
            <span><i class="fas fa-dna" style="color:var(--purple)"></i> <?= htmlspecialchars($pet['breed'] ?: ucfirst($pet['species'])) ?></span>
            <span><i class="fas fa-map-marker-alt" style="color:var(--primary)"></i> <?= htmlspecialchars($pet['location']) ?></span>
          </div>
          <a href="pet-detail.php?id=<?= $pet['id'] ?>" class="btn btn-secondary" style="width:100%;justify-content:center;">
            <i class="fas fa-eye"></i> View Details
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section style="padding:60px 0;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05));">
  <div class="container">
    <div class="section-header">
      <h2>How Adoption Works</h2>
      <p>Simple steps to find and adopt your perfect pet</p>
      <div class="line"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:30px;position:relative;">
      <?php
      $steps = [
        ['🔍','Browse Pets','Filter by species, age, breed & location to find your perfect match','#FF6B6B'],
        ['💌','Submit Request','Fill out a simple adoption form telling us about yourself','#A855F7'],
        ['✅','Get Approved','Our team reviews your application within 2-3 business days','#10B981'],
        ['🏠','Take Home','Welcome your new family member home with joy!','#FF8C42']
      ];
      foreach($steps as $i => $s):
      ?>
      <div style="text-align:center;padding:30px 20px;background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);position:relative;">
        <div style="width:60px;height:60px;background:<?= $s[3] ?>20;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 15px;border:2px solid <?= $s[3] ?>40"><?= $s[0] ?></div>
        <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);width:28px;height:28px;background:<?= $s[3] ?>;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem"><?= $i+1 ?></div>
        <h3 style="font-family:'Baloo 2',cursive;font-size:1.1rem;margin-bottom:8px"><?= $s[1] ?></h3>
        <p style="font-size:.85rem;color:var(--text-muted);line-height:1.6"><?= $s[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SUCCESS STORIES PREVIEW -->
<?php if($stories->num_rows > 0): ?>
<section style="padding:60px 0;">
  <div class="container">
    <div class="section-header">
      <h2>💝 Success Stories</h2>
      <p>Real families, real love, real happiness</p>
      <div class="line"></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;">
      <?php while($story = $stories->fetch_assoc()): ?>
      <div class="card" style="padding:30px;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05));">
        <div style="font-size:2rem;margin-bottom:15px;">💝</div>
        <h3 style="font-family:'Baloo 2',cursive;font-size:1.3rem;margin-bottom:10px"><?= htmlspecialchars($story['title']) ?></h3>
        <p style="color:var(--text-muted);font-size:.9rem;line-height:1.7;margin-bottom:15px"><?= htmlspecialchars(substr($story['story'], 0, 200)) ?>...</p>
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:35px;height:35px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:1rem;">🐾</div>
          <div>
            <div style="font-weight:700;font-size:.9rem">About <?= htmlspecialchars($story['pet_name']) ?></div>
            <div style="font-size:.75rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $story['created_at'] ?>"><?= timeAgo($story['created_at']) ?></span></div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <div style="text-align:center;margin-top:25px;">
      <a href="stories.php" class="btn btn-outline">Read More Stories <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- REVIEWS -->
<section style="padding:60px 0;background:linear-gradient(180deg,var(--bg),rgba(78,205,196,.08));">
  <div class="container">
    <div class="section-header">
      <h2>💬 What People Say</h2>
      <p>Thousands of happy families trust PawHome</p>
      <div class="line"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
      <?php while($review = $reviews->fetch_assoc()): ?>
      <div class="card" style="padding:22px;">
        <div style="display:flex;gap:5px;margin-bottom:12px;">
          <?php for($i=1;$i<=5;$i++): ?>
          <i class="fas fa-star" style="color:<?= $i<=$review['rating'] ? '#FFD700' : '#E2E8F0' ?>;font-size:.9rem"></i>
          <?php endfor; ?>
        </div>
        <p style="color:var(--text-muted);font-size:.9rem;line-height:1.7;margin-bottom:15px;font-style:italic">"<?= htmlspecialchars($review['comment']) ?>"</p>
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:38px;height:38px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:.85rem;font-weight:700;">
            <?= strtoupper(substr($review['name'], 0, 1)) ?>
          </div>
          <div>
            <div style="font-weight:700;font-size:.9rem"><?= htmlspecialchars($review['name']) ?></div>
            <div style="font-size:.75rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $review['created_at'] ?>"><?= timeAgo($review['created_at']) ?></span></div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section style="padding:70px 0;background:linear-gradient(135deg,var(--primary),var(--purple));color:white;text-align:center;">
  <div class="container">
    <div style="font-size:3rem;margin-bottom:15px;">🏠</div>
    <h2 style="font-family:'Baloo 2',cursive;font-size:2.5rem;font-weight:800;margin-bottom:15px">Give a Pet a Forever Home</h2>
    <p style="font-size:1.1rem;opacity:.9;margin-bottom:30px;max-width:500px;margin-left:auto;margin-right:auto">Thousands of pets are waiting. Take the first step and change a life — yours and theirs!</p>
    <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
      <a href="pets.php" class="btn" style="background:white;color:var(--primary);font-size:1rem;padding:14px 30px;"><i class="fas fa-paw"></i> Start Browsing</a>
      <a href="register.php" class="btn" style="background:rgba(255,255,255,.2);color:white;border:2px solid rgba(255,255,255,.5);font-size:1rem;padding:14px 30px;"><i class="fas fa-user-plus"></i> Create Account</a>
    </div>
  </div>
</section>

<style>
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
@keyframes spin { from{transform:translate(-50%,-50%) rotate(0deg)} to{transform:translate(-50%,-50%) rotate(360deg)} }
@keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
@media(max-width:768px) {
  section > .container > div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr!important; }
  section > .container > div[style*="grid-template-columns:repeat(4"] { grid-template-columns:repeat(2,1fr)!important; }
  section > .container > div[style*="grid-template-columns:repeat(5"] { grid-template-columns:repeat(3,1fr)!important; }
  h1[style*="font-size:3.2rem"] { font-size:2rem!important; }
  section > .container > div[style*="grid-template-columns:1fr 1fr;gap:60px"] { grid-template-columns:1fr!important; }
}
</style>

<?php require_once 'includes/footer.php'; ?>
