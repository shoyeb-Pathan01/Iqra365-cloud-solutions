<?php
// ============================================================
// pages/contact.php — Contact Page
// ============================================================
$pageTitle = 'Contact Us — Iqra365 Cloud Solutions';
$pageDescription = 'Get in touch with Iqra365 Cloud Solutions. Schedule a free Microsoft cloud consultation today.';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';

$flash = getFlashMessage();
$preService = htmlspecialchars($_GET['service'] ?? '');
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container">
    <div class="section-tag reveal">📞 Get In Touch</div>
    <h1 class="reveal">Let's Talk Cloud</h1>
    <p class="reveal">Ready to transform your Microsoft cloud environment? Get a free, no-obligation consultation with our experts.</p>
    <div class="breadcrumb reveal">
      <a href="/iqra365/">Home</a><span>›</span>
      <span style="color:rgba(255,255,255,0.7)">Contact</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <!-- Contact Info -->
      <div class="contact-info">
        <?php
        $contacts = [
          ['icon'=>'📧','label'=>'Email Us','value'=>'info@iqra365.com','href'=>'mailto:info@iqra365.com'],
          ['icon'=>'📞','label'=>'Call Us','value'=>'+44 770 090 0000','href'=>'tel:+447700900000'],
          ['icon'=>'💬','label'=>'WhatsApp','value'=>'Chat with Us Now','href'=>'https://wa.me/+447700900000'],
          ['icon'=>'🌍','label'=>'Serving','value'=>'US · UK · Australia · Canada · UAE','href'=>null],
          ['icon'=>'⏰','label'=>'Response Time','value'=>'Within 4 business hours','href'=>null],
        ];
        foreach ($contacts as $c):
        ?>
        <div class="contact-item reveal">
          <div class="contact-icon"><?= $c['icon'] ?></div>
          <div>
            <div class="contact-item-label"><?= $c['label'] ?></div>
            <?php if ($c['href']): ?>
              <a href="<?= $c['href'] ?>" class="contact-item-value" style="color:var(--brand-blue);"><?= $c['value'] ?></a>
            <?php else: ?>
              <div class="contact-item-value"><?= $c['value'] ?></div>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>

        <!-- Map Placeholder -->
        <div class="reveal" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;padding:32px;text-align:center;">
          <div style="font-size:3rem;margin-bottom:16px;">🌍</div>
          <h3 style="font-weight:700;margin-bottom:8px;">International Operations</h3>
          <p style="color:var(--text-secondary);font-size:0.875rem;line-height:1.65;">We operate fully remotely, serving clients across North America, Europe, Asia-Pacific, and the Middle East.</p>
          <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:16px;">
            <?php foreach (['🇺🇸 USA','🇬🇧 UK','🇦🇺 Australia','🇨🇦 Canada','🇦🇪 UAE'] as $c): ?>
              <span style="padding:5px 12px;background:var(--bg-secondary);border:1px solid var(--border-color);border-radius:8px;font-size:0.8rem;font-weight:600;"><?= $c ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form-card reveal">
        <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:8px;">Send Us a Message</h2>
        <p style="color:var(--text-secondary);margin-bottom:32px;">Fill out the form and we'll get back to you within 4 hours.</p>

        <?php if ($flash): ?>
          <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <form id="contact-form" method="POST" action="/iqra365/contact-handler.php">
          <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" placeholder="John Smith" required>
            </div>
            <div class="form-group">
              <label class="form-label">Company Name</label>
              <input type="text" name="company" class="form-control" placeholder="Acme Corp">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input type="email" name="email" class="form-control" placeholder="john@company.com" required>
            </div>
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Service Interested In</label>
            <select name="service" class="form-control">
              <option value="">Select a service...</option>
              <?php
              $services = ['Microsoft Azure Cloud Services','Microsoft 365 Setup & Migration','Cloud Security Services','Identity & Access Management','Backup & Disaster Recovery','Monitoring & Cost Optimization','Security Hardening & Compliance','Web Development','General Inquiry'];
              foreach ($services as $svc):
              ?>
              <option value="<?= $svc ?>" <?= $preService === $svc ? 'selected' : '' ?>><?= $svc ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea name="message" class="form-control" placeholder="Tell us about your cloud needs, current environment, and goals..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
            🚀 Send Message
          </button>
          <p style="font-size:0.8rem;color:var(--text-muted);margin-top:12px;text-align:center;">We reply within 4 business hours. No spam, ever.</p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
