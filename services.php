<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'Services, SLA Framework & Pricing | ' . $config['brand']['display_name'];
$pageDescription = 'Explore NexBridge managed remote Administrative Support ($1,500/mo), Recruitment Support ($1,800/mo), and Customer Support ($2,000/mo) with defined SLAs and risk boundaries.';
$currentPage = 'services';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">Managed Service Catalog &amp; Commercial Schedule</span>
        <h1>Defined Scopes, Predictable Monthly Rates &amp; Measurable SLAs</h1>
        <p class="lead">
            Every engagement operates under a signed Statement of Work (SOW) with explicit task lists,
            disclosed Ghana delivery locations, weekly supervisor oversight, and monthly performance reporting.
        </p>
    </div>
</section>

<!-- Core Services Deep Dive -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Initial Launch Services</span>
            <h2 class="section-title">Three Dedicated Managed Service Tracks</h2>
            <p class="section-subtitle">
                Designed for US SMEs (10–250 staff) seeking consistent operational capacity without cross-border
                employer setup or unverified contractor risk.
            </p>
        </div>

        <div class="grid-3">
            <?php foreach ($config['services'] as $idx => $service): ?>
                <article class="card service-card <?= $idx === 1 ? 'is-featured' : '' ?>" id="<?= e($service['id']) ?>">
                    <div class="service-card-top">
                        <span class="service-code"><?= e($service['code']) ?></span>
                        <span class="service-badge">Recurring SOW</span>
                    </div>
                    <h3><?= e($service['name']) ?></h3>
                    <div class="service-price-row">
                        <span class="service-price"><?= e($service['rate_label']) ?></span>
                        <span class="service-unit"><?= e($service['unit']) ?></span>
                    </div>
                    <p class="service-summary"><?= e($service['summary']) ?></p>

                    <p style="font-size: 0.84rem; color: var(--navy-800); margin-bottom: 0.85rem;">
                        <strong>Best fit:</strong> <?= e($service['ideal_for']) ?>
                    </p>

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
                        <strong>Explicit Boundary:</strong> <?= e($service['boundaries']) ?>
                    </div>

                    <a href="<?= e(base_url('contact.php?service=' . urlencode($service['id']) . '#consultation')) ?>" class="btn btn-navy btn-block">
                        Scope This Service
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <?php
        $estimatorMode = 'services';
        require __DIR__ . '/includes/estimator.php';
        ?>
    </div>
</section>

<!-- SLA Measurement & Escalation Governance (Section 06) -->
<section class="section section--offwhite" id="sla-framework">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Section 06 | Service Level Agreement</span>
            <h2 class="section-title">Transparent Performance Metrics &amp; Remediation Controls</h2>
            <p class="section-subtitle">
                Before launch, each Statement of Work establishes baseline exclusions, sampling methods, evidence
                sources, and reporting cadence—reviewed weekly by supervisors and delivered monthly to clients.
            </p>
        </div>

        <div class="grid-4" style="margin-bottom: 2rem;">
            <?php foreach ($config['sla_metrics'] as $metric): ?>
                <div class="sla-card">
                    <div class="sla-value"><?= e($metric['value']) ?></div>
                    <div class="sla-label"><?= e($metric['label']) ?></div>
                    <div class="sla-formula"><?= e($metric['formula']) ?></div>
                    <p class="sla-detail"><?= e($metric['detail']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="grid-3">
            <div class="card">
                <h3>Weekly Supervisor Audits</h3>
                <p style="margin-bottom: 0; color: var(--slate-600);">
                    Every Ghana-based team reports to an assigned operational supervisor who checks attendance,
                    workload balance, and deliverable quality samples weekly.
                </p>
            </div>
            <div class="card">
                <h3>Monthly Client Scorecards</h3>
                <p style="margin-bottom: 0; color: var(--slate-600);">
                    Clients receive monthly QA and SLA summaries tracking availability, sampled accuracy,
                    response times, and coaching actions.
                </p>
            </div>
            <div class="card">
                <h3>Corrective Action (CAPA)</h3>
                <p style="margin-bottom: 0; color: var(--slate-600);">
                    Missed SLA targets trigger formal root-cause analysis, corrective planning, and independent
                    effectiveness retesting—never altered time records.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Gated Regulated Verticals (Section 10 & Policy F-06 / J-01..J-05) -->
<section class="section" id="gated-sectors">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Section 10 | Launch Gates &amp; Exclusions</span>
            <h2 class="section-title">Gated Regulated Sectors Require Specialist Clearance</h2>
            <p class="section-subtitle">
                To protect clients and personnel, NexBridge separates ordinary administrative, recruitment, and
                customer support scopes from regulated data environments. Regulated engagements launch only after
                counsel, security, compliance, and client approvals are formally documented.
            </p>
        </div>

        <div class="grid-2">
            <?php foreach ($config['gated_sectors'] as $gate): ?>
                <div class="card">
                    <span class="gate-pill"><?= e($gate['gate']) ?></span>
                    <h3><?= e($gate['sector']) ?></h3>
                    <p style="margin-bottom: 0; color: var(--slate-600);"><?= e($gate['requirements']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
