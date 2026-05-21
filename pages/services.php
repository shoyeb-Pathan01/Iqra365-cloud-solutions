<?php
// ============================================================
// pages/services.php — Services Page
// ============================================================
$pageTitle = 'Services — Iqra365 Cloud Solutions';
$pageDescription = 'Comprehensive Microsoft Azure, Microsoft 365, Cloud Security, Identity Management, Backup & DR, and Web Development services.';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container">
    <div class="section-tag reveal" style="margin-bottom:16px;">⚡ What We Offer</div>
    <h1 class="reveal">Our Cloud & Security Services</h1>
    <p class="reveal">Microsoft Cloud solutions designed for international businesses — secure, scalable, and built to last.</p>
    <div class="breadcrumb reveal">
      <a href="/iqra365/">Home</a>
      <span>›</span>
      <span style="color:rgba(255,255,255,0.7)">Services</span>
    </div>
  </div>
</section>

<!-- Services Detailed -->
<section class="section">
  <div class="container">
    <?php
    $services = [
      [
        'icon'=>'☁️','id'=>'azure',
        'title'=>'Microsoft Azure Cloud Services',
        'intro'=>'Build, deploy, and manage powerful cloud infrastructure on Microsoft Azure — the world\'s leading enterprise cloud platform. We design scalable, resilient Azure environments tailored to your exact business requirements.',
        'features'=>['Azure Virtual Machines & Scale Sets','Virtual Networks, NSG & Firewalls','Azure App Service & Container Apps','Azure Functions & Logic Apps','SQL Database, Cosmos DB & Storage','Azure DevOps & CI/CD Pipelines','Azure AD Domain Services','Load Balancers & Traffic Manager'],
        'badge'=>'Most Popular'
      ],
      [
        'icon'=>'📧','id'=>'m365',
        'title'=>'Microsoft 365 Setup & Migration',
        'intro'=>'Migrate your organization to Microsoft 365 with zero downtime and full data integrity. We plan, execute, and support every step of your M365 journey — from initial assessment to post-migration optimization.',
        'features'=>['Tenant setup & configuration','Email migration (IMAP, Hybrid, Cutover)','Exchange Online administration','Microsoft Teams deployment & governance','SharePoint Online & OneDrive setup','Microsoft Intune device management','License optimization & management','User training & adoption support'],
        'badge'=>null
      ],
      [
        'icon'=>'🔒','id'=>'security',
        'title'=>'Cloud Security & Compliance',
        'intro'=>'Protect your cloud environment with enterprise-grade Microsoft security solutions. We implement Zero Trust architecture, advanced threat protection, and compliance frameworks to keep your data safe.',
        'features'=>['Microsoft Defender for Cloud','Microsoft Sentinel (SIEM/SOAR)','Security posture assessment & hardening','Data Loss Prevention (DLP) policies','Compliance Manager & Purview','Microsoft 365 Defender suite','Endpoint security with Defender for Endpoint','Security alerts & incident response'],
        'badge'=>'Critical'
      ],
      [
        'icon'=>'🆔','id'=>'iam',
        'title'=>'Identity & Access Management',
        'intro'=>'Secure every identity in your organization with Microsoft Entra ID (formerly Azure Active Directory). We implement robust IAM solutions that balance security with user productivity.',
        'features'=>['Microsoft Entra ID (Azure AD) setup','Single Sign-On (SSO) configuration','Multi-Factor Authentication (MFA)','Conditional Access policies','Privileged Identity Management (PIM)','B2B & B2C collaboration','Password protection & SSPR','Identity governance & access reviews'],
        'badge'=>null
      ],
      [
        'icon'=>'💾','id'=>'backup',
        'title'=>'Backup, Disaster Recovery & Business Continuity',
        'intro'=>'Ensure your business can survive any disaster with robust backup and DR solutions. We design and implement comprehensive BCDR plans using Azure native capabilities.',
        'features'=>['Azure Backup for VMs & databases','Azure Site Recovery (ASR)','RTO/RPO planning & testing','Cross-region replication','SQL Database automated backups','File & folder-level recovery','DR runbook documentation','Regular DR drills & testing'],
        'badge'=>null
      ],
      [
        'icon'=>'📊','id'=>'monitoring',
        'title'=>'Monitoring, Optimization & Cost Management',
        'intro'=>'Maximize your cloud ROI with intelligent monitoring, performance optimization, and FinOps practices. We help you eliminate waste and ensure your Azure environment runs at peak efficiency.',
        'features'=>['Azure Monitor & Log Analytics','Application Insights setup','Cost analysis & budgeting (Azure Cost Management)','Reserved Instances & Savings Plans','Right-sizing recommendations','Azure Advisor implementation','Custom dashboards & alerting','Monthly optimization reports'],
        'badge'=>null
      ],
      [
        'icon'=>'🛡️','id'=>'compliance',
        'title'=>'Security Hardening & Compliance Guidance',
        'intro'=>'Meet regulatory requirements and industry standards with our comprehensive compliance and security hardening services. We help you achieve and maintain compliance with confidence.',
        'features'=>['CIS Benchmark implementation','ISO 27001 alignment guidance','GDPR / HIPAA compliance advisory','Microsoft Secure Score improvement','Network security hardening','Infrastructure hardening assessments','Policy & procedure development','Compliance reporting & documentation'],
        'badge'=>null
      ],
      [
        'icon'=>'🌍','id'=>'web',
        'title'=>'Web Development Solutions',
        'intro'=>'Through our trusted collaboration partners, we offer professional web development services — from corporate websites to web applications — all integrated with Microsoft cloud services.',
        'features'=>['Corporate website development','Web application development','Azure App Service hosting','Microsoft SSO integration','SharePoint portal development','Power Apps & Power Automate','REST API development & integration','Azure CDN & performance optimization'],
        'badge'=>'Partner Service'
      ],
    ];
    foreach ($services as $i => $s):
    ?>
    <div id="<?= $s['id'] ?>" style="margin-bottom:80px;" class="reveal">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;<?= $i % 2 === 1 ? 'direction:rtl;' : '' ?>">
        <div style="<?= $i % 2 === 1 ? 'direction:ltr;' : '' ?>">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
            <div class="service-icon" style="margin-bottom:0;"><?= $s['icon'] ?></div>
            <?php if ($s['badge']): ?>
              <span class="badge badge-blue"><?= $s['badge'] ?></span>
            <?php endif; ?>
          </div>
          <h2 style="font-size:1.8rem;font-weight:800;margin-bottom:16px;line-height:1.3;"><?= $s['title'] ?></h2>
          <p style="color:var(--text-secondary);line-height:1.75;margin-bottom:28px;"><?= $s['intro'] ?></p>
          <a href="/iqra365/pages/contact.php?service=<?= urlencode($s['title']) ?>" class="btn btn-primary">Request Quote →</a>
        </div>
        <div style="<?= $i % 2 === 1 ? 'direction:ltr;' : '' ?>">
          <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:32px;">
            <p style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:var(--brand-blue);margin-bottom:20px;">What's Included</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <?php foreach ($s['features'] as $f): ?>
                <div class="service-feature"><?= $f ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      <?php if ($i < count($services) - 1): ?>
        <hr style="border:none;border-top:1px solid var(--border-color);margin-top:80px;">
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <h2>Not Sure Which Service You Need?</h2>
      <p>Talk to our cloud experts. We'll assess your environment and recommend the right solution.</p>
      <div class="cta-actions">
        <a href="/iqra365/pages/contact.php" class="btn btn-outline-white btn-lg">📞 Free Consultation</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
