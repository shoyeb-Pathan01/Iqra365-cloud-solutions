<?php
// ============================================================
// pages/blog-detail.php — Blog Article Detail
// ============================================================
require_once __DIR__ . '/../includes/db.php';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['slug'])) : '';
$post = null;

// Static fallback posts
$staticPosts = [
  'getting-started-microsoft-azure' => [
    'title'=>'Getting Started with Microsoft Azure: A Complete Guide',
    'category'=>'Azure','author'=>'Iqra365 Team','created_at'=>'2025-01-15 10:00:00',
    'excerpt'=>'Microsoft Azure is one of the most powerful cloud platforms available today.',
    'icon'=>'☁️',
    'content'=>'<p>Microsoft Azure offers over 200 products and cloud services. Whether you\'re building, running, or managing applications across multiple clouds, on-premises, or at the edge, Azure has the tools you need.</p>
    <h2>Why Choose Azure?</h2>
    <p>Azure provides unmatched hybrid capabilities, comprehensive developer tools, and the broadest compliance coverage of any cloud provider. With 60+ regions worldwide, Azure has more global presence than any competitor.</p>
    <h2>Key Azure Services for Businesses</h2>
    <ul><li><strong>Azure Virtual Machines</strong> — Scalable compute for any workload</li><li><strong>Azure App Service</strong> — PaaS hosting for web applications</li><li><strong>Azure SQL Database</strong> — Managed relational database service</li><li><strong>Azure Blob Storage</strong> — Object storage for unstructured data</li><li><strong>Azure Virtual Network</strong> — Isolated, private cloud networking</li></ul>
    <h2>Getting Started</h2>
    <p>Start with a free Azure account and explore the Azure Portal. Create your first resource group, deploy a virtual machine, and explore the Azure Marketplace. Microsoft Learn offers excellent free training at learn.microsoft.com.</p>
    <h2>Security Best Practices</h2>
    <p>From day one, enable Microsoft Defender for Cloud, configure Azure Security Center, implement just-in-time VM access, and enable Azure AD Multi-Factor Authentication for all accounts.</p>
    <p>Need help setting up your Azure environment? <a href="/iqra365/pages/contact.php" style="color:var(--brand-blue);">Contact Iqra365</a> for expert guidance.</p>'
  ],
  'microsoft-365-migration-best-practices' => [
    'title'=>'Microsoft 365 Migration: Best Practices for Businesses',
    'category'=>'Microsoft 365','author'=>'Iqra365 Team','created_at'=>'2025-01-22 10:00:00',
    'excerpt'=>'Migrating to Microsoft 365 can transform your business productivity.',
    'icon'=>'📧',
    'content'=>'<p>Microsoft 365 migration requires careful planning, particularly for organizations with existing on-premises Exchange or Office installations. Get it right and you\'ll have zero downtime. Get it wrong and you\'ll have chaos.</p>
    <h2>Pre-Migration Assessment</h2>
    <p>Before migrating, conduct a thorough audit: inventory all mailboxes and their sizes, identify shared mailboxes and resource accounts, map distribution lists, document custom email routing rules, and assess bandwidth for the migration period.</p>
    <h2>Migration Methods</h2>
    <ul><li><strong>Cutover Migration</strong> — Best for organizations under 150 mailboxes. All mailboxes migrate in one event.</li><li><strong>Staged Migration</strong> — Migrate in batches over weeks or months. Good for 150-1000 mailboxes.</li><li><strong>Hybrid Migration</strong> — Coexistence between on-premises and Exchange Online. Best for large enterprises.</li></ul>
    <h2>Post-Migration Steps</h2>
    <p>After migration: verify all mailboxes, update MX records, configure SPF/DKIM/DMARC, train users on new features, and decommission on-premises infrastructure.</p>'
  ],
  'zero-trust-security-cloud-infrastructure' => [
    'title'=>'Zero Trust Security: Protecting Your Cloud Infrastructure',
    'category'=>'Security','author'=>'Iqra365 Team','created_at'=>'2025-02-01 10:00:00',
    'icon'=>'🔒',
    'excerpt'=>'Zero Trust has become the gold standard for cloud security.',
    'content'=>'<p>Zero Trust is a security model built on the principle of "never trust, always verify." Every user, device, and network flow must be authenticated and authorized — regardless of where they are.</p>
    <h2>The Three Pillars of Zero Trust</h2>
    <ul><li><strong>Verify Explicitly</strong> — Always authenticate and authorize based on all available data points</li><li><strong>Use Least Privilege Access</strong> — Limit user access with just-in-time and just-enough-access</li><li><strong>Assume Breach</strong> — Minimize blast radius, segment access, verify end-to-end encryption</li></ul>
    <h2>Implementing Zero Trust with Microsoft</h2>
    <p>Microsoft provides a comprehensive Zero Trust framework through Entra ID (Azure AD), Microsoft Defender, Intune, and Sentinel. Key implementations include Conditional Access policies, Privileged Identity Management, and Microsoft Defender for Endpoint.</p>
    <h2>Step-by-Step Implementation</h2>
    <ol style="padding-left:20px;"><li style="margin-bottom:10px;">Deploy MFA for all users</li><li style="margin-bottom:10px;">Configure Conditional Access policies</li><li style="margin-bottom:10px;">Implement device compliance policies in Intune</li><li style="margin-bottom:10px;">Enable Microsoft Defender for Cloud</li><li style="margin-bottom:10px;">Deploy Microsoft Sentinel for SIEM/SOAR</li></ol>'
  ],
];

