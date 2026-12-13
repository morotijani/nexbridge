<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'Website Terms and Conditions | ' . $config['brand']['display_name'];
$pageDescription = 'NexBridge Global Solutions Website Terms and Conditions (SEC-018): informational content disclaimer, no binding service contract until executed MSA/SOW, and IP ownership.';
$currentPage = 'terms';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">SEC-018 Website Terms and Conditions</span>
        <h1>Website Terms &amp; Conditions</h1>
        <p class="lead">
            Governing access to and informational use of the NexBridge Global Solutions corporate website.
        </p>
    </div>
</section>

<section class="section">
    <div class="container legal-layout">
        <aside class="legal-toc" aria-label="Terms table of contents">
            <h3>Contents</h3>
            <ul>
                <li><a href="#informational">1. Informational Content</a></li>
                <li><a href="#no-contract">2. No Service Contract Formed</a></li>
                <li><a href="#lawful-use">3. Lawful &amp; Acceptable Use</a></li>
                <li><a href="#ip">4. Intellectual Property</a></li>
                <li><a href="#disclosures">5. Truthful Capability Notice</a></li>
                <li><a href="#links">6. Third-Party Links</a></li>
                <li><a href="#governing-law">7. Governing Law &amp; Contact</a></li>
            </ul>
        </aside>

        <article class="legal-prose">
            <div class="gated-banner">
                <div>
                    <strong>Pre-Publication Legal Notice (SEC-018):</strong>
                    Provisional entity details and governing state venue are subject to final adoption and legal counsel
                    review prior to commercial launch.
                </div>
            </div>

            <section id="informational">
                <h2>1. Informational Content Only</h2>
                <p>
                    All descriptions of managed services, indicative monthly rate schedules, target SLA benchmarks, and
                    compliance frameworks published on this website are provided solely for general informational purposes.
                    While NexBridge strives to ensure accuracy, content is provided "as is" without warranties of any kind.
                </p>
            </section>

            <section id="no-contract">
                <h2>2. No Service Contract Until Signed Written Agreement</h2>
                <p>
                    Browsing this website, using the indicative monthly rate estimator, or submitting a Client Discovery
                    request does <strong>not</strong> create a Master Services Agreement (MSA), Statement of Work (SOW),
                    Data Processing Agreement (DPA), employment relationship, or binding commercial quote. Services are
                    provided exclusively upon mutual execution of formal written agreements and satisfaction of required
                    compliance and offshore authorization gates.
                </p>
            </section>

            <section id="lawful-use">
                <h2>3. Lawful Use</h2>
                <p>
                    You agree to use this website solely for lawful business inquiry purposes. You may not attempt to
                    probe, scan, disrupt, scrape excessively, bypass form protections, or submit malicious code,
                    automated spam, or unauthorized regulated data through this site.
                </p>
            </section>

            <section id="ip">
                <h2>4. Intellectual Property</h2>
                <p>
                    All website copy, architectural diagrams, layout code, and branding elements displayed on this site
                    remain the intellectual property of <?= e($config['brand']['legal_name']) ?> or its licensors, subject
                    to ongoing trademark review and applicable law. You may view and print pages for internal vendor
                    evaluation, but may not republish or misrepresent NexBridge materials as your own.
                </p>
            </section>

            <section id="disclosures">
                <h2>5. Regulated Services &amp; Certification Disclosures</h2>
                <p>
                    Reference to readiness frameworks (such as SOC 2 or ISO 27001 readiness assessments) or gated
                    verticals (HIPAA, financial services, legal support, government contracts) does not imply an
                    issued third-party certification or authorization to process regulated data absent separate formal
                    clearance and executed agreements.
                </p>
            </section>

            <section id="links">
                <h2>6. Third-Party Links</h2>
                <p>
                    Any external links provided for reference are outside NexBridge's control. NexBridge is not responsible
                    for the content, availability, or privacy practices of third-party websites.
                </p>
            </section>

            <section id="governing-law">
                <h2>7. Applicable Law &amp; Contact</h2>
                <p>
                    These Website Terms are governed by applicable United States federal and state law corresponding to
                    the adopted contracting entity, subject to mandatory local law. Questions regarding these Terms may
                    be directed to <a href="mailto:<?= e($config['contact']['general_email']) ?>" style="text-decoration: underline; font-weight: 600;"><?= e($config['contact']['general_email']) ?></a>.
                </p>
            </section>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
