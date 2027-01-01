<?php require_once '../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en" data-theme="coral" data-mode="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Admin - PawHome' ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
  /* Coral (default) */
  :root,[data-theme="coral"]{--primary:#FF6B6B;--secondary:#4ECDC4;--purple:#A855F7;--orange:#FF8C42;--pink:#FF6FB7;--green:#10B981;--bg:#FFF8F3;--card:#FFFFFF;--text:#2D3748;--text-muted:#718096;--border:#E2E8F0;--shadow:0 2px 15px rgba(0,0,0,.07);--radius:12px;--sidebar-bg:#1E1B4B;--sidebar-text:#C7D2FE;}
  /* Ocean Blue */
  [data-theme="ocean"]{--primary:#0EA5E9;--secondary:#06B6D4;--purple:#6366F1;--orange:#F59E0B;--pink:#38BDF8;--green:#10B981;--bg:#F0F9FF;--card:#FFFFFF;--text:#0C4A6E;--text-muted:#0369A1;--border:#BAE6FD;--shadow:0 2px 15px rgba(14,165,233,.1);--radius:12px;--sidebar-bg:#0C4A6E;--sidebar-text:#BAE6FD;}
  /* Nature Green */
  [data-theme="nature"]{--primary:#16A34A;--secondary:#4ADE80;--purple:#7C3AED;--orange:#EA580C;--pink:#86EFAC;--green:#15803D;--bg:#F0FDF4;--card:#FFFFFF;--text:#14532D;--text-muted:#166534;--border:#BBF7D0;--shadow:0 2px 15px rgba(22,163,74,.1);--radius:12px;--sidebar-bg:#14532D;--sidebar-text:#BBF7D0;}
  /* Cherry Blossom */
  [data-theme="cherry"]{--primary:#EC4899;--secondary:#F9A8D4;--purple:#A855F7;--orange:#FB923C;--pink:#F472B6;--green:#10B981;--bg:#FDF2F8;--card:#FFFFFF;--text:#831843;--text-muted:#9D174D;--border:#FBCFE8;--shadow:0 2px 15px rgba(236,72,153,.1);--radius:12px;--sidebar-bg:#831843;--sidebar-text:#FBCFE8;}
  /* Midnight Purple */
  [data-theme="midnight"]{--primary:#A855F7;--secondary:#C084FC;--purple:#7C3AED;--orange:#FB923C;--pink:#F0ABFC;--green:#34D399;--bg:#FAF5FF;--card:#FFFFFF;--text:#3B0764;--text-muted:#6B21A8;--border:#E9D5FF;--shadow:0 2px 15px rgba(168,85,247,.1);--radius:12px;--sidebar-bg:#3B0764;--sidebar-text:#E9D5FF;}
  /* Dark Mode overlay */
  [data-mode="dark"]{--bg:#0F172A!important;--card:#1E293B!important;--text:#E2E8F0!important;--text-muted:#94A3B8!important;--border:#334155!important;--shadow:0 2px 15px rgba(0,0,0,.35)!important;}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Nunito',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh;}
  a{text-decoration:none;color:inherit;}

  /* SIDEBAR */
  .admin-sidebar{width:240px;background:var(--sidebar-bg);min-height:100vh;position:fixed;top:0;left:0;z-index:100;display:flex;flex-direction:column;transition:all .3s;}
  .sidebar-logo{padding:22px 20px;border-bottom:1px solid rgba(255,255,255,.1);}
  .sidebar-logo a{font-family:'Baloo 2',cursive;font-size:1.4rem;font-weight:800;color:white;display:flex;align-items:center;gap:8px;}
  .sidebar-logo span{font-size:.72rem;background:rgba(255,255,255,.15);color:rgba(255,255,255,.8);padding:2px 8px;border-radius:10px;margin-left:4px;font-family:'Nunito',sans-serif;font-weight:700}
  .sidebar-nav{flex:1;padding:15px 12px;overflow-y:auto;}
  .nav-section{font-size:.68rem;font-weight:700;letter-spacing:1.5px;color:rgba(255,255,255,.35);padding:14px 8px 6px;text-transform:uppercase;}
  .sidebar-link{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;color:var(--sidebar-text);font-size:.88rem;font-weight:600;margin-bottom:3px;transition:all .2s;}
  .sidebar-link:hover,.sidebar-link.active{background:rgba(255,255,255,.1);color:white;}
  .sidebar-link.active{background:linear-gradient(135deg,rgba(168,85,247,.5),rgba(99,102,241,.4));color:white;}
  .sidebar-link i{width:18px;text-align:center;font-size:.9rem;}
  .sidebar-footer{padding:15px 12px;border-top:1px solid rgba(255,255,255,.1);}
  .sidebar-footer a{display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;color:rgba(255,255,255,.6);font-size:.85rem;transition:all .2s;}
  .sidebar-footer a:hover{color:white;background:rgba(255,255,255,.1);}

  /* MAIN */
  .admin-main{margin-left:240px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
  .admin-topnav{background:var(--card);padding:14px 28px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:50;box-shadow:var(--shadow);}
  .admin-topnav h2{font-family:'Baloo 2',cursive;font-size:1.1rem;font-weight:700;}
  .topnav-actions{display:flex;align-items:center;gap:12px;}
  .admin-content{padding:28px;flex:1;}
  .admin-title{font-family:'Baloo 2',cursive;font-size:1.7rem;font-weight:800;margin-bottom:4px;}
  .admin-topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;flex-wrap:wrap;gap:10px;}

  /* STATS */
  .stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:16px;margin-bottom:25px;}
  .stat-card{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:var(--shadow);text-align:center;transition:all .25s;text-decoration:none;color:var(--text);display:block;}
  .stat-card:hover{transform:translateY(-4px);box-shadow:0 8px 25px rgba(0,0,0,.1);}

  /* CARDS */
  .admin-card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:0;}
  .admin-card-header{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid var(--border);}
  .admin-card-header h3{font-family:'Baloo 2',cursive;font-size:1.05rem;font-weight:700;}

  /* TABLE */
  .admin-table{width:100%;border-collapse:collapse;font-size:.87rem;}
  .admin-table th{padding:10px 16px;background:var(--bg);font-size:.75rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:var(--text-muted);text-align:left;border-bottom:1px solid var(--border);}
  .admin-table td{padding:12px 16px;border-bottom:1px solid var(--border);vertical-align:middle;}
  .admin-table tr:last-child td{border-bottom:none;}
  .admin-table tr:hover td{background:var(--bg);}

  /* STATUS BADGES */
  .status-badge{padding:3px 11px;border-radius:20px;font-size:.75rem;font-weight:700;display:inline-block;}
  .status-pending{background:rgba(245,158,11,.15);color:#D97706;}
  .status-approved{background:rgba(16,185,129,.15);color:#059669;}
  .status-rejected{background:rgba(239,68,68,.15);color:#DC2626;}
  .status-available{background:rgba(16,185,129,.15);color:#059669;}
  .status-adopted{background:rgba(99,102,241,.15);color:#6366F1;}

  /* FORMS */
  .form-group{margin-bottom:16px;}
  .form-group label{display:block;font-weight:700;margin-bottom:5px;font-size:.85rem;color:var(--text);}
  .form-control{width:100%;padding:10px 14px;border:2px solid var(--border);border-radius:8px;font-family:'Nunito',sans-serif;font-size:.9rem;background:var(--card);color:var(--text);transition:all .2s;}
  .form-control:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(255,107,107,.15);}
  .btn{padding:8px 18px;border-radius:8px;font-weight:700;font-size:.83rem;cursor:pointer;border:none;transition:all .2s;display:inline-flex;align-items:center;gap:6px;font-family:'Nunito',sans-serif;}
  .btn-primary{background:linear-gradient(135deg,var(--primary),var(--pink));color:white;}
  .btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(255,107,107,.3);}
  .btn-outline{border:2px solid var(--primary);color:var(--primary);background:transparent;}
  .btn-outline:hover{background:var(--primary);color:white;}
  .btn-success{background:linear-gradient(135deg,var(--green),#059669);color:white;}
  .btn-danger{background:linear-gradient(135deg,#EF4444,#DC2626);color:white;}
  .btn-warning{background:linear-gradient(135deg,#F59E0B,#D97706);color:white;}
  .btn-sm{padding:5px 12px;font-size:.78rem;}
  .btn-secondary{background:linear-gradient(135deg,var(--secondary),#36B3AA);color:white;}
  .flash{padding:11px 18px;border-radius:8px;margin-bottom:15px;display:flex;align-items:center;gap:10px;font-weight:600;font-size:.88rem;}
  .flash-success{background:rgba(16,185,129,.12);color:#059669;border:1px solid rgba(16,185,129,.3);}
  .flash-error{background:rgba(239,68,68,.12);color:#DC2626;border:1px solid rgba(239,68,68,.3);}

  @media(max-width:900px){.admin-sidebar{width:200px;}.admin-main{margin-left:200px;}}
  @media(max-width:640px){.admin-sidebar{transform:translateX(-100%);}.admin-main{margin-left:0;}.stats-grid{grid-template-columns:repeat(2,1fr);}}
  </style>
</head>
<body>
<!-- SIDEBAR -->
<aside class="admin-sidebar">
  <div class="sidebar-logo">
    <a href="<?= SITE_URL ?>">🐾 PawHome <span>Admin</span></a>
  </div>
  <nav class="sidebar-nav">
    <?php $cp = basename($_SERVER['PHP_SELF']); ?>
    <div class="nav-section">Main</div>
    <a href="<?= SITE_URL ?>/admin/" class="sidebar-link <?= $cp=='index.php'?'active':'' ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>

    <div class="nav-section">Management</div>
    <a href="users.php" class="sidebar-link <?= $cp=='users.php'?'active':'' ?>"><i class="fas fa-users"></i> Users</a>
    <a href="pets.php" class="sidebar-link <?= $cp=='pets.php'?'active':'' ?>"><i class="fas fa-paw"></i> Pets</a>
    <a href="add-pet.php" class="sidebar-link <?= $cp=='add-pet.php'?'active':'' ?>"><i class="fas fa-plus-circle"></i> Add Pet</a>
    <a href="requests.php" class="sidebar-link <?= $cp=='requests.php'?'active':'' ?>"><i class="fas fa-file-alt"></i> Adoption Requests</a>

    <div class="nav-section">Content</div>
    <a href="blog.php" class="sidebar-link <?= $cp=='blog.php'?'active':'' ?>"><i class="fas fa-newspaper"></i> Blog Posts</a>
    <a href="stories.php" class="sidebar-link <?= $cp=='stories.php'?'active':'' ?>"><i class="fas fa-heart"></i> Stories</a>
    <a href="reviews.php" class="sidebar-link <?= $cp=='reviews.php'?'active':'' ?>"><i class="fas fa-star"></i> Reviews</a>
    <a href="faqs.php" class="sidebar-link <?= $cp=='faqs.php'?'active':'' ?>"><i class="fas fa-question-circle"></i> FAQs</a>

    <div class="nav-section">Communication</div>
    <a href="messages.php" class="sidebar-link <?= $cp=='messages.php'?'active':'' ?>"><i class="fas fa-envelope"></i> Messages</a>

    <div class="nav-section">Reports</div>
    <a href="reports.php" class="sidebar-link <?= $cp=='reports.php'?'active':'' ?>"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="logs.php" class="sidebar-link <?= $cp=='logs.php'?'active':'' ?>"><i class="fas fa-list-alt"></i> Activity Logs</a>
  </nav>
  <div class="sidebar-footer">
    <a href="<?= SITE_URL ?>"><i class="fas fa-home"></i> View Site</a>
    <a href="<?= SITE_URL ?>/logout.php" style="color:rgba(239,68,68,.8)"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>

<!-- TOP NAV -->
<div class="admin-main">
<div class="admin-topnav">
  <h2>Admin Panel</h2>
  <div class="topnav-actions">
    <div style="position:relative;" id="adminThemeWrap">
      <button onclick="toggleAdminThemePanel()" style="border:1px solid var(--border);background:var(--card);padding:7px 12px;border-radius:8px;cursor:pointer;color:var(--text-muted);display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:.82rem;font-weight:700" title="Theme">
        <i class="fas fa-palette"></i>
      </button>
      <div id="adminThemePanel" style="display:none;position:absolute;right:0;top:44px;background:var(--card);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.15);padding:14px;z-index:9999;min-width:210px;">
        <div style="font-size:.7rem;font-weight:800;color:var(--text-muted);letter-spacing:1px;margin-bottom:9px;text-transform:uppercase">🎨 Theme</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:10px;">
          <button onclick="setTheme('coral')" class="theme-opt" data-t="coral" style="padding:7px 5px;border-radius:8px;border:2px solid transparent;cursor:pointer;font-size:.75rem;font-weight:700;background:linear-gradient(135deg,#FF6B6B,#FF6FB7);color:white">🌺 Coral</button>
          <button onclick="setTheme('ocean')" class="theme-opt" data-t="ocean" style="padding:7px 5px;border-radius:8px;border:2px solid transparent;cursor:pointer;font-size:.75rem;font-weight:700;background:linear-gradient(135deg,#0EA5E9,#06B6D4);color:white">🌊 Ocean</button>
          <button onclick="setTheme('nature')" class="theme-opt" data-t="nature" style="padding:7px 5px;border-radius:8px;border:2px solid transparent;cursor:pointer;font-size:.75rem;font-weight:700;background:linear-gradient(135deg,#16A34A,#4ADE80);color:white">🌿 Nature</button>
          <button onclick="setTheme('cherry')" class="theme-opt" data-t="cherry" style="padding:7px 5px;border-radius:8px;border:2px solid transparent;cursor:pointer;font-size:.75rem;font-weight:700;background:linear-gradient(135deg,#EC4899,#F9A8D4);color:white">🌸 Cherry</button>
          <button onclick="setTheme('midnight')" class="theme-opt" data-t="midnight" style="padding:7px 5px;border-radius:8px;border:2px solid transparent;cursor:pointer;font-size:.75rem;font-weight:700;background:linear-gradient(135deg,#A855F7,#C084FC);color:white;grid-column:span 2">🌙 Midnight</button>
        </div>
        <div style="border-top:1px solid var(--border);padding-top:9px;display:flex;gap:6px;">
          <button onclick="setMode('light')" id="modeLight" style="flex:1;padding:6px;border-radius:7px;border:2px solid var(--border);cursor:pointer;font-size:.77rem;font-weight:700;background:var(--bg);color:var(--text)">☀️ Light</button>
          <button onclick="setMode('dark')" id="modeDark" style="flex:1;padding:6px;border-radius:7px;border:2px solid var(--border);cursor:pointer;font-size:.77rem;font-weight:700;background:var(--bg);color:var(--text)">🌑 Dark</button>
        </div>
      </div>
    </div>
    <div style="display:flex;align-items:center;gap:8px;">
      <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
      <span style="font-weight:700;font-size:.88rem"><?= htmlspecialchars($_SESSION['name']) ?></span>
    </div>
  </div>
</div>
<?php
if(isset($_SESSION['success'])){ echo '<div style="margin:15px 28px 0"><div class="flash flash-success"><i class="fas fa-check-circle"></i>'.htmlspecialchars($_SESSION['success']).'</div></div>'; unset($_SESSION['success']); }
if(isset($_SESSION['error'])){ echo '<div style="margin:15px 28px 0"><div class="flash flash-error"><i class="fas fa-times-circle"></i>'.htmlspecialchars($_SESSION['error']).'</div></div>'; unset($_SESSION['error']); }
?>
<script>
function setTheme(t){document.documentElement.setAttribute('data-theme',t);localStorage.setItem('ph-theme',t);updateThemeUI();}
function setMode(m){if(m==='dark'){document.documentElement.setAttribute('data-mode','dark');}else{document.documentElement.removeAttribute('data-mode');}localStorage.setItem('ph-mode',m);updateThemeUI();}
function toggleAdminThemePanel(){const p=document.getElementById('adminThemePanel');if(p)p.style.display=p.style.display==='none'?'block':'none';}
function updateThemeUI(){
  const t=localStorage.getItem('ph-theme')||'coral';
  const m=localStorage.getItem('ph-mode')||'dark';
  document.querySelectorAll('.theme-opt').forEach(b=>{
    const active=b.getAttribute('data-t')===t;
    b.style.outline=active?'3px solid white':'none';
    b.style.boxShadow=active?'0 0 0 3px rgba(0,0,0,0.25)':'none';
    b.style.transform=active?'scale(1.05)':'scale(1)';
  });
  const lBtn=document.getElementById('modeLight');
  const dBtn=document.getElementById('modeDark');
  if(lBtn&&dBtn){
    if(m==='dark'){dBtn.style.cssText='flex:1;padding:6px;border-radius:7px;border:2px solid #A855F7;cursor:pointer;font-size:.77rem;font-weight:700;background:#1E293B;color:#E2E8F0';lBtn.style.cssText='flex:1;padding:6px;border-radius:7px;border:2px solid var(--border);cursor:pointer;font-size:.77rem;font-weight:700;background:var(--bg);color:var(--text)';
    }else{lBtn.style.cssText='flex:1;padding:6px;border-radius:7px;border:2px solid var(--primary);cursor:pointer;font-size:.77rem;font-weight:700;background:#fff;color:#1E293B';dBtn.style.cssText='flex:1;padding:6px;border-radius:7px;border:2px solid var(--border);cursor:pointer;font-size:.77rem;font-weight:700;background:var(--bg);color:var(--text)';}
  }
}
(function(){
  const t=localStorage.getItem('ph-theme')||'coral';
  const m=localStorage.getItem('ph-mode')||'dark';
  document.documentElement.setAttribute('data-theme',t);
  if(m==='dark')document.documentElement.setAttribute('data-mode','dark');
  document.addEventListener('DOMContentLoaded',updateThemeUI);
})();
document.addEventListener('click',function(e){const w=document.getElementById('adminThemeWrap');if(w&&!w.contains(e.target)){const p=document.getElementById('adminThemePanel');if(p)p.style.display='none';}});
</script>
