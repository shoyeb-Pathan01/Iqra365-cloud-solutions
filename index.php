<?php
// ============================================================
// index.php — Home Page
// ============================================================
$pageTitle = 'Iqra365 Cloud Solutions — Secure Cloud. Smarter Business.';
$pageDescription = 'Microsoft Azure, Microsoft 365, Cloud Security & Identity Management solutions for international businesses. Trusted IT partner for the US, UK, Australia, Canada & UAE.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ── Hero Section ── -->
<section class="hero">
  <div class="hero-bg-grid"></div>
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="hero-container">
    <div class="hero-content">
      <div class="hero-badge">
        <span class="dot"></span>
        Microsoft Cloud Partner
      </div>
      <h1 class="hero-title">
        Secure Cloud.<br>
        <span class="highlight">Smarter Business.</span>
      </h1>
      <p class="hero-subtitle">
        Microsoft Azure, Microsoft 365 & Cloud Security solutions engineered for growing businesses. We transform your infrastructure — securely, efficiently, and at scale.
      </p>
      <div class="hero-actions">
        <a href="pages/contact.php" class="btn btn-primary btn-lg">
          🚀 Get Free Consultation
        </a>
        <a href="pages/services.php" class="btn btn-outline-white btn-lg">
          View Services →
        </a>
      </div>
      <div class="hero-stats">
        <div>
          <div class="hero-stat-num" data-count="150" data-suffix="+">0+</div>
          <div class="hero-stat-label">Projects Delivered</div>
        </div>
        <div>
          <div class="hero-stat-num" data-count="99" data-suffix=".9%">0%</div>
          <div class="hero-stat-label">Uptime SLA</div>
        </div>
        <div>
          <div class="hero-stat-num" data-count="40" data-suffix="+">0+</div>
          <div class="hero-stat-label">Happy Clients</div>
        </div>
        <div>
          <div class="hero-stat-num" data-count="5" data-suffix="">0</div>
          <div class="hero-stat-label">Countries Served</div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-card-stack">
        <div class="hero-floating-badge badge-1">
          ✅ Azure Certified Expert
        </div>
        <div class="hero-main-card">
          <div class="hero-card-title">🌐 Our Cloud Services</div>
          <div>
            <div class="service-pill"><span class="icon">☁️</span> Microsoft Azure</div>
            <div class="service-pill"><span class="icon">📧</span> Microsoft 365</div>
            <div class="service-pill"><span class="icon">🔒</span> Cloud Security</div>
            <div class="service-pill"><span class="icon">🆔</span> Entra ID / Azure AD</div>
            <div class="service-pill"><span class="icon">💾</span> Backup & DR</div>
            <div class="service-pill"><span class="icon">📊</span> Cost Optimization</div>
            <div class="service-pill"><span class="icon">🛡️</span> Compliance</div>
            <div class="service-pill"><span class="icon">🌍</span> Web Development</div>
          </div>
        </div>
        <div class="hero-floating-badge badge-2">
          🌍 US · UK · AU · CA · UAE
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Services Overview ── -->
<section class="section" id="services">
  <div class="container">
    <div class="section-header">
      <div class="section-tag reveal">⚡ Core Services</div>
      <h2 class="section-title reveal">Everything You Need for <span>Cloud Success</span></h2>
      <p class="section-subtitle reveal">From Azure infrastructure to Microsoft 365 deployments and advanced cybersecurity — we handle it all.</p>
    </div>
    <div class="services-grid">
      <?php
      $services = [
        ['icon'=>'☁️','title'=>'Microsoft Azure Cloud','desc'=>'Design, deploy & manage scalable Azure infrastructure tailored to your business needs.','features'=>['Virtual Machines & VNets','Azure App Services & Functions','Storage & Database solutions'],'link'=>'pages/services.php'],
        ['icon'=>'📧','title'=>'Microsoft 365 Setup & Migration','desc'=>'Seamless M365 migrations and ongoing management for maximum productivity.','features'=>['Zero-downtime migration','Exchange Online & Teams','SharePoint & OneDrive'],'link'=>'pages/services.php'],
        ['icon'=>'🔒','title'=>'Cloud Security Services','desc'=>'Enterprise-grade security solutions to protect your cloud assets and data.','features'=>['Microsoft Defender for Cloud','Security posture management','Threat detection & response'],'link'=>'pages/services.php'],
        ['icon'=>'🆔','title'=>'Identity & Access Management','desc'=>'Secure identity with Microsoft Entra ID (Azure AD) and conditional access.','features'=>['Single Sign-On (SSO)','Multi-Factor Authentication','Privileged Identity Management'],'link'=>'pages/services.php'],
        ['icon'=>'💾','title'=>'Backup & Disaster Recovery','desc'=>'Business continuity solutions ensuring your data is always protected and recoverable.','features'=>['Azure Backup & Site Recovery','RTO/RPO planning','Automated failover'],'link'=>'pages/services.php'],
        ['icon'=>'📊','title'=>'Monitoring & Cost Optimization','desc'=>'Proactive monitoring and intelligent cost management to maximize your cloud ROI.','features'=>['Azure Monitor & Log Analytics','Cost analysis & budgeting','Performance optimization'],'link'=>'pages/services.php'],
      ];
      foreach ($services as $i => $s):
      ?>
      <div class="service-card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="service-icon"><?= $s['icon'] ?></div>
        <h3><?= $s['title'] ?></h3>
        <p><?= $s['desc'] ?></p>
        <div class="service-features">
          <?php foreach ($s['features'] as $f): ?>
            <div class="service-feature"><?= $f ?></div>
          <?php endforeach; ?>
        </div>
        <a href="<?= $s['link'] ?>" class="service-link">Learn More →</a>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px;" class="reveal">
      <a href="pages/services.php" class="btn btn-primary btn-lg">View All Services</a>
    </div>
  </div>
