<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'NexBridge Global Solutions | Global Talent. Seamless Operations.';
$pageDescription = 'Managed remote administrative, recruitment, and customer support for American businesses. US contracting entity with transparent Ghana-based managed delivery and strict governance.';
$currentPage = 'home';

require __DIR__ . '/includes/header.php';
?>

<!-- 1. Executive Hero Section -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow-tag eyebrow-tag--light">US–Ghana Managed Workforce Solutions</span>
            <h1 class="hero-title">
                Global Talent.<br>
                <span>Seamless Operations.</span>
            </h1>
            <p class="hero-lead">
                Managed remote administrative, recruitment, and customer support for American businesses.
                We combine a US contracting entity with a vetted, Ghana-based managed workforce—governed by
                transparent delivery locations, defined service scopes, and dedicated daily supervision.
            </p>

            <div class="hero-cta-row">
                <a href="#consultation" class="btn btn-primary btn-lg">Request a Consultation</a>
                <a href="<?= e(base_url('services.php')) ?>" class="btn btn-outline-light btn-lg">Explore Service Tiers</a>
            </div>

            <div class="hero-trust-strip">
                <div class="hero-trust-item">
                    <strong>US Contracting</strong>
                    <span>Agreements executed under clear MSAs, SOWs, and DPAs.</span>
                </div>
                <div class="hero-trust-item">
                    <strong>Ghana Delivery</strong>
                    <span>Lawful local employment with zero hidden offshoring.</span>
                </div>
                <div class="hero-trust-item">
                    <strong>Supervised QA</strong>
                    <span>Weekly supervisor reviews &amp; monthly SLA scorecards.</span>
                </div>
            </div>
        </div>

        <!-- Operational Governance Blueprint Card -->
        <aside class="hero-blueprint-card" aria-label="Cross-border operating perimeter and SLA targets">
            <div class="blueprint-header">
                <span class="blueprint-title">Operating Perimeter &amp; SLA Baseline</span>
                <span class="blueprint-pill">Framework v2.0</span>
            </div>

            <div class="bridge-diagram">
                <div class="bridge-node">
                    <span class="bridge-node-code">Contracting Hub</span>
                    <strong>United States</strong>
                    <span>Client MSAs, SOWs, USD billing &amp; account leadership</span>
                </div>
                <div class="bridge-connector" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M13 5l7 7-7 7"/>
                    </svg>
                    <span>DPA + SOW</span>
                </div>
                <div class="bridge-node">
                    <span class="bridge-node-code">Managed Delivery</span>
                    <strong>Accra, Ghana</strong>
                    <span>Dedicated full-time staff, local supervisors &amp; HR</span>
                </div>
            </div>

            <div class="blueprint-metrics">
                <div class="bp-metric">
                    <span class="bp-metric-value">98%</span>
                    <span class="bp-metric-label">Availability SLA Target</span>
                </div>
                <div class="bp-metric">
                    <span class="bp-metric-value">95%</span>
                    <span class="bp-metric-label">QA Accuracy Target</span>
                </div>
                <div class="bp-metric">
                    <span class="bp-metric-value">24 hr</span>
                    <span class="bp-metric-label">Incident Notice SLA</span>
                </div>
            </div>

            <ul class="blueprint-controls">
                <li>
                    <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>MFA, disk encryption, managed endpoints &amp; least-privilege access</span>
                </li>
                <li>
                    <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Explicit Offshore Workforce Authorization before any system access</span>
                </li>
                <li>
                    <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span>Lawful Ghana employment contracts, SSNIT pension &amp; zero worker fees</span>
                </li>
            </ul>
        </aside>
    </div>
</section>

<!-- 2. Core Managed Services & Monthly Pricing Schedule -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Core Managed Services</span>
            <h2 class="section-title">Structured Remote Operations Built for US SMEs</h2>
            <p class="section-subtitle">
                Dedicated specialists recruited, onboarded, and supervised in Ghana to support your daily operations—without
                the overhead of cross-border entity setup, payroll administration, or unvetted freelancers.
            </p>
        </div>

        <div class="grid-3">
            <?php foreach ($config['services'] as $index => $service): ?>
                <article class="card service-card <?= $index === 1 ? 'is-featured' : '' ?>">
                    <div class="service-card-top">
                        <span class="service-code"><?= e($service['code']) ?></span>
                        <span class="service-badge"><?= $index === 1 ? 'High Demand' : 'Managed SOW' ?></span>
                    </div>
                    <h3><?= e($service['name']) ?></h3>
                    <div class="service-price-row">
                        <span class="service-price"><?= e($service['rate_label']) ?></span>
                        <span class="service-unit"><?= e($service['unit']) ?></span>
                    </div>
                    <p class="service-summary"><?= e($service['summary']) ?></p>

                    <ul class="deliverables-list">
                        <?php foreach ($service['deliverables'] as $item): ?>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span><?= e($item) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="service-boundary-note">
                        <strong>Scope Perimeter:</strong> <?= e($service['boundaries']) ?>
                    </div>

                    <a href="<?= e(base_url('services.php#' . $service['id'])) ?>" class="btn btn-outline-navy btn-block">
                        View Full Scope &amp; SLA
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Interactive Team Scope Estimator -->
        <?php
        $estimatorMode = 'home';
        require __DIR__ . '/includes/estimator.php';
        ?>
    </div>
