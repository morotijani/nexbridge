<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
$config = site_config();

$pageTitle = 'Request a Consultation & Discovery | ' . $config['brand']['display_name'];
$pageDescription = 'Schedule a structured discovery consultation with NexBridge Global Solutions to scope remote administrative, recruitment, or customer support teams from Ghana.';
$currentPage = 'contact';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow-tag eyebrow-tag--light">Client Discovery &amp; Consultation</span>
        <h1>Scope Your Dedicated Remote Operations Team</h1>
        <p class="lead">
            Submit your operational requirements below to schedule a discovery call. We provide clear USD pricing,
            disclosed Ghana delivery locations, and tailored SOW scoping prior to any commitment.
        </p>
    </div>
</section>

<section class="section" id="consultation">
    <div class="container">
        <div class="consultation-layout">
            <aside class="consultation-aside">
                <span class="eyebrow-tag eyebrow-tag--light">Engagement Structure</span>
                <h3>Before We Begin</h3>
                <ul class="aside-list">
                    <li>
                        <span class="hub-badge">USD</span>
                        <div>
                            <strong>Predictable Monthly Pricing</strong>
                            Admin Support from $1,500/mo, Recruitment Support from $1,800/mo, Customer Support from $2,000/mo.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">MSA</span>
                        <div>
                            <strong>Contractual Protections</strong>
                            Every engagement is governed by signed MSA, SOW, SLA, Mutual NDA, DPA, and Offshore Workforce Authorization.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">IP</span>
                        <div>
                            <strong>Client IP Assignment</strong>
                            Upon payment, NexBridge assigns transferable rights in agreed deliverables to the client under LEG-008.
                        </div>
                    </li>
                    <li>
                        <span class="hub-badge">NO PHI</span>
                        <div>
                            <strong>Data Boundary Notice</strong>
                            Do not transmit PHI, payment card numbers, or confidential legal files via this discovery form.
                        </div>
                    </li>
                </ul>

                <div class="aside-contact-box">
                    <p style="margin-bottom: 0.45rem;">
                        <strong>General Inquiries:</strong><br>
                        <a href="mailto:<?= e($config['contact']['general_email']) ?>"><?= e($config['contact']['general_email']) ?></a>
                    </p>
                    <p style="margin-bottom: 0.45rem;">
                        <strong>Privacy &amp; Security:</strong><br>
                        <a href="mailto:<?= e($config['contact']['privacy_email']) ?>"><?= e($config['contact']['privacy_email']) ?></a>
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

<!-- Client FAQ Accordion -->
<section class="section section--offwhite" id="faq">
    <div class="container">
        <div class="section-header section-header--center">
            <span class="eyebrow-tag">Frequently Asked Questions</span>
            <h2 class="section-title">How Cross-Border Managed Delivery Works</h2>
        </div>

        <div class="faq-list" style="max-width: 840px; margin-inline: auto;">
            <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="true" aria-controls="faq-1">
                    <span>How are US clients contracted and billed?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-panel" id="faq-1">
                    American clients contract directly with NexBridge's US entity under a Master Services Agreement (MSA)
                    and Statement of Work (SOW), with straightforward monthly USD invoicing matched to approved hours
                    and deliverables. NexBridge handles all Ghana payroll, statutory SSNIT pension contributions, and local HR.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-2">
                    <span>Does NexBridge relocate workers or sponsor US visas?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-panel" id="faq-2" hidden>
                    No. NexBridge operates a transparent Ghana-based managed service workforce aligned to US business
                    hours. No relocation or US immigration sponsorship is assumed, and offshore locations are always
                    explicitly disclosed and authorized in writing before live access.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-3">
                    <span>Who owns intellectual property created during service delivery?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-panel" id="faq-3" hidden>
                    Under our Intellectual Property Ownership provisions (LEG-008 &amp; Section 05), upon payment NexBridge
                    assigns transferable rights in agreed deliverables to the client to the extent legally assignable,
                    backed by upstream employee IP assignments while retaining pre-existing provider tools.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-4">
                    <span>Can NexBridge handle healthcare (HIPAA) or payment card workflows?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-panel" id="faq-4" hidden>
                    Not under ordinary baseline administrative scope. Healthcare PHI, financial credentials, payment card
                    data, legal support, and government work are gated separately under Section 10 and require dedicated
                    legal counsel review, executed BAAs or PCI/GLBA safeguards, specialized training, and compliance approval.
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-5">
                    <span>What happens if a client engagement ends or a specialist needs replacement?</span>
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-panel" id="faq-5" hidden>
                    Upon exit, NexBridge revokes all client credentials, completes secure handover, and returns or
                    securely destroys client data with formal certification (LEG-020), subject to any legal holds.
                    For continuity, trained backup staff can be transitioned following client competency and access approval.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
