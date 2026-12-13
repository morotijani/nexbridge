<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'About Us & Corporate Governance | ' . $config['brand']['display_name'];
$pageDescription = 'Learn about NexBridge Global Solutions: our US–Ghana cross-border operating model, mission, core values, rigorous talent vetting, and ethical employment standards.';
$currentPage = 'about';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">BD-003 Corporate Profile &amp; Volume 02 Governance</span>
        <h1>Ethical Cross-Border Talent Delivery With Institutional Accountability</h1>
        <p class="lead">
            NexBridge Global Solutions bridges American businesses seeking reliable remote operational support
            with Ghana's exceptional professional workforce—through transparent contracts, lawful employment,
            and structured supervision.
        </p>
    </div>
</section>

<!-- Mission, Vision & Brand Identity -->
<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items: center;">
            <div>
                <span class="eyebrow-tag">Purpose &amp; Direction</span>
                <h2 class="section-title">Building a Transparent Bridge Between US Businesses &amp; African Talent</h2>
                <p style="color: var(--slate-600);">
                    <strong style="color: var(--navy-900);">Mission:</strong> <?= e($config['mission']) ?>
                </p>
                <p style="color: var(--slate-600);">
                    <strong style="color: var(--navy-900);">Vision:</strong> <?= e($config['vision']) ?>
                </p>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Our US contracting structure gives American SMEs simple USD billing and enforceable legal agreements,
                    while our Ghana-based managed delivery model ensures every specialist receives lawful local employment,
                    structured training, and daily operational support. Future expansion into markets such as Nigeria and
                    Kenya is gated behind dedicated country-specific legal and regulatory clearance.
                </p>
            </div>

            <div class="brand-showcase-card">
                <img src="<?= e(base_url('assets/images/nexbridge-logo.png')) ?>" alt="NexBridge Global Solutions Corporate Identity">
                <h3 style="font-size: 1.15rem; margin-bottom: 0.35rem;"><?= e($config['brand']['legal_name']) ?></h3>
                <p style="font-size: 0.9rem; color: var(--slate-600); margin-bottom: 1rem;">
                    Tagline: <em>"<?= e($config['brand']['tagline']) ?>"</em>
                </p>
                <div class="swatch-row">
                    <span class="swatch-chip"><span class="swatch-box" style="background:#102A43;"></span> #102A43</span>
                    <span class="swatch-chip"><span class="swatch-box" style="background:#C9A76C;"></span> #C9A76C</span>
                    <span class="swatch-chip"><span class="swatch-box" style="background:#FFFFFF;"></span> #FFFFFF</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ethical Employment & Talent Vetting Standards -->
<section class="section section--offwhite" id="ethics">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Volume 04 &amp; Division B Policies</span>
            <h2 class="section-title">Rigorous Vetting &amp; Fair Employment Standards</h2>
            <p class="section-subtitle">
                Sustainable remote performance starts with treating professionals ethically and verifying skills
                objectively before client placement.
            </p>
        </div>

        <div class="grid-3">
            <div class="card">
                <h3>Zero Recruitment Fees &amp; Lawful Pay</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Workers are never charged recruitment fees and never have identity documents retained. Specialists are
                    engaged under local Ghana employment contracts complying with Labour Act 2003 (Act 651), SSNIT
                    pension contributions, PAYE tax withholding, and statutory leave—paid reliably regardless of client
                    billing delays.
                </p>
            </div>

            <div class="card">
                <h3>Objective Competency Testing</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Every applicant completes structured Recruitment Scorecards (HR-030), 1–5 English listening, speaking,
                    and writing assessments (HR-012), and simulated task testing (HR-013) without live client data,
                    alongside identity, education, and professional reference verification.
                </p>
            </div>

            <div class="card">
                <h3>Independent Governance Oversight</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Our governance charter separates duties across HR, Finance, Security, and Operations. An independent
                    Compliance Officer holds direct Board reporting access and stop-work authority—ensuring no officer or
                    client request can override legal or safety prohibitions.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Grid -->
<section class="section section--navy">
    <div class="container">
        <div class="section-header section-header--center">
            <span class="eyebrow-tag eyebrow-tag--light">Core Values</span>
            <h2 class="section-title" style="color: var(--white);">Six Principles Governing Every Engagement</h2>
        </div>

        <div class="grid-3">
            <?php foreach ($config['values'] as $val): ?>
                <div class="value-card">
                    <h3><?= e($val['name']) ?></h3>
                    <p><?= e($val['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
