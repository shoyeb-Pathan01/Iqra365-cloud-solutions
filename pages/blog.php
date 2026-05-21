<?php
// ============================================================
// pages/blog.php — Blog Page
// ============================================================
$pageTitle = 'Blog — Iqra365 Cloud Solutions';
$pageDescription = 'Microsoft Azure, Microsoft 365, and Cloud Security insights from the Iqra365 team.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

// Fetch blog posts from DB, fallback to static if DB unavailable
$posts = [];
try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM blog_posts WHERE is_published=1 ORDER BY created_at DESC");
    $posts = $stmt->fetchAll();
} catch (Exception $e) {
    // Fallback static posts
    $posts = [
        ['id'=>1,'title'=>'Getting Started with Microsoft Azure: A Complete Guide','slug'=>'getting-started-microsoft-azure','excerpt'=>'Microsoft Azure is one of the most powerful cloud platforms available. Learn how to set up your first Azure environment securely.','category'=>'Azure','author'=>'Iqra365 Team','created_at'=>'2025-01-15 10:00:00','icon'=>'☁️'],
        ['id'=>2,'title'=>'Microsoft 365 Migration: Best Practices for Businesses','slug'=>'microsoft-365-migration-best-practices','excerpt'=>'Migrating to Microsoft 365 can transform your business productivity. Here are the proven strategies for seamless, zero-downtime migration.','category'=>'Microsoft 365','author'=>'Iqra365 Team','created_at'=>'2025-01-22 10:00:00','icon'=>'📧'],
        ['id'=>3,'title'=>'Zero Trust Security: Protecting Your Cloud Infrastructure','slug'=>'zero-trust-security-cloud-infrastructure','excerpt'=>'Zero Trust has become the gold standard for cloud security. Learn how Microsoft Entra ID and Azure Defender can protect your organization.','category'=>'Security','author'=>'Iqra365 Team','created_at'=>'2025-02-01 10:00:00','icon'=>'🔒'],
        ['id'=>4,'title'=>'Azure Cost Optimization: 10 Strategies That Save Real Money','slug'=>'azure-cost-optimization-strategies','excerpt'=>'Cloud bills spiraling? Discover the top 10 Azure cost optimization techniques our experts use to reduce client bills by 30-40%.','category'=>'Azure','author'=>'Iqra365 Team','created_at'=>'2025-02-10 10:00:00','icon'=>'📊'],
        ['id'=>5,'title'=>'Microsoft Entra ID vs. Legacy Azure AD: What Changed?','slug'=>'microsoft-entra-id-vs-azure-ad','excerpt'=>'Microsoft rebranded Azure Active Directory to Entra ID. Here\'s what actually changed, what stayed the same, and what it means for your organization.','category'=>'Identity','author'=>'Iqra365 Team','created_at'=>'2025-02-18 10:00:00','icon'=>'🆔'],
        ['id'=>6,'title'=>'Business Continuity Planning with Azure Site Recovery','slug'=>'business-continuity-azure-site-recovery','excerpt'=>'Disasters happen. Is your business ready? Learn how to implement a robust DR strategy using Azure Site Recovery and Azure Backup.','category'=>'Azure','author'=>'Iqra365 Team','created_at'=>'2025-03-01 10:00:00','icon'=>'💾'],
    ];
}

$icons = ['Azure'=>'☁️','Microsoft 365'=>'📧','Security'=>'🔒','Identity'=>'🆔','General'=>'📝'];
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container">
    <div class="section-tag reveal">📝 Insights</div>
    <h1 class="reveal">Cloud & Security Blog</h1>
    <p class="reveal">Expert insights on Microsoft Azure, Microsoft 365, and enterprise cloud security.</p>
    <div class="breadcrumb reveal">
      <a href="/iqra365/">Home</a><span>›</span>
      <span style="color:rgba(255,255,255,0.7)">Blog</span>
    </div>
  </div>
</section>

<!-- Blog Posts -->
<section class="section">
  <div class="container">
    <div class="blog-grid">
      <?php foreach ($posts as $i => $post):
        $icon = $icons[$post['category']] ?? '📝';
        $date = date('M j, Y', strtotime($post['created_at']));
      ?>
      <article class="blog-card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="blog-card-img" style="font-size:3.5rem;"><?= $icon ?></div>
        <div class="blog-card-body">
          <div class="blog-category"><?= htmlspecialchars($post['category']) ?></div>
          <h3><?= htmlspecialchars($post['title']) ?></h3>
          <p><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
          <div class="blog-meta">
            <span>✍️ <?= htmlspecialchars($post['author']) ?></span>
            <span>📅 <?= $date ?></span>
          </div>
          <a href="/iqra365/pages/blog-detail.php?slug=<?= urlencode($post['slug']) ?>" class="service-link" style="margin-top:16px;display:inline-flex;">Read Article →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Newsletter CTA -->
    <div class="reveal" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:20px;padding:48px;margin-top:80px;text-align:center;">
      <div style="font-size:2rem;margin-bottom:16px;">📬</div>
      <h3 style="font-size:1.4rem;font-weight:800;margin-bottom:12px;">Get Cloud Insights in Your Inbox</h3>
      <p style="color:var(--text-secondary);margin-bottom:28px;max-width:440px;margin-left:auto;margin-right:auto;">Join 500+ IT professionals who get our weekly Microsoft cloud and security insights.</p>
      <form class="newsletter-form" style="max-width:440px;margin:0 auto;">
        <input type="email" placeholder="Your work email" required>
        <button type="submit">Subscribe →</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
