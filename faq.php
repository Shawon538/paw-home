<?php
$pageTitle = 'FAQ - PawHome';
require_once 'includes/header.php';
$faqs = $conn->query("SELECT * FROM faqs ORDER BY sort_order ASC");
$cats = [];
while($f = $faqs->fetch_assoc()) $cats[$f['category']][] = $f;
?>
<section style="padding:40px 0 20px;background:linear-gradient(135deg,rgba(255,107,107,.06),rgba(78,205,196,.06))">
  <div class="container">
    <div class="section-header">
      <h1>❓ Frequently Asked Questions</h1>
      <p>Everything you need to know about pet adoption with PawHome</p>
      <div class="line"></div>
    </div>
  </div>
</section>
<section style="padding:30px 0 60px;">
  <div class="container" style="max-width:800px;">
    <?php foreach($cats as $cat => $items): ?>
    <div style="margin-bottom:35px;">
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.4rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
        <span style="width:35px;height:35px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:8px;display:inline-flex;align-items:center;justify-content:center;color:white;font-size:.9rem"><i class="fas fa-tag"></i></span>
        <?= htmlspecialchars($cat) ?>
      </h2>
      <div style="display:flex;flex-direction:column;gap:10px;">
        <?php foreach($items as $i => $faq): ?>
        <div class="card" style="overflow:hidden;">
          <button onclick="toggleFaq(this)" style="width:100%;padding:18px 22px;background:none;border:none;text-align:left;font-family:'Nunito',sans-serif;font-size:.95rem;font-weight:700;color:var(--text);cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:15px;">
            <span><?= htmlspecialchars($faq['question']) ?></span>
            <i class="fas fa-chevron-down" style="color:var(--primary);transition:transform .3s;flex-shrink:0"></i>
          </button>
          <div class="faq-answer" style="display:none;padding:0 22px 18px;color:var(--text-muted);font-size:.9rem;line-height:1.7;border-top:1px solid var(--border);padding-top:14px;margin-top:0">
            <?= htmlspecialchars($faq['answer']) ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <!-- Contact CTA -->
    <div class="card" style="padding:30px;text-align:center;background:linear-gradient(135deg,rgba(255,107,107,.08),rgba(168,85,247,.08))">
      <div style="font-size:2.5rem;margin-bottom:12px">💬</div>
      <h3 style="font-family:'Baloo 2',cursive;font-size:1.3rem;margin-bottom:8px">Still have questions?</h3>
      <p style="color:var(--text-muted);margin-bottom:20px;font-size:.9rem">Our team is here to help you through the adoption process.</p>
      <a href="messages.php" class="btn btn-primary"><i class="fas fa-envelope"></i> Contact Us</a>
    </div>
  </div>
</section>
<script>
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    const isOpen = answer.style.display !== 'none';
    answer.style.display = isOpen ? 'none' : 'block';
    icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>
<?php require_once 'includes/footer.php'; ?>