try {
  $db = getDB();
  $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug=? AND is_published=1");
  $stmt->execute([$slug]);
  $post = $stmt->fetch();
} catch (Exception $e) {}

if (!$post && isset($staticPosts[$slug])) {
  $post = $staticPosts[$slug];
}

if (!$post) {
  header("Location: /iqra365/pages/blog.php");
  exit;
}

$pageTitle = htmlspecialchars($post['title']) . ' — Iqra365 Blog';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" style="padding:130px 0 60px;">
  <div class="container" style="max-width:860px;">
    <div class="section-tag reveal"><?= htmlspecialchars($post['category']) ?></div>
    <h1 class="reveal" style="font-size:clamp(1.6rem,3.5vw,2.4rem);"><?= htmlspecialchars($post['title']) ?></h1>
    <div class="breadcrumb reveal" style="margin-top:24px;">
      <a href="/iqra365/">Home</a><span>›</span>
      <a href="/iqra365/pages/blog.php">Blog</a><span>›</span>
      <span style="color:rgba(255,255,255,0.7)"><?= htmlspecialchars($post['category']) ?></span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <div style="display:flex;align-items:center;gap:20px;margin-bottom:40px;padding-bottom:32px;border-bottom:1px solid var(--border-color);" class="reveal">
      <div style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:var(--text-muted);">
        ✍️ <?= htmlspecialchars($post['author']) ?>
      </div>
      <div style="width:4px;height:4px;background:var(--text-muted);border-radius:50%;"></div>
      <div style="font-size:0.875rem;color:var(--text-muted);">
        📅 <?= date('F j, Y', strtotime($post['created_at'])) ?>
      </div>
    </div>

    <!-- Article Content -->
    <div class="reveal" style="
      line-height:1.85;
      font-size:1.05rem;
      color:var(--text-secondary);
    ">
      <style>
        .blog-content h2 { font-size:1.5rem;font-weight:800;color:var(--text-primary);margin:40px 0 16px; }
        .blog-content h3 { font-size:1.2rem;font-weight:700;color:var(--text-primary);margin:32px 0 12px; }
        .blog-content p { margin-bottom:20px; }
        .blog-content ul,ol { padding-left:24px;margin-bottom:20px; }
        .blog-content li { margin-bottom:8px; }
        .blog-content strong { color:var(--text-primary); }
        .blog-content a { color:var(--brand-blue); }
        .blog-content a:hover { text-decoration:underline; }
      </style>
      <div class="blog-content">
        <?= $post['content'] ?? '' ?>
      </div>
    </div>

    <!-- CTA -->
    <div class="reveal" style="background:var(--bg-secondary);border:1px solid var(--border-color);border-radius:16px;padding:36px;margin-top:56px;text-align:center;">
      <h3 style="font-size:1.2rem;font-weight:800;margin-bottom:10px;">Need Help with Your Microsoft Cloud?</h3>
      <p style="color:var(--text-secondary);margin-bottom:24px;">Our experts are ready to help. Get a free consultation today.</p>
      <a href="/iqra365/pages/contact.php" class="btn btn-primary">Get Free Consultation</a>
    </div>

    <!-- Back to Blog -->
    <div style="margin-top:40px;" class="reveal">
      <a href="/iqra365/pages/blog.php" class="service-link">← Back to Blog</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
