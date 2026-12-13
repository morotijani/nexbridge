<?php
declare(strict_types=1);
/**
 * Reusable Client Discovery & Consultation Form (Based on BD-012 Client Discovery Questionnaire)
 */
$config = site_config();
$csrfToken = csrf_token();
?>
<form
    class="discovery-form"
    id="consultationForm"
    action="<?= e(base_url('api/consultation.php')) ?>"
    method="POST"
    novalidate
>
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <input type="hidden" name="estimator_summary" id="estimatorSummaryInput" value="">

    <!-- Honeypot anti-spam field -->
    <div class="hp-field" aria-hidden="true">
        <label for="website_url">Leave blank</label>
        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
    </div>

    <div class="form-header-row">
        <div>
            <span class="eyebrow-tag">BD-012 Client Discovery Intake</span>
            <h3>Tell Us About Your Operational Needs</h3>
        </div>
        <div class="estimator-badge" id="formEstimatorBadge" hidden>
            <span class="badge-dot"></span>
            <span id="formEstimatorBadgeText"></span>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-field">
            <label for="full_name">Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" required placeholder="e.g., Jordan Vance" autocomplete="name">
        </div>

        <div class="form-field">
            <label for="work_email">Work Email <span class="req">*</span></label>
            <input type="email" id="work_email" name="work_email" required placeholder="name@company.com" autocomplete="email">
        </div>

        <div class="form-field">
            <label for="company_name">Company Name <span class="req">*</span></label>
            <input type="text" id="company_name" name="company_name" required placeholder="e.g., Summit Property Partners LLC" autocomplete="organization">
        </div>

        <div class="form-field">
            <label for="industry">Primary Industry <span class="req">*</span></label>
            <select id="industry" name="industry" required>
                <option value="">Select industry...</option>
                <option value="Property Management">Property Management</option>
                <option value="Recruitment / Staffing">Recruitment &amp; Talent Acquisition</option>
                <option value="B2B Services / Operations">B2B Services &amp; Operations</option>
                <option value="E-Commerce / SaaS Support">E-Commerce &amp; SaaS Support</option>
                <option value="Healthcare (Gated - Requires Clearance)">Healthcare (Gated — Separate Clearance)</option>
                <option value="Financial / Legal (Gated - Requires Clearance)">Financial / Legal (Gated — Separate Clearance)</option>
                <option value="Other">Other US SME Sector</option>
            </select>
        </div>

        <div class="form-field">
            <label for="service_focus">Primary Service Track <span class="req">*</span></label>
            <select id="service_focus" name="service_focus" required>
                <option value="">Select service...</option>
                <option value="Administrative Support ($1,500/mo)">Administrative Support (From $1,500/mo)</option>
                <option value="Recruitment Support ($1,800/mo)">Recruitment Support (From $1,800/mo)</option>
                <option value="Customer Support ($2,000/mo)">Customer Support (From $2,000/mo)</option>
                <option value="Multi-Function Dedicated Team">Multi-Function Managed Team</option>
            </select>
        </div>

        <div class="form-field">
            <label for="team_size">Company Headcount &amp; Roles Needed</label>
            <select id="team_size" name="team_size">
                <option value="1-2 Specialists (10-50 Staff SME)">1–2 Specialists (10–50 Staff SME)</option>
                <option value="3-5 Specialists (50-150 Staff SME)">3–5 Specialists (50–150 Staff SME)</option>
                <option value="6+ Specialists (150-250+ Staff SME)">6+ Specialists (150–250+ Staff SME)</option>
                <option value="5-Client Pilot Inquiry">Initial Pilot Scope Assessment</option>
            </select>
        </div>

        <div class="form-field">
            <label for="coverage_timezone">Preferred US Coverage Hours</label>
            <select id="coverage_timezone" name="coverage_timezone">
                <option value="EST (Eastern Standard Time)">US Eastern (EST/EDT)</option>
                <option value="CST (Central Standard Time)">US Central (CST/CDT)</option>
                <option value="MST (Mountain Standard Time)">US Mountain (MST/MDT)</option>
                <option value="PST (Pacific Standard Time)">US Pacific (PST/PDT)</option>
                <option value="Extended / Overlapping Shifts">Extended Multi-Zone Overlap</option>
            </select>
        </div>

        <div class="form-field">
            <label for="target_timeline">Target Launch Timeline</label>
            <select id="target_timeline" name="target_timeline">
                <option value="Within 30 days">Within 30 days (Standard Onboarding)</option>
                <option value="30-60 days">30–60 days</option>
                <option value="60-90 days">60–90 days / Quarterly Planning</option>
                <option value="Exploratory Discovery">Exploratory Discovery Only</option>
            </select>
        </div>
    </div>

    <div class="form-field form-field-full">
        <label for="workflow_notes">Key Tasks, Systems &amp; Scope Notes <span class="req">*</span></label>
        <textarea
            id="workflow_notes"
            name="workflow_notes"
            rows="4"
            required
            placeholder="Describe core workflows, tools (e.g., CRM, ATS, helpdesk), daily expectations, and any offshore data considerations..."
        ></textarea>
    </div>

    <div class="form-checkboxes">
        <label class="checkbox-label">
            <input type="checkbox" name="data_confirmation" id="data_confirmation" required>
            <span>
                I confirm this inquiry will <strong>not</strong> include sensitive personal, medical (PHI), or payment card data, and I acknowledge NexBridge operates a transparent Ghana-based managed workforce model.
            </span>
        </label>
        <label class="checkbox-label">
            <input type="checkbox" name="privacy_consent" id="privacy_consent" required>
            <span>
                I agree to the <a href="<?= e(base_url('privacy-policy.php')) ?>" target="_blank" rel="noopener">Website Privacy Policy</a> and understand no service contract exists until an MSA and SOW are executed.
            </span>
        </label>
    </div>

    <div class="form-actions-row">
        <button type="submit" class="btn btn-primary btn-lg" id="submitConsultationBtn">
            <span class="btn-text">Submit Discovery Request</span>
            <span class="btn-spinner" hidden aria-hidden="true"></span>
        </button>
        <p class="form-sla-note">Response target: within 1 US business day via Discovery Call scheduling.</p>
    </div>

    <div class="form-feedback" id="consultationFeedback" role="status" aria-live="polite" hidden></div>
</form>