</section>

<!-- ── Why Choose Us ── -->
<section class="section" style="background:var(--bg-secondary);" id="why-us">
  <div class="container">
    <div class="why-us-grid">
      <div>
        <div class="section-tag reveal-left">🏆 Why Iqra365</div>
        <h2 class="section-title reveal-left" style="text-align:left;margin-bottom:24px;">Your Trusted <span>Microsoft Cloud Partner</span></h2>
        <p style="color:var(--text-secondary);margin-bottom:40px;line-height:1.75;" class="reveal-left">We combine deep Microsoft expertise with a client-first approach to deliver cloud solutions that scale with your business and keep you secure.</p>
        <div class="why-us-features">
          <?php
          $features = [
            ['icon'=>'🎯','title'=>'Microsoft-Certified Expertise','desc'=>'Deep specialization in the Microsoft ecosystem — Azure, M365, Entra ID, Defender & more.'],
            ['icon'=>'⚡','title'=>'Fast & Agile Delivery','desc'=>'Rapid deployment with minimal disruption. Most projects go live in days, not months.'],
            ['icon'=>'🌍','title'=>'International Experience','desc'=>'Proven track record serving clients across US, UK, Australia, Canada & UAE.'],
            ['icon'=>'🔐','title'=>'Security-First Approach','desc'=>'Every solution is built with security, compliance and Zero Trust principles at its core.'],
          ];
          foreach ($features as $i => $f):
          ?>
          <div class="why-feature reveal-left delay-<?= $i + 1 ?>">
            <div class="why-feature-icon"><?= $f['icon'] ?></div>
            <div>
              <h4><?= $f['title'] ?></h4>
              <p><?= $f['desc'] ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="why-us-visual reveal-right">
        <div class="why-us-card">
          <h3 style="color:white;font-size:1.2rem;font-weight:700;margin-bottom:8px;position:relative;z-index:1;">Performance That Speaks</h3>
          <p style="color:rgba(255,255,255,0.6);font-size:0.875rem;margin-bottom:28px;position:relative;z-index:1;">Numbers our clients trust.</p>
          <div class="why-us-stats">
            <div class="why-stat">
              <div class="why-stat-num" data-count="150" data-suffix="+">0+</div>
              <div class="why-stat-label">Projects Completed</div>
            </div>
            <div class="why-stat">
              <div class="why-stat-num" data-count="99" data-suffix="%">0%</div>
              <div class="why-stat-label">Client Satisfaction</div>
            </div>
            <div class="why-stat">
              <div class="why-stat-num" data-count="40" data-suffix="+">0+</div>
              <div class="why-stat-label">Active Clients</div>
            </div>
            <div class="why-stat">
              <div class="why-stat-num" data-count="5" data-suffix="">0</div>
              <div class="why-stat-label">Countries</div>
            </div>
          </div>
          <div style="margin-top:24px;padding-top:24px;border-top:1px solid rgba(255,255,255,0.1);position:relative;z-index:1;">
            <p style="color:rgba(255,255,255,0.7);font-size:0.875rem;margin-bottom:16px;">🤝 Technology Partners</p>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
              <?php foreach (['Microsoft','Azure','M365','Entra ID','Defender','Intune'] as $p): ?>
                <span style="padding:5px 12px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:6px;font-size:0.75rem;color:rgba(255,255,255,0.7);font-weight:600;"><?= $p ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Tech Stack ── -->
