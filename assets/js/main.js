/* ==========================================================================
   NexBridge Global Solutions - Interactive UI Logic
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initStickyHeader();
  initMobileNav();
  initScopeEstimator();
  initQueryPrefill();
  initFaqAccordion();
  initConsultationForm();
});

function initStickyHeader() {
  const header = document.getElementById('siteHeader');
  if (!header) return;

  const onScroll = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 12);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

function initMobileNav() {
  const toggleBtn = document.getElementById('mobileMenuToggle');
  const drawer = document.getElementById('mobileDrawer');
  if (!toggleBtn || !drawer) return;

  const setOpen = (open) => {
    toggleBtn.setAttribute('aria-expanded', String(open));
    drawer.hidden = !open;
  };

  toggleBtn.addEventListener('click', () => {
    const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
    setOpen(!isOpen);
  });

  drawer.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && toggleBtn.getAttribute('aria-expanded') === 'true') {
      setOpen(false);
      toggleBtn.focus();
    }
  });
}

function initScopeEstimator() {
  const panel = document.getElementById('estimator');
  if (!panel) return;

  const rows = Array.from(panel.querySelectorAll('.role-counter-row'));
  const totalEl = document.getElementById('estimatorTotal');
  const breakdownEl = document.getElementById('estimatorBreakdown');
  const applyBtn = document.getElementById('applyEstimateBtn');

  const formatUsd = (num) => '$' + num.toLocaleString('en-US');

  const getState = () => {
    let totalCost = 0;
    let totalHeadcount = 0;
    const lines = [];

    rows.forEach((row) => {
      const countEl = row.querySelector('[data-count]');
      const count = Math.max(0, parseInt(countEl.textContent || '0', 10));
      const rate = parseInt(row.dataset.roleRate || '0', 10);
      const name = row.dataset.roleName || '';
      const id = row.dataset.roleId || '';

      totalHeadcount += count;
      totalCost += count * rate;

      if (count > 0) {
        lines.push({ id, name, count, rate, subtotal: count * rate });
      }
    });

    return { totalCost, totalHeadcount, lines };
  };

  const render = () => {
    const { totalCost, totalHeadcount, lines } = getState();
    if (totalEl) {
      totalEl.textContent = formatUsd(totalCost);
    }

    if (breakdownEl) {
      if (totalHeadcount === 0) {
        breakdownEl.innerHTML = '<div>Select at least 1 specialist to preview your monthly SOW estimate.</div>';
      } else {
        const plural = totalHeadcount === 1 ? 'specialist' : 'specialists';
        const itemsHtml = lines
          .map((l) => `<div>&bull; ${l.count} &times; ${escapeHtml(l.name)} (${formatUsd(l.subtotal)})</div>`)
          .join('');
        breakdownEl.innerHTML = `<div><strong>${totalHeadcount} ${plural}</strong> selected</div>${itemsHtml}`;
      }
    }

    if (applyBtn) {
      applyBtn.disabled = totalHeadcount === 0;
    }
  };

  rows.forEach((row) => {
    const countEl = row.querySelector('[data-count]');
    row.querySelectorAll('.counter-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const current = parseInt(countEl.textContent || '0', 10);
        const next = btn.dataset.action === 'inc' ? Math.min(25, current + 1) : Math.max(0, current - 1);
        countEl.textContent = String(next);
        render();
      });
    });
  });

  if (applyBtn) {
    applyBtn.addEventListener('click', () => {
      const state = getState();
      if (state.totalHeadcount === 0) return;

      const summaryParts = state.lines.map((l) => `${l.count}x ${l.name}`);
      const summaryText = `${state.totalHeadcount} specialist(s): ${summaryParts.join(', ')} (~${formatUsd(state.totalCost)}/mo)`;
      const primaryTrack = state.lines.length > 1 ? 'multi' : state.lines[0].id;

      if (applyBtn.dataset.targetMode === 'home') {
        applyEstimateToForm(summaryText, primaryTrack, state.totalHeadcount);
        const consultSection = document.getElementById('consultation');
        if (consultSection) {
          consultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      } else {
        const contactUrl = applyBtn.dataset.contactUrl || 'contact.php#consultation';
        const [base, hash] = contactUrl.split('#');
        const url = new URL(base, window.location.href);
        url.searchParams.set('service', primaryTrack);
        url.searchParams.set('estimate', summaryText);
        url.searchParams.set('headcount', String(state.totalHeadcount));
        if (hash) url.hash = hash;
        window.location.href = url.toString();
      }
    });
  }

  render();
}

function applyEstimateToForm(summaryText, trackId, headcount) {
  const summaryInput = document.getElementById('estimatorSummaryInput');
  const badge = document.getElementById('formEstimatorBadge');
  const badgeText = document.getElementById('formEstimatorBadgeText');
  const serviceSelect = document.getElementById('service_focus');
  const teamSelect = document.getElementById('team_size');

  if (summaryInput && summaryText) {
    summaryInput.value = summaryText;
  }
  if (badge && badgeText && summaryText) {
    badgeText.textContent = summaryText;
    badge.hidden = false;
  }

  if (serviceSelect && trackId) {
    const map = {
      'admin-support': 'Administrative Support ($1,500/mo)',
      'recruitment-support': 'Recruitment Support ($1,800/mo)',
      'customer-support': 'Customer Support ($2,000/mo)',
      'multi': 'Multi-Function Dedicated Team',
    };
    if (map[trackId]) {
      serviceSelect.value = map[trackId];
    }
  }

  if (teamSelect && headcount) {
    if (headcount <= 2) {
      teamSelect.value = '1-2 Specialists (10-50 Staff SME)';
    } else if (headcount <= 5) {
      teamSelect.value = '3-5 Specialists (50-150 Staff SME)';
    } else {
      teamSelect.value = '6+ Specialists (150-250+ Staff SME)';
    }
  }
}

function initQueryPrefill() {
  const form = document.getElementById('consultationForm');
  if (!form) return;

  const params = new URLSearchParams(window.location.search);
  const service = params.get('service') || '';
  const estimate = params.get('estimate') || '';
  const headcount = parseInt(params.get('headcount') || '0', 10);

  if (service || estimate) {
    applyEstimateToForm(estimate, service, headcount);
  }
}

function initFaqAccordion() {
  const triggers = document.querySelectorAll('.faq-trigger');
  if (!triggers.length) return;

  triggers.forEach((btn) => {
    btn.addEventListener('click', () => {
      const panelId = btn.getAttribute('aria-controls');
      const panel = panelId ? document.getElementById(panelId) : null;
      const expanded = btn.getAttribute('aria-expanded') === 'true';

      btn.setAttribute('aria-expanded', String(!expanded));
      if (panel) {
        panel.hidden = expanded;
      }
    });
  });
}

function initConsultationForm() {
  const form = document.getElementById('consultationForm');
  if (!form) return;

  const submitBtn = document.getElementById('submitConsultationBtn');
  const btnText = submitBtn ? submitBtn.querySelector('.btn-text') : null;
  const spinner = submitBtn ? submitBtn.querySelector('.btn-spinner') : null;
  const feedback = document.getElementById('consultationFeedback');

  const showFeedback = (isSuccess, text) => {
    if (!feedback) return;
    feedback.hidden = false;
    feedback.className = 'form-feedback ' + (isSuccess ? 'is-success' : 'is-error');
    feedback.textContent = text;
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      showFeedback(false, 'Please complete all required fields and confirmations before submitting.');
      return;
    }

    if (submitBtn) submitBtn.disabled = true;
    if (btnText) btnText.textContent = 'Submitting Request...';
    if (spinner) spinner.hidden = false;
    if (feedback) feedback.hidden = true;

    try {
      const formData = new FormData(form);
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json',
        },
      });

      const data = await response.json();
      if (!response.ok || !data.ok) {
        showFeedback(false, data.error || 'We could not process your request. Please check your entries.');
      } else {
        showFeedback(true, data.message || 'Discovery request submitted successfully.');
        form.reset();
        const badge = document.getElementById('formEstimatorBadge');
        const summaryInput = document.getElementById('estimatorSummaryInput');
        if (badge) badge.hidden = true;
        if (summaryInput) summaryInput.value = '';
      }
    } catch (err) {
      showFeedback(false, 'Network or server error while submitting. Please verify your connection or email us directly.');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
      if (btnText) btnText.textContent = 'Submit Discovery Request';
      if (spinner) spinner.hidden = true;
    }
  });
}

function escapeHtml(str) {
  return String(str)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}
