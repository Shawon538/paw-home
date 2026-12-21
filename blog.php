<?php
$pageTitle = 'Pet Care Blog - PawHome';
require_once 'includes/header.php';
$posts = $conn->query("SELECT bp.*, u.name as author_name FROM blog_posts bp LEFT JOIN users u ON bp.author_id=u.id WHERE bp.is_published=1 ORDER BY bp.created_at DESC");
?>
<section style="padding:40px 0 20px;background:linear-gradient(135deg,rgba(255,107,107,.06),rgba(168,85,247,.06))">
  <div class="container">
    <div class="section-header">
      <h1>📰 Pet Care Blog</h1>
      <p>Tips, guides and stories to help you be the best pet parent</p>
      <div class="line"></div>
    </div>
  </div>
</section>
<section style="padding:30px 0 60px;">
  <div class="container">
    <?php if($posts->num_rows === 0): ?>
    <div style="text-align:center;padding:80px 20px;"><div style="font-size:4rem;margin-bottom:15px">📝</div><h2 style="font-family:'Baloo 2',cursive">No posts yet</h2></div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:28px;">
      <?php while($post = $posts->fetch_assoc()):
        $catColors = ['Pet Care'=>'#FF6B6B','Adoption Guide'=>'#A855F7','Health & Wellness'=>'#10B981','Training'=>'#FF8C42','default'=>'#6366F1'];
        $catColor = $catColors[$post['category']] ?? $catColors['default'];
      ?>
      <div class="card" style="overflow:hidden;animation:fadeUp .3s ease both">
        <div style="height:200px;background:linear-gradient(135deg,<?= $catColor ?>33,<?= $catColor ?>66);display:flex;align-items:center;justify-content:center;font-size:4rem;position:relative;">
          <?php
          $catEmojis = ['Pet Care'=>'🐾','Adoption Guide'=>'🏠','Health & Wellness'=>'💊','Training'=>'🎓'];
          echo $catEmojis[$post['category']] ?? '📝';
          ?>
          <?php if($post['category']): ?>
          <span style="position:absolute;top:12px;left:12px;background:<?= $catColor ?>;color:white;padding:3px 12px;border-radius:20px;font-size:.78rem;font-weight:700;font-family:'Nunito',sans-serif"><?= htmlspecialchars($post['category']) ?></span>
          <?php endif; ?>
        </div>
        <div style="padding:22px;">
          <h2 style="font-family:'Baloo 2',cursive;font-size:1.25rem;font-weight:700;margin-bottom:10px;line-height:1.3">
            <a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" style="color:var(--text);transition:color .2s" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text)'"><?= htmlspecialchars($post['title']) ?></a>
          </h2>
          <p style="color:var(--text-muted);font-size:.88rem;line-height:1.6;margin-bottom:15px"><?= htmlspecialchars(strip_tags(substr($post['content'], 0, 120))) ?>...</p>
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:.8rem;color:var(--text-muted)"><i class="fas fa-user" style="color:var(--primary)"></i> <?= htmlspecialchars($post['author_name'] ?? 'PawHome Team') ?> · <i class="fas fa-eye"></i> <?= $post['views'] ?></div>
            <a href="blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="btn btn-primary btn-sm">Read More <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<style>@keyframes fadeUp{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:translateY(0)}}</style>
<?php require_once 'includes/footer.php'; ?>
