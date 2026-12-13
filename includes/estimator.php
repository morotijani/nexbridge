<?php
declare(strict_types=1);
/**
 * Reusable Interactive Monthly Team Scope Estimator (Based on BD-006 Client Pricing Schedule)
 */
$config = site_config();
$estimatorMode = $estimatorMode ?? 'home';
?>
<div class="estimator-panel" id="estimator">
    <div class="estimator-grid">
        <div>
            <span class="eyebrow-tag eyebrow-tag--light">BD-006 Indicative Rate Estimator</span>
            <h3>Configure Your Managed Team Scope</h3>
            <p class="estimator-lead">
                Estimate monthly recurring investment based on our proposed base schedule. Adjust specialist
                counts below to preview a customized SOW baseline and carry it directly into your discovery request.
            </p>

            <div class="estimator-controls">
                <?php foreach ($config['services'] as $idx => $svc): ?>
                    <div
                        class="role-counter-row"
                        data-role-id="<?= e($svc['id']) ?>"
                        data-role-name="<?= e($svc['name']) ?>"
                        data-role-rate="<?= (int) $svc['rate'] ?>"
                    >
                        <div class="role-info">
                            <strong><?= e($svc['name']) ?></strong>
                            <span><?= e($svc['rate_label']) ?> / specialist / month</span>
                        </div>
                        <div class="counter-widget">
                            <button
                                type="button"
                                class="counter-btn"
                                data-action="dec"
                                aria-label="Decrease <?= e($svc['name']) ?> count"
                            >&minus;</button>
                            <span class="counter-val" data-count><?= $idx === 0 ? '1' : '0' ?></span>
                            <button
                                type="button"
                                class="counter-btn"
                                data-action="inc"
                                aria-label="Increase <?= e($svc['name']) ?> count"
                            >+</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="estimator-summary-box">
            <span class="summary-kicker">Indicative Monthly Investment</span>
            <div class="summary-total">
                <span id="estimatorTotal">$1,500</span> <small>/ month</small>
            </div>
            <div class="summary-breakdown" id="estimatorBreakdown">
                <div><strong>1 specialist</strong> selected</div>
                <div>&bull; 1 &times; Administrative Support ($1,500)</div>
            </div>

            <button
                type="button"
                class="btn btn-primary btn-block"
                id="applyEstimateBtn"
                data-target-mode="<?= e($estimatorMode) ?>"
                data-contact-url="<?= e(base_url('contact.php#consultation')) ?>"
            >
                Apply Scope to Consultation Request
            </button>
            <p class="summary-disclaimer">
                Indicative rates per BD-006 Client Pricing Schedule. Final commercial terms, scheduled hours,
                taxes, and specialized workflows are confirmed in a signed SOW prior to launch.
            </p>
        </div>
    </div>
</div>
