<?php
require_once 'includes/config.php';
$slug = sanitize($_GET['slug'] ?? '');
$post = $conn->query("SELECT bp.*, u.name as author_name FROM blog_posts bp LEFT JOIN users u ON bp.author_id=u.id WHERE bp.slug='$slug' AND bp.is_published=1")->fetch_assoc();
if(!$post) { $_SESSION['error']='Post not found.'; redirect(SITE_URL.'/blog.php'); }
$conn->query("UPDATE blog_posts SET views=views+1 WHERE slug='$slug'");
$pageTitle = htmlspecialchars($post['title']).' - PawHome Blog';
$recent = $conn->query("SELECT * FROM blog_posts WHERE is_published=1 AND slug!='$slug' ORDER BY created_at DESC LIMIT 4");
require_once 'includes/header.php';
?>
<section style="padding:40px 0 60px;">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 300px;gap:35px;align-items:start;">
      <div>
        <div style="margin-bottom:20px;font-size:.9rem;color:var(--text-muted)">
          <a href="<?= SITE_URL ?>" style="color:var(--primary)">Home</a> › <a href="blog.php" style="color:var(--primary)">Blog</a> › <?= htmlspecialchars($post['title']) ?>
        </div>
        <?php if($post['category']): ?>
        <span style="background:linear-gradient(135deg,var(--primary),var(--purple));color:white;padding:4px 14px;border-radius:20px;font-size:.8rem;font-weight:700;display:inline-block;margin-bottom:15px"><?= htmlspecialchars($post['category']) ?></span>
        <?php endif; ?>
        <h1 style="font-family:'Baloo 2',cursive;font-size:2.2rem;font-weight:800;line-height:1.2;margin-bottom:15px"><?= htmlspecialchars($post['title']) ?></h1>
        <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:25px;padding-bottom:20px;border-bottom:1px solid var(--border);">
          <span style="font-size:.87rem;color:var(--text-muted)"><i class="fas fa-user" style="color:var(--primary)"></i> <?= htmlspecialchars($post['author_name'] ?? 'PawHome Team') ?></span>
          <span style="font-size:.87rem;color:var(--text-muted)"><i class="fas fa-calendar" style="color:var(--secondary)"></i> <?= date('F j, Y', strtotime($post['created_at'])) ?></span>
          <span style="font-size:.87rem;color:var(--text-muted)"><i class="fas fa-eye" style="color:var(--purple)"></i> <?= $post['views'] ?> views</span>
        </div>
        <div style="font-size:1rem;line-height:1.9;color:var(--text)" class="blog-content">
          <?= $post['content'] ?>
        </div>
      </div>
      <!-- Sidebar -->
      <div>
        <div class="card" style="padding:22px;margin-bottom:20px;">
          <h3 style="font-family:'Baloo 2',cursive;margin-bottom:15px">📰 Recent Posts</h3>
          <div style="display:flex;flex-direction:column;gap:14px;">
            <?php while($rp = $recent->fetch_assoc()): ?>
            <a href="blog-post.php?slug=<?= urlencode($rp['slug']) ?>" style="display:block;color:var(--text);text-decoration:none;">
              <div style="font-weight:600;font-size:.88rem;margin-bottom:3px;transition:color .2s" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text)'"><?= htmlspecialchars($rp['title']) ?></div>
              <div style="font-size:.78rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $rp['created_at'] ?>"><?= timeAgo($rp['created_at']) ?></span></div>
            </a>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="card" style="padding:22px;background:linear-gradient(135deg,rgba(255,107,107,.08),rgba(168,85,247,.08))">
          <h3 style="font-family:'Baloo 2',cursive;margin-bottom:12px">🐾 Ready to Adopt?</h3>
          <p style="color:var(--text-muted);font-size:.88rem;margin-bottom:15px">Browse our pets and find your perfect companion!</p>
          <a href="pets.php" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fas fa-paw"></i> Browse Pets</a>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
.blog-content h2,.blog-content h3{font-family:'Baloo 2',cursive;margin:25px 0 10px;color:var(--text)}
.blog-content p{margin-bottom:15px}
.blog-content strong{color:var(--text)}
.blog-content ul,.blog-content ol{padding-left:22px;margin-bottom:15px}
.blog-content li{margin-bottom:6px;color:var(--text-muted)}
@media(max-width:768px){.container > div[style*="grid-template-columns:1fr 300px"]{grid-template-columns:1fr!important}}
</style>
<?php require_once 'includes/footer.php'; ?>
