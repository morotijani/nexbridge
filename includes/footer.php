<?php
declare(strict_types=1);
$config = site_config();
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand-col">
                <a href="<?= e(base_url('index.php')) ?>" class="footer-logo-link" aria-label="<?= e($config['brand']['display_name']) ?>">
                    <?= render_brand_logo('dark', true) ?>
                </a>
                <p class="footer-tagline"><?= e($config['brand']['tagline']) ?></p>
                <p class="footer-desc">
                    Managed remote administrative, recruitment, and customer support services for US businesses.
                    Transparent offshore delivery from Ghana under executed Master Services Agreements,
                    Statements of Work, and Data Processing Agreements.
                </p>
                <div class="footer-hub-list">
                    <div class="footer-hub-item">
                        <span class="hub-badge">US</span>
                        <span><?= e($config['contact']['us_entity_hub']) ?></span>
                    </div>
                    <div class="footer-hub-item">
                        <span class="hub-badge">GH</span>
                        <span><?= e($config['contact']['ghana_delivery_hub']) ?></span>
                    </div>
                </div>
            </div>

            <div class="footer-links-col">
                <h3 class="footer-heading">Solutions</h3>
                <ul class="footer-links">
                    <li><a href="<?= e(base_url('services.php#admin-support')) ?>">Administrative Support</a></li>
                    <li><a href="<?= e(base_url('services.php#recruitment-support')) ?>">Recruitment Support</a></li>
                    <li><a href="<?= e(base_url('services.php#customer-support')) ?>">Customer Support</a></li>
                    <li><a href="<?= e(base_url('services.php#estimator')) ?>">Team Scope Estimator</a></li>
                    <li><a href="<?= e(base_url('services.php#gated-sectors')) ?>">Gated Regulated Verticals</a></li>
                </ul>
            </div>

            <div class="footer-links-col">
                <h3 class="footer-heading">Governance</h3>
                <ul class="footer-links">
                    <li><a href="<?= e(base_url('security-compliance.php')) ?>">Security Baseline</a></li>
                    <li><a href="<?= e(base_url('security-compliance.php#privacy-dpa')) ?>">Data Protection &amp; DPA</a></li>
                    <li><a href="<?= e(base_url('security-compliance.php#continuity')) ?>">Business Continuity</a></li>
                    <li><a href="<?= e(base_url('about.php#ethics')) ?>">Fair Employment Standards</a></li>
                    <li><a href="<?= e(base_url('about.php')) ?>">Corporate Profile</a></li>
                </ul>
            </div>

            <div class="footer-links-col">
                <h3 class="footer-heading">Engagement &amp; Legal</h3>
                <ul class="footer-links">
                    <li><a href="<?= e(base_url('contact.php')) ?>">Request a Consultation</a></li>
                    <li><a href="mailto:<?= e($config['contact']['general_email']) ?>"><?= e($config['contact']['general_email']) ?></a></li>
                    <li><a href="<?= e(base_url('privacy-policy.php')) ?>">Website Privacy Policy</a></li>
                    <li><a href="<?= e(base_url('terms.php')) ?>">Website Terms &amp; Conditions</a></li>
                </ul>
                <div class="footer-callout">
                    <span class="callout-label">Compliance Notice</span>
                    <p>No regulated PHI, payment card data, or legal advice is accepted without prior specialist clearance and executed agreements.</p>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-legal-note">
                <p>
                    &copy; <?= date('Y') ?> <?= e($config['brand']['legal_name']) ?> All rights reserved.
                    Website content is informational only; no service contract is formed until execution of a written MSA, SOW, and Offshore Workforce Authorization.
                    Security and compliance readiness frameworks are documented internally and do not represent third-party certification unless formally issued.
                </p>
            </div>
            <div class="footer-bottom-links">
                <a href="<?= e(base_url('privacy-policy.php')) ?>">Privacy Policy</a>
                <a href="<?= e(base_url('terms.php')) ?>">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>

<script src="<?= e(base_url('assets/js/main.js')) ?>" defer></script>
</body>
</html>
