<?php
// ============================================================
// includes/footer.php
// ============================================================
$siteRoot = '/iqra365/'; // Adjust as needed
?>

<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-brand">
        <img id="footer-logo"
             class="footer-logo-img"
             src="<?= $siteRoot ?>assets/images/logo-dark.png"
             data-dark="<?= $siteRoot ?>assets/images/logo-dark.png"
             data-light="<?= $siteRoot ?>assets/images/logo-light.png"
             alt="Iqra365 Cloud Solutions">
        <p>Microsoft Cloud &amp; Security Solutions for growing businesses. We help organizations across the US, UK, Australia, Canada &amp; UAE transform their infrastructure securely.</p>
        <div class="footer-socials">
          <a href="#" class="social-btn" aria-label="LinkedIn">💼</a>
          <a href="#" class="social-btn" aria-label="Twitter">🐦</a>
          <a href="#" class="social-btn" aria-label="Facebook">📘</a>
          <a href="https://wa.me/+447700900000" class="social-btn" aria-label="WhatsApp">💬</a>
        </div>
        <div style="margin-top:20px;">
          <p style="color:#64748b;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;font-weight:700;">Newsletter</p>
          <form class="newsletter-form">
            <input type="email" placeholder="Your email address" required>
            <button type="submit">→</button>
          </form>
        </div>
      </div>

      <!-- Services -->
      <div class="footer-col">
        <h4>Services</h4>
        <a href="<?= $siteRoot ?>pages/services.php">Microsoft Azure</a>
        <a href="<?= $siteRoot ?>pages/services.php">Microsoft 365</a>
        <a href="<?= $siteRoot ?>pages/services.php">Cloud Security</a>
        <a href="<?= $siteRoot ?>pages/services.php">Identity &amp; Access</a>
        <a href="<?= $siteRoot ?>pages/services.php">Backup &amp; DR</a>
        <a href="<?= $siteRoot ?>pages/services.php">Cost Optimization</a>
      </div>

      <!-- Company -->
      <div class="footer-col">
        <h4>Company</h4>
        <a href="<?= $siteRoot ?>pages/about.php">About Us</a>
        <a href="<?= $siteRoot ?>pages/portfolio.php">Case Studies</a>
        <a href="<?= $siteRoot ?>pages/blog.php">Blog</a>
        <a href="<?= $siteRoot ?>pages/contact.php">Contact</a>
        <a href="<?= $siteRoot ?>login.php">Client Login</a>
        <a href="<?= $siteRoot ?>signup.php">Sign Up</a>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h4>Contact</h4>
        <a href="mailto:info@iqra365.com">📧 info@iqra365.com</a>
        <a href="tel:+447700900000">📞 +44 770 090 0000</a>
        <a href="https://wa.me/+447700900000">💬 WhatsApp Chat</a>
        <div style="margin-top:16px;">
          <p style="color:#64748b;font-size:0.82rem;line-height:1.6;">
            🌍 Serving clients in<br>
            US · UK · Australia<br>
            Canada · UAE
          </p>
        </div>
      </div>

    </div><!-- /.footer-grid -->
  </div><!-- /.container -->

  <div class="footer-bottom">
    <p>© <?= date('Y') ?> Iqra365 Cloud Solutions. All rights reserved.</p>
    <p>
      <a href="#">Privacy Policy</a> &nbsp;·&nbsp;
      <a href="#">Terms of Service</a> &nbsp;·&nbsp;
      <a href="#">Cookies</a>
    </p>
  </div>
</footer>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/+447700900000"
   class="whatsapp-btn"
   target="_blank" rel="noopener"
   aria-label="Chat on WhatsApp">💬</a>

<!-- Back to Top Button -->
<button id="back-to-top" aria-label="Back to top">↑</button>

<script src="<?= $siteRoot ?>assets/js/main.js"></script>
</body>
</html>