</section>

<!-- 3. Target Verticals & Operating Perimeter (BD-008 & Section 10) -->
<section class="section section--offwhite" id="industries">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Target Sectors (10–250 Staff US SMEs)</span>
            <h2 class="section-title">Focused Operational Verticals with Clear Risk Boundaries</h2>
            <p class="section-subtitle">
                Our initial managed operations focus on workflows that do not handle unapproved regulated data,
                while higher-risk regulated verticals follow dedicated legal and compliance launch gates.
            </p>
        </div>

        <div class="grid-3">
            <div class="card">
                <div class="icon-box" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1M14 9h1M9 13h1M14 13h1"/>
                    </svg>
                </div>
                <h3>Property Management</h3>
                <p>
                    Dedicated coordinators for tenant communication, maintenance work-order dispatch, vendor follow-ups,
                    lease document preparation, and listing administration across multi-unit portfolios.
                </p>
            </div>

            <div class="card">
                <div class="icon-box" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <h3>Recruitment &amp; Talent Teams</h3>
                <p>
                    Back-office candidate sourcing, rubric-based screening coordination, interview calendar logistics,
                    and ATS hygiene designed for staffing teams and growing internal HR desks.
                </p>
            </div>

            <div class="card">
                <div class="icon-box" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <h3>Customer Experience &amp; B2B Desks</h3>
                <p>
                    Structured email, live chat, and helpdesk support aligned to US business hours, backed by
                    clear ticket acknowledgment targets, escalation paths, and monthly accuracy reporting.
                </p>
            </div>
        </div>

        <div class="gated-banner" style="margin-top: 2rem; margin-bottom: 0;">
            <div class="icon-box icon-box--navy" style="margin-bottom: 0; flex-shrink: 0;" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div>
                <strong>Gated Regulated Services (Healthcare, Financial, Legal &amp; Government):</strong>
                NexBridge enforces strict launch gates prior to handling Protected Health Information (HIPAA/BAA),
                payment card or bank credentials (PCI DSS / GLBA), legal work under supervising counsel, or government/export-controlled
                information. Specialist clearance and client authorization are mandatory before access.
                <a href="<?= e(base_url('services.php#gated-sectors')) ?>" style="text-decoration: underline; font-weight: 600; margin-left: 0.35rem;">View launch gate criteria &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 4. 5-Stage Managed Onboarding & Delivery Model -->
<section class="section" id="how-it-works">
    <div class="container">
        <div class="section-header section-header--center">
            <span class="eyebrow-tag">How Engagement Works</span>
            <h2 class="section-title">From Discovery to Supervised Daily Delivery</h2>
            <p class="section-subtitle">
                Every client engagement follows a structured, auditable progression—never rushing unvetted personnel
                into live systems before contractual, competency, and security gates are passed.
            </p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <span class="step-num">01</span>
                <h3>Discovery &amp; Scoping</h3>
                <p>Complete the BD-012 discovery intake to map workflows, hours, software systems, and explicit task boundaries.</p>
            </div>
            <div class="step-card">
                <span class="step-num">02</span>
                <h3>Competency Vetting</h3>
                <p>Candidates complete 1–5 English proficiency scoring, simulated task assessments, reference checks, and ID verification.</p>
            </div>
            <div class="step-card">
                <span class="step-num">03</span>
                <h3>Contracts &amp; Security</h3>
                <p>Execute MSA, SOW, SLA, DPA, and Offshore Workforce Authorization; enroll MFA and encrypted managed endpoints.</p>
            </div>
            <div class="step-card">
                <span class="step-num">04</span>
                <h3>Simulated Training</h3>
                <p>Specialists complete client-specific onboarding using simulated tasks without real client data before live go-live.</p>
            </div>
            <div class="step-card">
                <span class="step-num">05</span>
                <h3>Supervised QA &amp; SLA</h3>
                <p>Ongoing weekly supervisor reviews, monthly accuracy &amp; availability reporting, and backup continuity coverage.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Security, Compliance & Continuity Framework -->