<section class="section tech-stack">
  <div class="container">
    <div class="section-header">
      <div class="section-tag reveal">🔧 Technology Stack</div>
      <h2 class="section-title reveal">Powered by <span>Industry-Leading</span> Technology</h2>
    </div>
    <div class="tech-logos">
      <?php
      $tech = [
        ['icon'=>'🔵','name'=>'Microsoft Azure'],
        ['icon'=>'📦','name'=>'Microsoft 365'],
        ['icon'=>'🆔','name'=>'Entra ID'],
        ['icon'=>'🛡️','name'=>'MS Defender'],
        ['icon'=>'💻','name'=>'Intune'],
        ['icon'=>'📊','name'=>'Power BI'],
        ['icon'=>'🏢','name'=>'SharePoint'],
        ['icon'=>'💬','name'=>'Teams'],
        ['icon'=>'🔐','name'=>'Sentinel'],
        ['icon'=>'💾','name'=>'Azure Backup'],
      ];
      foreach ($tech as $i => $t):
      ?>
      <div class="tech-logo-item reveal delay-<?= ($i % 5) + 1 ?>">
        <div class="logo-icon"><?= $t['icon'] ?></div>
        <div class="logo-name"><?= $t['name'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Testimonials ── -->
<section class="section" id="testimonials">
  <div class="container">
    <div class="section-header">
      <div class="section-tag reveal">💬 Client Testimonials</div>
      <h2 class="section-title reveal">Trusted by Businesses <span>Worldwide</span></h2>
      <p class="section-subtitle reveal">Real feedback from our international clients.</p>
    </div>
    <div class="testimonials-grid">
      <?php
      $testimonials = [
        ['initials'=>'JM','name'=>'James Mitchell','role'=>'CTO — TechBridge UK','rating'=>5,'text'=>'"Iqra365 transformed our entire IT infrastructure with flawless Azure migration. Professional, responsive, and truly expert. Our productivity has increased dramatically since moving to M365."'],
        ['initials'=>'SR','name'=>'Sarah Roberts','role'=>'IT Manager — NovaCorp Australia','rating'=>5,'text'=>'"The security hardening and Entra ID setup they delivered gave us peace of mind. They understood our compliance requirements and implemented Zero Trust perfectly. Highly recommend."'],
        ['initials'=>'AK','name'=>'Ahmed Khalid','role'=>'CEO — AlphaNet UAE','rating'=>5,'text'=>'"From the initial consultation to final delivery, Iqra365 was exceptional. They migrated 200+ users to Microsoft 365 without a single hour of downtime. Outstanding expertise."'],
        ['initials'=>'LP','name'=>'Lisa Park','role'=>'Operations Lead — CloudFirst Canada','rating'=>5,'text'=>'"Their cloud cost optimization services saved us 35% on our Azure bill within the first month. The monitoring setup they implemented is excellent — we\'re always on top of our environment."'],
        ['initials'=>'TW','name'=>'Tom Wilson','role'=>'Director — Nexus Solutions USA','rating'=>5,'text'=>'"Iqra365 handled our disaster recovery planning with incredible thoroughness. We tested our failover last month and it worked flawlessly. Exactly the peace of mind we needed."'],
        ['initials'=>'NB','name'=>'Nadia Brown','role'=>'CISO — SecureBase UK','rating'=>5,'text'=>'"Their security assessment identified 12 critical gaps in our posture. Within 3 weeks, every issue was resolved. The Microsoft Defender implementation is world-class."'],
      ];
      foreach ($testimonials as $i => $t):
      ?>
      <div class="testimonial-card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="testimonial-stars"><?= str_repeat('⭐', $t['rating']) ?></div>
        <p class="testimonial-text"><?= $t['text'] ?></p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?= $t['initials'] ?></div>
          <div>
            <div class="testimonial-name"><?= $t['name'] ?></div>
            <div class="testimonial-role"><?= $t['role'] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── CTA Banner ── -->
<section class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <h2 class="reveal">Ready to Transform Your Cloud Infrastructure?</h2>
      <p class="reveal">Let's discuss your needs. Get a free, no-obligation consultation with our Microsoft cloud experts.</p>
      <div class="cta-actions reveal">
        <a href="pages/contact.php" class="btn btn-outline-white btn-lg">📅 Book Free Consultation</a>
        <a href="pages/services.php" class="btn btn-lg" style="background:white;color:#0052cc;">Explore Services</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
