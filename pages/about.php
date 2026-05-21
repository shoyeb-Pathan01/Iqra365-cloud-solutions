<?php
// ============================================================
// pages/about.php — About Page
// ============================================================
$pageTitle = 'About Us — Iqra365 Cloud Solutions';
$pageDescription = 'Learn about Iqra365 Cloud Solutions — our mission, vision, values, and the team behind your Microsoft cloud journey.';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container">
    <div class="section-tag reveal">🏢 Our Story</div>
    <h1 class="reveal">About Iqra365 Cloud Solutions</h1>
    <p class="reveal">Built on expertise, driven by purpose — we're on a mission to democratize enterprise-grade Microsoft cloud for businesses worldwide.</p>
    <div class="breadcrumb reveal">
      <a href="/iqra365/">Home</a><span>›</span>
      <span style="color:rgba(255,255,255,0.7)">About</span>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-bottom:80px;">
      <div class="reveal" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:20px;padding:40px;">
        <div style="font-size:2rem;margin-bottom:16px;">🎯</div>
        <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:14px;">Our Mission</h3>
        <p style="color:var(--text-secondary);line-height:1.75;">To empower growing businesses worldwide with accessible, enterprise-grade Microsoft cloud and security solutions — helping them operate smarter, scale faster, and stay protected in an increasingly digital world.</p>
      </div>
      <div class="reveal delay-2" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:20px;padding:40px;">
        <div style="font-size:2rem;margin-bottom:16px;">🔭</div>
        <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:14px;">Our Vision</h3>
        <p style="color:var(--text-secondary);line-height:1.75;">To be the most trusted Microsoft cloud partner for international SMBs and enterprises — recognized for our technical excellence, security-first mindset, and commitment to long-term client success.</p>
      </div>
    </div>

    <!-- Founder Message -->
    <div class="reveal" style="background:var(--gradient-hero);border-radius:24px;padding:56px;margin-bottom:80px;position:relative;overflow:hidden;">
      <div style="position:absolute;width:400px;height:400px;background:radial-gradient(circle,rgba(0,120,212,0.3),transparent 70%);top:-100px;right:-50px;border-radius:50%;pointer-events:none;"></div>
      <div style="max-width:700px;position:relative;z-index:1;">
        <div style="font-size:3rem;color:rgba(0,120,212,0.6);font-family:serif;line-height:1;margin-bottom:24px;">"</div>
        <p style="color:rgba(255,255,255,0.9);font-size:1.15rem;line-height:1.8;font-style:italic;margin-bottom:32px;">
          "I founded Iqra365 Cloud Solutions with a simple belief: every business deserves access to the same caliber of Microsoft cloud and security expertise that Fortune 500 companies enjoy. We built this company to bridge that gap — to be the trusted, hands-on partner that growing businesses need to navigate the cloud with confidence.
          <br><br>
          Every solution we design, every migration we execute, and every security control we implement is done with one goal in mind — your business success."
        </p>
        <div style="display:flex;align-items:center;gap:16px;">
          <div style="width:52px;height:52px;background:linear-gradient(135deg,#0078d4,#00b4d8);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:1.1rem;">IQ</div>
          <div>
            <div style="color:white;font-weight:700;">Founder & CEO</div>
            <div style="color:rgba(255,255,255,0.5);font-size:0.875rem;">Iqra365 Cloud Solutions</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Values -->
    <div class="section-header">
      <div class="section-tag reveal">💎 Our Values</div>
      <h2 class="section-title reveal">The Principles That <span>Guide Us</span></h2>
    </div>
    <div class="values-grid">
      <?php
      $values = [
        ['icon'=>'🔐','title'=>'Security First','desc'=>'Every solution is designed with security as the foundation, not an afterthought.'],
        ['icon'=>'🤝','title'=>'Client Partnership','desc'=>'We treat your business like our own — invested in your long-term success.'],
        ['icon'=>'⚡','title'=>'Excellence','desc'=>'We pursue technical excellence in everything we build and deliver.'],
        ['icon'=>'📖','title'=>'Continuous Learning','desc'=>'We stay ahead of Microsoft\'s innovation curve so you don\'t have to.'],
        ['icon'=>'🌍','title'=>'Global Perspective','desc'=>'International experience across diverse industries and regulatory environments.'],
        ['icon'=>'🎯','title'=>'Accountability','desc'=>'We own our commitments and stand behind every solution we deliver.'],
        ['icon'=>'💡','title'=>'Innovation','desc'=>'We leverage the latest Microsoft technologies to solve your challenges creatively.'],
        ['icon'=>'❤️','title'=>'Integrity','desc'=>'Honest communication, transparent pricing, and ethical practices — always.'],
      ];
      foreach ($values as $i => $v):
      ?>
      <div class="value-card reveal delay-<?= ($i % 4) + 1 ?>">
        <div class="value-icon"><?= $v['icon'] ?></div>
        <h3><?= $v['title'] ?></h3>
        <p><?= $v['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Our Approach -->
<section class="section" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="section-header">
      <div class="section-tag reveal">🗺️ Our Approach</div>
      <h2 class="section-title reveal">How We <span>Work With You</span></h2>
      <p class="section-subtitle reveal">A proven methodology that ensures every project is delivered on time, on budget, and beyond expectations.</p>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
      <?php
      $steps = [
        ['num'=>'01','icon'=>'🔍','title'=>'Discovery & Assessment','desc'=>'We audit your current environment, understand your goals, and identify gaps and opportunities.'],
        ['num'=>'02','icon'=>'🗺️','title'=>'Solution Design','desc'=>'We design a tailored cloud architecture aligned to your business requirements and budget.'],
        ['num'=>'03','icon'=>'🚀','title'=>'Implementation','desc'=>'We deploy with precision — minimal disruption, full testing, and proactive communication.'],
        ['num'=>'04','icon'=>'🔒','title'=>'Secure & Optimize','desc'=>'We harden your environment, implement security controls, and optimize for performance & cost.'],
        ['num'=>'05','icon'=>'📊','title'=>'Monitor & Support','desc'=>'Ongoing monitoring, maintenance, and support to ensure your environment runs flawlessly.'],
      ];
      foreach ($steps as $i => $step):
      ?>
      <div class="reveal delay-<?= $i + 1 ?>" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:28px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:16px;right:16px;font-size:2.5rem;font-weight:900;color:rgba(0,120,212,0.08);font-family:var(--font-mono);"><?= $step['num'] ?></div>
        <div style="font-size:1.8rem;margin-bottom:14px;"><?= $step['icon'] ?></div>
        <h3 style="font-weight:700;margin-bottom:10px;font-size:1rem;"><?= $step['title'] ?></h3>
        <p style="color:var(--text-secondary);font-size:0.875rem;line-height:1.65;"><?= $step['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why We Started -->
<section class="section">
  <div class="container" style="max-width:800px;">
    <div class="section-header">
      <div class="section-tag reveal">🌱 Our Story</div>
      <h2 class="section-title reveal">Why We <span>Started</span></h2>
    </div>
    <div class="reveal" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:20px;padding:48px;line-height:1.85;color:var(--text-secondary);">
      <p style="margin-bottom:20px;">Iqra365 Cloud Solutions was born out of a gap we observed firsthand: small and medium-sized businesses were being left behind in the cloud revolution. Enterprise Microsoft cloud expertise was expensive, inaccessible, and dominated by large consultancies with little interest in personalized service.</p>
      <p style="margin-bottom:20px;">We started as a Microsoft-focused freelancing operation, helping businesses with Azure migrations, Microsoft 365 setups, and security hardening. The response was overwhelming — client after client told us they'd been unable to find a partner who truly understood both the technical depth and the business context.</p>
      <p style="margin-bottom:20px;">That experience shaped everything about Iqra365: our pricing philosophy, our communication style, our commitment to knowledge transfer, and our obsession with client outcomes over billable hours.</p>
      <p>Today, we serve clients across the US, UK, Australia, Canada, and UAE — and we're just getting started.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <h2>Let's Build Something Great Together</h2>
      <p>Ready to experience the Iqra365 difference? Let's start with a free consultation.</p>
      <div class="cta-actions">
        <a href="/iqra365/pages/contact.php" class="btn btn-outline-white btn-lg">Get In Touch</a>
        <a href="/iqra365/pages/services.php" class="btn btn-lg" style="background:white;color:#0052cc;">Our Services</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