<section class="section section--offwhite" id="governance-overview">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Governance &amp; Trust Architecture</span>
            <h2 class="section-title">Built Around Security Controls, Lawful Employment &amp; Continuity</h2>
            <p class="section-subtitle">
                Rather than making unverified certification claims, NexBridge publishes concrete operational controls
                and contracts every client can review prior to onboarding.
            </p>
        </div>

        <div class="grid-4" style="margin-bottom: 2.25rem;">
            <?php foreach ($config['sla_metrics'] as $metric): ?>
                <div class="sla-card">
                    <div class="sla-value"><?= e($metric['value']) ?></div>
                    <div class="sla-label"><?= e($metric['label']) ?></div>
                    <div class="sla-formula"><?= e($metric['formula']) ?></div>
                    <p class="sla-detail"><?= e($metric['detail']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="grid-2">
            <div class="card">
                <div class="icon-box icon-box--navy" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <h3>Technical Access &amp; AI Safeguards</h3>
                <p>
                    Devices are enrolled in endpoint management with disk encryption, automatic locking, and MFA.
                    Shared accounts and location-concealing VPNs are strictly prohibited. Only approved AI tools may be
                    used—with confidential data restricted and mandatory human review before output delivery.
                </p>
                <a href="<?= e(base_url('security-compliance.php')) ?>" class="btn btn-outline-navy btn-sm">Inspect Security Baseline</a>
            </div>

            <div class="card">
                <div class="icon-box icon-box--navy" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <h3>Continuity &amp; Ethical Employment</h3>
                <p>
                    Operations maintain alternate power and internet failover, trained backup staff, and twice-yearly
                    continuity exercises. Workers are engaged lawfully in Ghana with statutory SSNIT pension and PAYE
                    compliance, written contracts, zero recruitment fees, and independent compliance escalation.
                </p>
                <a href="<?= e(base_url('about.php')) ?>" class="btn btn-outline-navy btn-sm">Explore Governance &amp; Ethics</a>
            </div>
        </div>
    </div>
</section>

<!-- 6. Mission, Vision & Core Values Band -->
<section class="section section--navy">
    <div class="container">
        <div class="grid-2" style="align-items: start; margin-bottom: 3rem;">
            <div>
                <span class="eyebrow-tag eyebrow-tag--light">Corporate Profile</span>
                <h2 class="section-title" style="color: var(--white);">Connecting Exceptional African Talent with American Enterprise</h2>
                <p style="color: var(--slate-300); font-size: 1.03rem;">
                    <strong style="color: var(--gold-400);">Our Mission:</strong> <?= e($config['mission']) ?>
                </p>
                <p style="color: var(--slate-300); font-size: 1.03rem; margin-bottom: 0;">
                    <strong style="color: var(--gold-400);">Our Vision:</strong> <?= e($config['vision']) ?>
                </p>
            </div>
            <div class="brand-showcase-card" style="background: rgba(255,255,255,0.97); color: var(--navy-900);">
                <img src="<?= e(base_url('assets/images/nexbridge-logo.png')) ?>" alt="NexBridge Global Solutions Official Logo">
                <p style="font-size: 0.9rem; color: var(--slate-600); margin-bottom: 0.75rem;">
                    Grounded in disciplined cross-border governance, clear employer accountability, and measurable operational execution.
                </p>
                <div class="swatch-row">
                    <span class="swatch-chip"><span class="swatch-box" style="background:#102A43;"></span> Midnight Navy #102A43</span>
                    <span class="swatch-chip"><span class="swatch-box" style="background:#C9A76C;"></span> Executive Gold #C9A76C</span>
                    <span class="swatch-chip"><span class="swatch-box" style="background:#FFFFFF;"></span> White #FFFFFF</span>
                </div>
            </div>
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

<!-- 7. Consultation & Client Discovery Section -->
<section class="section" id="consultation">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Request a Consultation</span>
            <h2 class="section-title">Start With a Structured Scope &amp; Readiness Review</h2>
            <p class="section-subtitle">
                Share your operational goals below. Our US account team will schedule a discovery call to evaluate
                workflows, time-zone overlap, data classification, and pilot readiness.
            </p>
        </div>

        <div class="consultation-layout">
            <aside class="consultation-aside">
                <span class="eyebrow-tag eyebrow-tag--light">Client Onboarding Path</span>
                <h3>What Happens Next</h3>
                <ul class="aside-list">
                    <li>
                        <span class="hub-badge">01</span>
                        <div>
                            <strong>Discovery Call (BD-012)</strong>
                            Review required tasks, headcount, tools, and whether workflows involve ordinary or regulated data.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">02</span>
                        <div>
                            <strong>Tailored Proposal &amp; Pilot Plan (BD-007)</strong>
                            Receive transparent monthly USD pricing, coverage hours, and defined SLA measurements.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">03</span>
                        <div>
                            <strong>Contractual &amp; Security Sign-Off</strong>
                            Execute MSA, SOW, DPA, and Offshore Workforce Authorization prior to credential provisioning.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">04</span>
                        <div>
                            <strong>Supervised Launch &amp; Monthly QA</strong>
                            Dedicated Ghana-based specialists deploy after simulated competency sign-off.
                        </div>
                    </li>
                </ul>

                <div class="aside-contact-box">
                    <p style="margin-bottom: 0.45rem;"><strong>Direct Inquiries:</strong><br>
                        <a href="mailto:<?= e($config['contact']['general_email']) ?>"><?= e($config['contact']['general_email']) ?></a>
                    </p>
                    <p style="margin-bottom: 0; color: var(--slate-300); font-size: 0.82rem;">
                        <?= e($config['contact']['us_entity_hub']) ?><br>
                        <?= e($config['contact']['ghana_delivery_hub']) ?>
                    </p>
                </div>
            </aside>

            <div>
                <?php require __DIR__ . '/includes/consultation-form.php'; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
