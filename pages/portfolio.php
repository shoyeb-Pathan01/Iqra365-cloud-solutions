<?php
// ============================================================
// pages/portfolio.php — Portfolio / Case Studies
// ============================================================
$pageTitle = 'Portfolio & Case Studies — Iqra365 Cloud Solutions';
$pageDescription = 'Explore Iqra365 case studies across Microsoft Azure, Microsoft 365, Cloud Security and Web Development projects.';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container">
    <div class="section-tag reveal">📁 Our Work</div>
    <h1 class="reveal">Portfolio & Case Studies</h1>
    <p class="reveal">Real-world Microsoft cloud and security projects. Measurable results for real businesses.</p>
    <div class="breadcrumb reveal">
      <a href="/iqra365/">Home</a><span>›</span>
      <span style="color:rgba(255,255,255,0.7)">Portfolio</span>
    </div>
  </div>
</section>

<!-- Portfolio -->
<section class="section">
  <div class="container">
    <!-- Filters -->
    <div class="portfolio-filters reveal">
      <button class="filter-btn active" data-filter="all">All Projects</button>
      <button class="filter-btn" data-filter="azure">Microsoft Azure</button>
      <button class="filter-btn" data-filter="m365">Microsoft 365</button>
      <button class="filter-btn" data-filter="security">Cloud Security</button>
      <button class="filter-btn" data-filter="web">Web Development</button>
    </div>

    <!-- Grid -->
    <div class="portfolio-grid">
      <?php
      $projects = [
        [
          'icon'=>'☁️','category'=>'azure','tag'=>'Microsoft Azure',
          'title'=>'Azure Cloud Migration — 300-User Enterprise',
          'desc'=>'Complete lift-and-shift migration of on-premises infrastructure to Azure for a UK-based financial services firm. Delivered under budget with zero data loss.',
          'client'=>'Financial Services — UK','duration'=>'8 weeks','outcome'=>'40% cost reduction',
          'tech'=>['Azure VMs','VNet','Azure Backup','Azure Firewall']
        ],
        [
          'icon'=>'📧','category'=>'m365','tag'=>'Microsoft 365',
          'title'=>'Microsoft 365 Migration — 500 Mailboxes',
          'desc'=>'Full tenant migration from on-premises Exchange to Exchange Online with Teams and SharePoint deployment for an Australian healthcare provider.',
          'client'=>'Healthcare — Australia','duration'=>'6 weeks','outcome'=>'Zero downtime',
          'tech'=>['Exchange Online','Teams','SharePoint','Intune']
        ],
        [
          'icon'=>'🔒','category'=>'security','tag'=>'Cloud Security',
          'title'=>'Zero Trust Security Implementation',
          'desc'=>'End-to-end Zero Trust architecture implementation for a UAE-based technology company, including Entra ID hardening, Conditional Access, and Microsoft Sentinel deployment.',
          'client'=>'Technology — UAE','duration'=>'10 weeks','outcome'=>'100% MFA coverage',
          'tech'=>['Entra ID','Sentinel','Defender','Conditional Access']
        ],
        [
          'icon'=>'🆔','category'=>'security','tag'=>'Identity & Access',
          'title'=>'Entra ID SSO & MFA Rollout',
          'desc'=>'Complete identity overhaul for a Canadian retail group — SSO for 30+ applications, MFA for all users, and Privileged Identity Management deployment.',
          'client'=>'Retail — Canada','duration'=>'4 weeks','outcome'=>'30+ apps integrated',
          'tech'=>['Entra ID','PIM','MFA','SSO']
        ],
        [
          'icon'=>'💾','category'=>'azure','tag'=>'Backup & DR',
          'title'=>'Azure Site Recovery & Business Continuity',
          'desc'=>'Designed and implemented a comprehensive disaster recovery solution for a US-based law firm, achieving a 4-hour RTO and 1-hour RPO with automated failover.',
          'client'=>'Legal Services — USA','duration'=>'5 weeks','outcome'=>'4-hour RTO achieved',
          'tech'=>['Azure Site Recovery','Azure Backup','Azure Monitor','Automation']
        ],
        [
          'icon'=>'📊','category'=>'azure','tag'=>'Cost Optimization',
          'title'=>'Azure FinOps — 35% Cost Reduction',
          'desc'=>'Comprehensive Azure cost optimization engagement for an Australian tech startup — right-sizing, reserved instances, and automated shutdown schedules saved $4,200/month.',
          'client'=>'Technology — Australia','duration'=>'3 weeks','outcome'=>'$4,200/month saved',
          'tech'=>['Azure Cost Management','Advisor','Automation','Budgets']
        ],
        [
          'icon'=>'🌍','category'=>'web','tag'=>'Web Development',
          'title'=>'Corporate Website — Azure Hosting & M365 SSO',
          'desc'=>'Built and hosted a professional corporate website on Azure App Service with Microsoft Entra ID single sign-on for client portal access.',
          'client'=>'Professional Services — UK','duration'=>'6 weeks','outcome'=>'99.9% uptime',
          'tech'=>['Azure App Service','Entra ID SSO','Azure CDN','Azure DNS']
        ],
        [
          'icon'=>'🛡️','category'=>'security','tag'=>'Compliance',
          'title'=>'ISO 27001 Alignment & Security Hardening',
          'desc'=>'Comprehensive security hardening and ISO 27001 alignment project for a UAE financial institution — 12 critical vulnerabilities resolved, Secure Score improved by 42 points.',
          'client'=>'Finance — UAE','duration'=>'12 weeks','outcome'=>'+42 Secure Score points',
          'tech'=>['Defender for Cloud','Microsoft Purview','Policy','Compliance Manager']
        ],
      ];
      foreach ($projects as $i => $p):
      ?>
      <div class="portfolio-card reveal delay-<?= ($i % 3) + 1 ?>" data-category="<?= $p['category'] ?>">
        <div class="portfolio-card-img"><?= $p['icon'] ?></div>
        <div class="portfolio-card-body">
          <div class="portfolio-tag"><?= $p['tag'] ?></div>
          <h3><?= $p['title'] ?></h3>
          <p><?= $p['desc'] ?></p>
          <div class="portfolio-meta" style="margin-bottom:16px;">
            <div class="portfolio-meta-item">👤 <?= $p['client'] ?></div>
            <div class="portfolio-meta-item">⏱ <?= $p['duration'] ?></div>
            <div class="portfolio-meta-item">✅ <?= $p['outcome'] ?></div>
          </div>
          <div style="display:flex;flex-wrap:wrap;gap:6px;">
            <?php foreach ($p['tech'] as $t): ?>
              <span style="padding:3px 10px;background:rgba(0,120,212,0.1);border:1px solid rgba(0,120,212,0.2);border-radius:6px;font-size:0.75rem;color:var(--brand-blue);font-weight:600;"><?= $t ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Results Banner -->
    <div class="reveal" style="background:var(--gradient-hero);border-radius:24px;padding:56px;margin-top:80px;text-align:center;">
      <p style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.5);margin-bottom:12px;">Collective Results</p>
      <h2 style="color:white;font-size:2rem;font-weight:800;margin-bottom:40px;">Delivering Real Business Outcomes</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:24px;">
        <?php
        $metrics = [
          ['num'=>'150+','label'=>'Projects Completed'],
          ['num'=>'99.9%','label'=>'Average Uptime'],
          ['num'=>'35%','label'=>'Avg. Cost Reduction'],
          ['num'=>'$2M+','label'=>'Client Savings'],
          ['num'=>'0','label'=>'Data Breaches'],
          ['num'=>'5','label'=>'Countries'],
        ];
        foreach ($metrics as $m):
        ?>
        <div style="text-align:center;">
          <div style="font-size:2rem;font-weight:800;color:white;font-family:var(--font-mono);background:linear-gradient(135deg,#60b8ff,#00e5ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"><?= $m['num'] ?></div>
          <div style="font-size:0.8rem;color:rgba(255,255,255,0.5);margin-top:4px;"><?= $m['label'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <h2>Ready to Become Our Next Success Story?</h2>
      <p>Let's discuss your cloud challenge and build a solution that delivers real results.</p>
      <div class="cta-actions">
        <a href="/iqra365/pages/contact.php" class="btn btn-outline-white btn-lg">Start a Project</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
