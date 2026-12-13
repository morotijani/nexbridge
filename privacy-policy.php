<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'Corporate Website Privacy Policy | ' . $config['brand']['display_name'];
$pageDescription = 'NexBridge Global Solutions Corporate Website Privacy Policy (SEC-017) detailing form data collection, essential session cookies, cross-border transfers, and data rights.';
$currentPage = 'privacy';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">SEC-017 Corporate Website Privacy Policy</span>
        <h1>Website Privacy Policy</h1>
        <p class="lead">
            Transparent disclosure of how this website collects, uses, stores, and protects business contact
            information submitted through consultation and discovery forms.
        </p>
    </div>
</section>

<section class="section">
    <div class="container legal-layout">
        <aside class="legal-toc" aria-label="Privacy policy table of contents">
            <h3>Contents</h3>
            <ul>
                <li><a href="#operator">1. Operator &amp; Scope</a></li>
                <li><a href="#collected">2. Data Collected</a></li>
                <li><a href="#cookies">3. Cookies &amp; Analytics</a></li>
                <li><a href="#purposes">4. Purposes &amp; Lawful Basis</a></li>
                <li><a href="#transfers">5. Recipients &amp; Transfers</a></li>
                <li><a href="#retention">6. Data Retention</a></li>
                <li><a href="#rights">7. Your Privacy Rights</a></li>
                <li><a href="#contact">8. Privacy Contact</a></li>
            </ul>
        </aside>

        <article class="legal-prose">
            <div class="gated-banner">
                <div>
                    <strong>Document Notice (SEC-017 Governance Alignment):</strong>
                    Effective upon corporate adoption and final counsel verification of entity registration details.
                    Provisional company name: <?= e($config['brand']['legal_name']) ?>.
                </div>
            </div>

            <section id="operator">
                <h2>1. Website Operator &amp; Scope</h2>
                <p>
                    This Corporate Website Privacy Policy describes how <?= e($config['brand']['legal_name']) ?>
                    ("NexBridge", "we", "our") handles information collected directly through this informational website.
                    Client operational data processed under an active commercial engagement is governed separately by an
                    executed Master Services Agreement (MSA) and Data Processing Agreement (DPA), not by this website policy.
                </p>
            </section>

            <section id="collected">
                <h2>2. Information Collected via Website Forms</h2>
                <p>When you submit our Client Discovery &amp; Consultation Form, we collect only the details you voluntarily provide:</p>
                <ul>
                    <li>Contact identity and business details (full name, work email address, company name)</li>
                    <li>Operational scoping fields (industry, selected service track, team headcount range, preferred US time zone, launch timeline, and workflow notes)</li>
                    <li>Optional indicative scope estimator selections attached to your inquiry</li>
                    <li>Timestamp and server request metadata required for security and spam prevention</li>
                </ul>
                <p>
                    <strong>Do Not Submit Sensitive Regulated Data:</strong> Please do not enter Protected Health Information (PHI),
                    payment card numbers, bank credentials, government identification numbers, or privileged records into website forms.
                </p>
            </section>

            <section id="cookies">
                <h2>3. Cookies &amp; Technical Behavior</h2>
                <p>
                    This website operates with minimal technical storage consistent with our SEC-017 policy to match actual site behavior:
                </p>
                <ul>
                    <li><strong>Essential Session Cookie:</strong> A strictly necessary PHP session identifier (`PHPSESSID`) is used solely to protect consultation form submissions against Cross-Site Request Forgery (CSRF).</li>
                    <li><strong>No Advertising Trackers:</strong> We do not deploy third-party advertising pixels, behavioral profiling cookies, or cross-site ad retargeting trackers.</li>
                    <li><strong>No Sale of Data:</strong> NexBridge does not sell personal information or share inquiry data with unrelated marketers.</li>
                </ul>
            </section>

            <section id="purposes">
                <h2>4. Purposes of Processing</h2>
                <p>Submitted inquiry data is used strictly for legitimate business communications:</p>
                <ul>
                    <li>Evaluating prospective service scope, time-zone coverage, and compliance gating requirements</li>
                    <li>Scheduling and conducting requested discovery consultations</li>
                    <li>Preparing tailored proposals, MSAs, SOWs, or security questionnaires upon request</li>
                    <li>Protecting website integrity and preventing automated form abuse</li>
                </ul>
            </section>

            <section id="transfers">
                <h2>5. Recipients &amp; Cross-Border Transfers</h2>
                <p>
                    Authorized NexBridge account leadership in the United States and operational delivery leaders in Ghana
                    may review submitted scoping details solely to evaluate staffing feasibility and operational readiness.
                    Cross-border transfers are restricted to authorized personnel subject to confidentiality obligations and
                    assessed under applicable US privacy principles and Ghana Data Protection Act, 2012 (Act 843).
                </p>
            </section>

            <section id="retention">
                <h2>6. Data Retention</h2>
                <p>
                    Business inquiry records are retained only as long as reasonably necessary to respond to your request,
                    evaluate a prospective engagement, or satisfy legal and audit record-keeping requirements, after which
                    records are securely deleted or anonymized per our Data Retention Schedule (SEC-014).
                </p>
            </section>

            <section id="rights">
                <h2>7. Privacy Rights &amp; Opt-Out Choices</h2>
                <p>
                    Subject to applicable law, you may request access to, correction of, or deletion of business contact
                    information submitted via this website, or opt out of further consultation follow-ups at any time.
                </p>
            </section>

            <section id="contact">
                <h2>8. Privacy Contact</h2>
                <p>
                    To exercise privacy rights or inquire about data protection practices, contact our privacy function at
                    <a href="mailto:<?= e($config['contact']['privacy_email']) ?>" style="text-decoration: underline; font-weight: 600;"><?= e($config['contact']['privacy_email']) ?></a>.
                </p>
            </section>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
