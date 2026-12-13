<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'Security, Privacy & Compliance Governance | ' . $config['brand']['display_name'];
$pageDescription = 'Review NexBridge technical security baseline, MFA and endpoint encryption standards, cross-border DPA framework, AI acceptable use rules, and business continuity planning.';
$currentPage = 'security';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">Volumes 02, 05, 06, 08, 09 &amp; 10</span>
        <h1>Security Baseline, Cross-Border Privacy &amp; Operational Resilience</h1>
        <p class="lead">
            NexBridge embeds security, legal compliance, and continuity gates before any specialist receives access
            to client tools—paired with strict honesty about readiness assessments versus issued certifications.
        </p>
    </div>
</section>

<!-- Technical Security Controls -->
<section class="section" id="security-baseline">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow-tag">Section 08 &amp; Division D Policies</span>
            <h2 class="section-title">Technical Security &amp; Access Control Baseline</h2>
            <p class="section-subtitle">
                Security controls are enforced at the device, identity, and network layers prior to client deployment
                and audited quarterly or immediately upon any role change.
            </p>
        </div>

        <div class="grid-3">
            <div class="card">
                <div class="icon-box icon-box--navy" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>
                    </svg>
                </div>
                <h3>Managed &amp; Encrypted Endpoints</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    All operational workstations are enrolled in device management with full-disk encryption, endpoint
                    protection, automatic screen locking, and managed patching. Unapproved removable media and
                    local client-data downloads are restricted.
                </p>
            </div>

            <div class="card">
                <div class="icon-box icon-box--navy" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h3>MFA, Least Privilege &amp; Zero Spoofing</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Unique individual accounts and multi-factor authentication (MFA) are mandatory; shared credentials
                    are prohibited. Access is reviewed quarterly, revoked immediately at departure, and workers are
                    strictly prohibited from masking offshore locations via VPN.
                </p>
            </div>

            <div class="card">
                <div class="icon-box icon-box--navy" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <h3>Vulnerability &amp; Incident Playbooks</h3>
                <p style="color: var(--slate-600); margin-bottom: 0;">
                    Weekly vulnerability assessments enforce remediation targets of 72 hours (or isolation) for actively
                    exploited critical flaws, 7 days for other critical issues, and 30 days for high issues—with a
                    24-hour client incident notification SLA.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Data Protection, DPA & AI Governance -->
<section class="section section--offwhite" id="privacy-dpa">
    <div class="container">
        <div class="grid-2">
            <div class="card">
                <span class="eyebrow-tag">Section 07 &amp; Division E</span>
                <h3>Cross-Border Data Processing &amp; Offshore Authorization</h3>
                <p style="color: var(--slate-600);">
                    Every client engagement operates under a written Data Processing Agreement (DPA) and explicit
                    <strong>Offshore Workforce Authorization (LEG-006)</strong> listing approved countries, systems,
                    data categories, retention periods, and authorized personnel.
                </p>
                <ul class="deliverables-list" style="margin-bottom: 0;">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Processed solely on documented client instructions—no secondary use or data sale</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Assessed against Ghana Data Protection Act (Act 843) and applicable US state privacy terms</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Formal Data Return &amp; Secure Destruction Certification (LEG-020) upon contract exit</span>
                    </li>
                </ul>
            </div>

            <div class="card">
                <span class="eyebrow-tag">Policy D-10 &amp; SEC-016</span>
                <h3>Artificial Intelligence Acceptable Use &amp; Monitoring Ethics</h3>
                <p style="color: var(--slate-600);">
                    NexBridge maintains strict guardrails on generative AI and workplace monitoring to protect client
                    confidentiality and employee dignity simultaneously:
                </p>
                <ul class="deliverables-list" style="margin-bottom: 0;">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Only client-approved AI services may be used—confidential or personal data is prohibited in public AI tools</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Mandatory human verification of any AI-assisted output before client delivery</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Proportionate, disclosed work-system logging only—zero covert webcam or personal account monitoring</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Business Continuity & Readiness Disclosure -->
<section class="section" id="continuity">
    <div class="container">
        <div class="grid-2" style="align-items: start;">
            <div>
                <span class="eyebrow-tag">Volume 09 | Business Continuity</span>
                <h2 class="section-title">Redundancy &amp; Continuity Engineered for Ghana Operations</h2>
                <p style="color: var(--slate-600);">
                    Continuity planning is built directly into day-to-day infrastructure and staffing reserves:
                </p>
                <ul class="deliverables-list">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Dual Power &amp; ISP Failover (BCP-004):</strong> Alternate power sources, backup ISP connectivity, and verified alternate secure workspaces.</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Emergency Workforce Coverage (BCP-005):</strong> Cross-trained backup specialists activated only with prior client approval and security authorization.</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Twice-Yearly Testing (BCP-010):</strong> Semi-annual continuity and backup restoration drills with documented gap closure.</span>
                    </li>
                </ul>
            </div>

            <div class="card" style="background: var(--navy-900); color: var(--white); border-color: var(--gold-500);">
                <span class="eyebrow-tag eyebrow-tag--light">SEC-020 / SEC-021 Truthful Posture</span>
                <h3 style="color: var(--white);">Readiness vs. Certification Transparency</h3>
                <p style="color: var(--slate-300);">
                    In strict alignment with our internal governance standards (Policies SEC-020, SEC-021, and BD-002),
                    NexBridge never represents third-party attestations before an independent audit certificate is issued.
                </p>
                <p style="color: var(--slate-300); margin-bottom: 1.35rem;">
                    Our internal documentation suite maps controls toward <strong>SOC 2 Trust Services Criteria</strong>
                    and <strong>ISO 27001 ISMS readiness</strong> while enforcing signed client security schedules,
                    quarterly internal audits, and independent pre-launch verification on every engagement.
                </p>
                <a href="<?= e(base_url('contact.php#consultation')) ?>" class="btn btn-primary">
                    Request Security Due Diligence Review
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
