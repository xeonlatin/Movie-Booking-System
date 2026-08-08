/* CineMax Admin Panel — JavaScript */

// ── Sidebar Toggle ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const sidebar       = document.querySelector('.sidebar');
  const mainContent   = document.querySelector('.main-content');
  const toggleBtn     = document.getElementById('sidebarToggle');
  const mobileOverlay = document.getElementById('mobileOverlay');
  const isMobile = () => window.innerWidth <= 768;

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      if (isMobile()) {
        sidebar.classList.toggle('mobile-open');
        mobileOverlay.classList.toggle('show');
      } else {
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
        localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
      }
    });
  }

  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', function () {
      sidebar.classList.remove('mobile-open');
      mobileOverlay.classList.remove('show');
    });
  }

  // Restore sidebar state on desktop
  if (!isMobile() && localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar && sidebar.classList.add('collapsed');
    mainContent && mainContent.classList.add('expanded');
  }

  // ── Active sidebar link ──
  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar-item a').forEach(link => {
    if (link.getAttribute('href') && currentPath.endsWith(link.getAttribute('href').replace(/^.*\//, ''))) {
      link.classList.add('active');
    }
  });

  // ── Table live search ──
  const tableSearch = document.getElementById('tableSearch');
  if (tableSearch) {
    tableSearch.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
      updateTableCount();
    });
  }

  // ── Filter selects ──
  document.querySelectorAll('.filter-select').forEach(sel => {
    sel.addEventListener('change', function () {
      filterTable();
    });
  });

  function filterTable() {
    const statusSel = document.getElementById('statusFilter');
    const status    = statusSel ? statusSel.value.toLowerCase() : '';
    const query     = document.getElementById('tableSearch') ? document.getElementById('tableSearch').value.toLowerCase() : '';

    document.querySelectorAll('tbody tr').forEach(row => {
      const text = row.textContent.toLowerCase();
      const matchText   = !query  || text.includes(query);
      const matchStatus = !status || row.dataset.status === status || text.includes(status);
      row.style.display = (matchText && matchStatus) ? '' : 'none';
    });
    updateTableCount();
  }

  function updateTableCount() {
    const counter = document.getElementById('rowCount');
    if (counter) {
      const visible = document.querySelectorAll('tbody tr:not([style*="display: none"])').length;
      counter.textContent = visible;
    }
  }

  // ── Profile dropdown click toggle ──
  document.querySelectorAll('.dropdown > .topbar-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      this.closest('.dropdown').classList.toggle('open');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.dropdown.open').forEach(d => d.classList.remove('open'));
  });

  // ── Delete confirm modal ──
  document.querySelectorAll('[data-delete]').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const rawHref = this.getAttribute('href');
      const href  = (rawHref && rawHref !== '#') ? rawHref : this.dataset.href;
      const label = this.dataset.delete || 'this item';
      showDeleteModal(href, label);
    });
  });

  // ── Avatar preview ──
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');
  if (avatarInput && avatarPreview) {
    avatarInput.addEventListener('change', function () {
      if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => avatarPreview.src = e.target.result;
        reader.readAsDataURL(this.files[0]);
      }
    });
  }

  // ── Password strength ──
  const pwInput = document.getElementById('new_password');
  const pwBar   = document.getElementById('pwStrengthBar');
  const pwText  = document.getElementById('pwStrengthText');
  if (pwInput && pwBar) {
    pwInput.addEventListener('input', function () {
      const strength = getPasswordStrength(this.value);
      const colors = ['#e50914','#f5a623','#46d369','#46d369'];
      const labels = ['Weak','Fair','Good','Strong'];
      const pct    = [25, 50, 75, 100];
      pwBar.style.width     = (this.value ? pct[strength] : 0) + '%';
      pwBar.style.background = colors[strength];
      if (pwText) pwText.textContent = this.value ? labels[strength] : '';
    });
  }

  // ── Password eye toggle ──
  document.querySelectorAll('.pw-eye').forEach(eye => {
    eye.addEventListener('click', function () {
      const input = this.closest('.pw-wrap').querySelector('input');
      if (input.type === 'password') {
        input.type = 'text';
        this.classList.remove('fa-eye'); this.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        this.classList.remove('fa-eye-slash'); this.classList.add('fa-eye');
      }
    });
  });

  // ── Form confirm dirty ──
  let formChanged = false;
  document.querySelectorAll('form.dirty-track input, form.dirty-track select, form.dirty-track textarea').forEach(el => {
    el.addEventListener('change', () => formChanged = true);
  });
  window.addEventListener('beforeunload', e => {
    if (formChanged) { e.preventDefault(); e.returnValue = ''; }
  });
  document.querySelectorAll('form.dirty-track').forEach(f => {
    f.addEventListener('submit', () => formChanged = false);
  });

  // Show URL-based flash
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('success')) showToast(decodeURIComponent(urlParams.get('success')), 'success');
  if (urlParams.get('error'))   showToast(decodeURIComponent(urlParams.get('error')),   'error');
});

// ── Delete Modal ────────────────────────────────────────
function showDeleteModal(href, label) {
  const overlay = document.getElementById('deleteModal');
  const msg     = document.getElementById('deleteModalMsg');
  const confirm = document.getElementById('deleteConfirmBtn');
  if (!overlay) return;
  if (msg) msg.textContent = `Are you sure you want to delete "${label}"? This cannot be undone.`;
  if (confirm) {
    confirm.onclick = () => { window.location.href = href; };
  }
  overlay.classList.add('show');
}
function closeDeleteModal() {
  const overlay = document.getElementById('deleteModal');
  if (overlay) overlay.classList.remove('show');
}

// ── Toast ────────────────────────────────────────────────
function showToast(message, type = 'success', title = '') {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
  const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<i class="fas ${icons[type] || icons.info} toast-icon"></i>
    <div class="toast-msg"><strong>${title || titles[type]}</strong>${message}</div>`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 4200);
}

// ── Password Strength ───────────────────────────────────
function getPasswordStrength(pw) {
  let score = 0;
  if (pw.length >= 6)  score++;
  if (pw.length >= 10) score++;
  if (/[A-Z]/.test(pw) && /[0-9]/.test(pw)) score++;
  return Math.min(score, 3);
}

// ── Confirm dialog shortcut ─────────────────────────────
function confirmAction(msg, href) {
  if (confirm(msg)) window.location.href = href;
}
