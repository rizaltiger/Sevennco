/* ==========================================================================
   Evoline Event Supplies — Laptop-First Admin POS & Dashboard Logic
   ========================================================================== */

const AUTH_SESSION_KEY = 'evoline_admin_logged_in';
let state = window.EvolineStore.loadLocalState();
let activeDraft = null;

function formatRp(n) {
  return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
}

function showToast(msg) {
  const c = document.getElementById('toast-container');
  const el = document.createElement('div');
  el.className = 'toast';
  el.textContent = msg;
  c.appendChild(el);
  setTimeout(() => el.remove(), 3200);
}

/* ==================== AUTH / LOGIN (Supabase sevenco_users) ==================== */
const authScreen = document.getElementById('auth-screen');
const appShell = document.getElementById('app-shell');
let currentUser = null;

function getLoggedUser() {
  try {
    const raw = sessionStorage.getItem(AUTH_SESSION_KEY);
    if (!raw) return null;
    const parsed = JSON.parse(raw);
    return parsed && parsed.email ? parsed : null;
  } catch {
    return null;
  }
}

function checkAuth() {
  currentUser = getLoggedUser();
  if (currentUser) {
    authScreen.classList.add('hidden');
    appShell.classList.remove('hidden');
    bootAdminApp();
  } else {
    authScreen.classList.remove('hidden');
    appShell.classList.add('hidden');
  }
}

document.getElementById('login-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const u = document.getElementById('login-user').value.trim();
  const p = document.getElementById('login-pass').value;
  const errEl = document.getElementById('login-error');
  const btn = document.getElementById('btn-login-submit');

  btn.disabled = true;
  btn.textContent = 'Memverifikasi...';
  errEl.classList.add('hidden');

  const res = await window.EvolineStore.loginWithSevencoUser(u, p);
  btn.disabled = false;
  btn.innerHTML = `<span class="material-symbols-rounded" style="font-size:18px;">login</span> Masuk ke Dashboard`;

  if (res.ok) {
    sessionStorage.setItem(AUTH_SESSION_KEY, JSON.stringify(res.user));
    checkAuth();
  } else {
    errEl.textContent = res.error || 'Login gagal.';
    errEl.classList.remove('hidden');
  }
});

document.getElementById('btn-logout').addEventListener('click', () => {
  sessionStorage.removeItem(AUTH_SESSION_KEY);
  currentUser = null;
  checkAuth();
});

// Lupa Password (Opsi 1: Kode Otorisasi Owner)
const loginFormEl = document.getElementById('login-form');
const forgotFormEl = document.getElementById('forgot-form');

document.getElementById('btn-open-forgot')?.addEventListener('click', () => {
  loginFormEl.classList.add('hidden');
  forgotFormEl.classList.remove('hidden');
  document.getElementById('forgot-msg').classList.add('hidden');
});

document.getElementById('btn-back-login')?.addEventListener('click', () => {
  forgotFormEl.classList.add('hidden');
  loginFormEl.classList.remove('hidden');
});

document.getElementById('btn-wa-owner-code')?.addEventListener('click', () => {
  const email = document.getElementById('forgot-user').value.trim() || '(isi email akun)';
  const msg = `Halo Owner Evoline, saya lupa password akun Admin POS (${email}). Mohon kirimkan Kode Otorisasi untuk reset password. Terima kasih.`;
  window.open(`https://wa.me/6285641402440?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
});

forgotFormEl?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const user = document.getElementById('forgot-user').value.trim();
  const newPass = document.getElementById('forgot-new-pass').value;
  const ownerCode = document.getElementById('forgot-owner-code').value;
  const msgEl = document.getElementById('forgot-msg');
  const btn = document.getElementById('btn-forgot-submit');

  btn.disabled = true;
  btn.textContent = 'Memproses...';
  msgEl.classList.add('hidden');

  const isAuthValid = await window.EvolineStore.verifyOwnerAuthCode(ownerCode);
  if (!isAuthValid) {
    btn.disabled = false;
    btn.textContent = 'Simpan Password';
    msgEl.style.color = '#dc2626';
    msgEl.textContent = 'Kode Otorisasi Owner tidak valid.';
    msgEl.classList.remove('hidden');
    return;
  }

  const res = await window.EvolineStore.updateSevencoPassword(user, newPass);
  btn.disabled = false;
  btn.textContent = 'Simpan Password';

  if (res.ok) {
    msgEl.style.color = '#16a34a';
    msgEl.textContent = 'Password berhasil diperbarui! Silakan login kembali.';
    msgEl.classList.remove('hidden');
    setTimeout(() => {
      forgotFormEl.classList.add('hidden');
      loginFormEl.classList.remove('hidden');
      document.getElementById('login-user').value = user;
    }, 1300);
  } else {
    msgEl.style.color = '#dc2626';
    msgEl.textContent = res.error || 'Gagal memperbarui password.';
    msgEl.classList.remove('hidden');
  }
});

/* ==================== SIDEBAR DRAWER (BAUR-STYLE AUTO-HIDE + HOVER EDGE) ==================== */
const adminSidebar = document.getElementById('admin-sidebar');
const sidebarBackdrop = document.getElementById('sidebar-backdrop');
const sidebarHoverZone = document.getElementById('sidebar-hover-zone');
const sidebarEdgePill = document.getElementById('sidebar-edge-pill');
let sidebarCloseTimer = null;

function toggleSidebar(forceOpen) {
  if (!adminSidebar || !sidebarBackdrop) return;
  if (sidebarCloseTimer) {
    clearTimeout(sidebarCloseTimer);
    sidebarCloseTimer = null;
  }
  const willOpen = typeof forceOpen === 'boolean' ? forceOpen : !adminSidebar.classList.contains('open');
  adminSidebar.classList.toggle('open', willOpen);
  sidebarBackdrop.classList.toggle('hidden', !willOpen);
  if (sidebarEdgePill) sidebarEdgePill.classList.toggle('hidden-pill', willOpen);
}

document.getElementById('btn-toggle-sidebar')?.addEventListener('click', () => toggleSidebar(true));
document.getElementById('btn-close-sidebar')?.addEventListener('click', () => toggleSidebar(false));
sidebarBackdrop?.addEventListener('click', () => toggleSidebar(false));
sidebarEdgePill?.addEventListener('click', () => toggleSidebar(true));

// Desktop hover: geser mouse ke kiri memunculkan menu, keluar dari sidebar menutup menu dengan grace delay
sidebarHoverZone?.addEventListener('mouseenter', () => {
  if (window.innerWidth > 768) toggleSidebar(true);
});
sidebarEdgePill?.addEventListener('mouseenter', () => {
  if (window.innerWidth > 768) toggleSidebar(true);
});
adminSidebar?.addEventListener('mouseenter', () => {
  if (sidebarCloseTimer) {
    clearTimeout(sidebarCloseTimer);
    sidebarCloseTimer = null;
  }
});
adminSidebar?.addEventListener('mouseleave', () => {
  if (window.innerWidth > 768) {
    sidebarCloseTimer = setTimeout(() => toggleSidebar(false), 180);
  }
});

function openTab(tabId) {
  toggleSidebar(false);
  if (currentUser && currentUser.accessRole !== 'owner' && (tabId === 'tab-analytics' || tabId === 'tab-settings')) {
    tabId = 'tab-pos';
  }
  document.querySelectorAll('.nav-item').forEach((btn) => {
    btn.classList.toggle('active', btn.getAttribute('data-tab') === tabId);
  });
  document.querySelectorAll('.admin-tab').forEach((sec) => sec.classList.add('hidden'));
  document.getElementById(tabId).classList.remove('hidden');

  if (tabId === 'tab-analytics') renderAnalytics();
  if (tabId === 'tab-pos') renderPos();
  if (tabId === 'tab-orders') renderOrders();
  if (tabId === 'tab-inventory') renderInventory();
  if (tabId === 'tab-packing') renderPackingRules();
  if (tabId === 'tab-pricelist') renderPricelistDb();
  if (tabId === 'tab-settings') renderSettings();
}

document.querySelectorAll('.nav-item').forEach((btn) => {
  btn.addEventListener('click', () => openTab(btn.getAttribute('data-tab')));
});

/* ==================== SUPABASE SYNC ==================== */
async function refreshSupabaseSync() {
  const dot = document.getElementById('sync-dot');
  const lbl = document.getElementById('sync-label');

  if (!window.EvolineStore.isSupabaseConfigured()) {
    dot.classList.add('local');
    lbl.textContent = 'Mode Lokal (Klik atur Supabase Seven&Co)';
    return;
  }

  lbl.textContent = 'Menyinkronkan Supabase...';
  const res = await window.EvolineStore.pullFromSupabase(state);
  if (res.synced) {
    dot.classList.remove('local');
    const t = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    lbl.textContent = `Tersinkron Supabase (${t})`;
    renderAnalytics();
    renderOrders();
  } else {
    dot.classList.add('local');
    lbl.textContent = 'Supabase Gagal / Offline';
  }
}

document.getElementById('btn-sync-now').addEventListener('click', () => {
  if (!window.EvolineStore.isSupabaseConfigured()) {
    if (currentUser?.accessRole === 'owner') openTab('tab-settings');
    else showToast('Pengaturan koneksi Supabase hanya dapat diakses Owner.');
  } else {
    refreshSupabaseSync();
    showToast('Menyinkronkan data dengan Supabase...');
  }
});

/* ==================== ANALYTICS & PER-ITEM BEP ==================== */
function resolveItemCapexKey(itemId) {
  if (!itemId) return 'other';
  if (itemId.startsWith('dec_pb_')) return 'dec_pb';
  if (window.EVOLINE_ITEM_CAPEX && window.EVOLINE_ITEM_CAPEX[itemId]) return itemId;
  return 'other';
}

function allocateSplitForItem(itemKey, itemNetProfit, itemInvestorRecouped) {
  const capexObj = window.EVOLINE_ITEM_CAPEX && window.EVOLINE_ITEM_CAPEX[itemKey];
  const capex = capexObj ? capexObj.capex : 0;
  const alreadyRecouped = itemInvestorRecouped[itemKey] || 0;

  if (capex <= 0 || alreadyRecouped >= capex) {
    // Post-BEP or no CapEx: 50:50
    itemInvestorRecouped[itemKey] = alreadyRecouped + itemNetProfit * 0.5;
    return { inv: itemNetProfit * 0.5, ops: itemNetProfit * 0.5, postBep: capex > 0 };
  }

  const rem = capex - alreadyRecouped;
  if (itemNetProfit * 0.6 <= rem) {
    itemInvestorRecouped[itemKey] = alreadyRecouped + itemNetProfit * 0.6;
    return { inv: itemNetProfit * 0.6, ops: itemNetProfit * 0.4, postBep: false };
  }

  // Crossing BEP within this event
  const needed = rem / 0.6;
  const leftover = itemNetProfit - needed;
  itemInvestorRecouped[itemKey] = alreadyRecouped + rem + leftover * 0.5;
  return {
    inv: rem + leftover * 0.5,
    ops: needed * 0.4 + leftover * 0.5,
    postBep: true,
  };
}

function renderAnalytics() {
  const opsRate = Number(document.getElementById('analytics-ops-pct')?.value || window.EVOLINE_OPS_RATE_DEFAULT || 0.25);
  const opsPctLabel = (opsRate * 100).toFixed(opsRate === 0.275 ? 1 : 0);

  const confirmed = state.bookings
    .filter((b) => b.status === 'Paid' || b.status === 'DP')
    .slice()
    .sort((a, b) => (a.date > b.date ? 1 : -1));

  let totalRev = 0;
  let totalOpsCost = 0;
  let totalReserve = 0;
  let totalNetProfit = 0;
  let totalInvShare = 0;
  let totalPengelolaShare = 0;

  const itemInvestorRecouped = {};
  const eventRowsHtml = [];

  confirmed.forEach((b) => {
    const { revenueTotal } = window.EvolineStore.computeInvoiceTotals(b, state);
    const opsCost = Math.round(revenueTotal * opsRate);
    const kasCost = Math.round(revenueTotal * window.EVOLINE_RESERVE_RATE);
    const netProfit = Math.max(0, revenueTotal - opsCost - kasCost);

    // Distribute event netProfit proportionally across items in the event for per-item BEP
    const rawItemsTotal = (b.items || []).reduce((s, it) => s + (Number(it.qty) || 1) * (Number(it.duration) || 1) * (Number(it.price) || 0), 0) || 1;
    let evInv = 0;
    let evOps = 0;
    let anyPostBep = false;
    let anyPreBep = false;

    (b.items || []).forEach((it) => {
      const itVal = (Number(it.qty) || 1) * (Number(it.duration) || 1) * (Number(it.price) || 0);
      const weight = itVal / rawItemsTotal;
      const itNet = netProfit * weight;

      if (it.id === 'sfx_bundle') {
        // Split bundle proportionally across Confetti (37%), Sparkular (32%), CO2 (31%)
        const parts = [
          { key: 'sfx_confetti', w: 0.37 },
          { key: 'sfx_sparkular', w: 0.32 },
          { key: 'sfx_co2', w: 0.31 },
        ];
        parts.forEach((pt) => {
          const sp = allocateSplitForItem(pt.key, itNet * pt.w, itemInvestorRecouped);
          evInv += sp.inv;
          evOps += sp.ops;
          if (sp.postBep) anyPostBep = true;
          else anyPreBep = true;
        });
      } else {
        const key = resolveItemCapexKey(it.id);
        const sp = allocateSplitForItem(key, itNet, itemInvestorRecouped);
        evInv += sp.inv;
        evOps += sp.ops;
        if (sp.postBep) anyPostBep = true;
        else anyPreBep = true;
      }
    });

    totalRev += revenueTotal;
    totalOpsCost += opsCost;
    totalReserve += kasCost;
    totalNetProfit += netProfit;
    totalInvShare += evInv;
    totalPengelolaShare += evOps;

    const bepStatusText = anyPostBep && anyPreBep ? 'Campuran (50:50 & 60:40)' : anyPostBep ? 'Post-BEP (50:50)' : 'Pre-BEP (60:40)';
    const bepBadgeCls = anyPostBep && !anyPreBep ? 'badge-paid' : 'badge-dp';

    eventRowsHtml.push(`
      <tr>
        <td><strong>${b.id}</strong><br /><span style="font-size:11.5px; color:var(--text-muted);">${b.date} • ${b.clientName}</span></td>
        <td><strong>${formatRp(revenueTotal)}</strong></td>
        <td style="color:#dc2626;">${formatRp(opsCost)}<br /><span style="font-size:11px; color:var(--text-muted);">${opsPctLabel}% (Crew/Makan/Trans)</span></td>
        <td style="color:#d97706;">${formatRp(kasCost)}<br /><span style="font-size:11px; color:var(--text-muted);">15% Kas</span></td>
        <td><strong style="color:#16a34a;">${formatRp(netProfit)}</strong></td>
        <td><strong>${formatRp(evInv)}</strong></td>
        <td><strong>${formatRp(evOps)}</strong></td>
        <td><span class="badge ${bepBadgeCls}">${bepStatusText}</span></td>
      </tr>
    `);
  });

  document.getElementById('event-split-tbody').innerHTML =
    eventRowsHtml.length > 0
      ? eventRowsHtml.join('')
      : `<tr><td colspan="8" style="text-align:center; color:#64748b;">Belum ada event berstatus DP atau Paid.</td></tr>`;

  // Render Per-Item BEP Table
  const itemBepRows = Object.entries(window.EVOLINE_ITEM_CAPEX || {}).map(([key, cfg]) => {
    const recouped = itemInvestorRecouped[key] || 0;
    const rem = Math.max(0, cfg.capex - recouped);
    const pct = Math.min(100, (recouped / cfg.capex) * 100);
    const isPost = recouped >= cfg.capex;
    return `
      <tr>
        <td><strong>${cfg.name}</strong></td>
        <td>${formatRp(cfg.capex)}</td>
        <td><strong>${formatRp(recouped)}</strong></td>
        <td>${formatRp(rem)}</td>
        <td style="min-width:120px;">
          <div style="font-size:11.5px; font-weight:700; margin-bottom:3px;">${pct.toFixed(1)}%</div>
          <div class="progress-track" style="height:7px;"><div class="progress-fill" style="width:${pct.toFixed(1)}%;"></div></div>
        </td>
        <td><span class="badge ${isPost ? 'badge-paid' : 'badge-dp'}">${isPost ? 'Post-BEP (50:50)' : 'Pre-BEP (60:40)'}</span></td>
      </tr>
    `;
  });
  document.getElementById('item-bep-tbody').innerHTML = itemBepRows.join('');

  // Top KPI Cards
  document.getElementById('kpi-grid').innerHTML = `
    <div class="glass-panel kpi-card">
      <div class="kpi-label">Total Omzet (DP + Paid)</div>
      <div class="kpi-val">${formatRp(totalRev)}</div>
      <div class="kpi-sub">${confirmed.length} event terkonfirmasi</div>
    </div>
    <div class="glass-panel kpi-card">
      <div class="kpi-label">Operasional (${opsPctLabel}% Omzet)</div>
      <div class="kpi-val" style="color:#dc2626;">${formatRp(totalOpsCost)}</div>
      <div class="kpi-sub">Fee crew, makan & transport</div>
    </div>
    <div class="glass-panel kpi-card">
      <div class="kpi-label">Kas Cadangan (15% Omzet)</div>
      <div class="kpi-val" style="color:#d97706;">${formatRp(totalReserve)}</div>
      <div class="kpi-sub">Maintenance & buffer</div>
    </div>
    <div class="glass-panel kpi-card">
      <div class="kpi-label">Sisa Profit Dibagi</div>
      <div class="kpi-val" style="color:#16a34a;">${formatRp(totalNetProfit)}</div>
      <div class="kpi-sub">Investor: ${formatRp(totalInvShare)} • Pengelola: ${formatRp(totalPengelolaShare)}</div>
    </div>
  `;

  // Overall SFX Core BEP Card (Rp 34jt)
  const sfxKeys = ['sfx_confetti', 'sfx_sparkular', 'sfx_co2'];
  const sfxRecouped = sfxKeys.reduce((s, k) => s + (itemInvestorRecouped[k] || 0), 0);
  const capex = window.EVOLINE_CAPEX_TOTAL;
  const isPostBep = sfxRecouped >= capex;
  const pct = Math.min(100, (sfxRecouped / capex) * 100);
  const remCapex = Math.max(0, capex - sfxRecouped);

  const badge = document.getElementById('bep-badge');
  badge.textContent = isPostBep ? 'Post-BEP (50:50)' : 'Pre-BEP (60:40)';
  badge.className = `badge ${isPostBep ? 'badge-paid' : 'badge-dp'}`;

  document.getElementById('bep-progress-text').textContent = `${formatRp(sfxRecouped)} / ${formatRp(capex)}`;
  document.getElementById('bep-pct-text').textContent = `${pct.toFixed(1)}%`;
  document.getElementById('bep-fill').style.width = `${pct.toFixed(1)}%`;

  const avgInv = confirmed.length > 0 ? totalInvShare / confirmed.length : 1400000;
  const evLeft = remCapex > 0 && avgInv > 0 ? Math.ceil(remCapex / avgInv) : 0;

  document.getElementById('bep-stats').innerHTML = `
    <div style="background:#f8fafc; padding:10px; border-radius:10px; border:1px solid #e2e8f0;">
      <div style="font-size:11px; color:var(--text-muted); font-weight:700;">SISA CAPEX SFX KE BEP</div>
      <div style="font-size:15px; font-weight:800;">${formatRp(remCapex)}</div>
    </div>
    <div style="background:#f8fafc; padding:10px; border-radius:10px; border:1px solid #e2e8f0;">
      <div style="font-size:11px; color:var(--text-muted); font-weight:700;">ESTIMASI MENUJU BEP</div>
      <div style="font-size:15px; font-weight:800;">${isPostBep ? 'Tercapai!' : `${evLeft} Event lagi`}</div>
    </div>
  `;

  renderSimulator();
  renderSmartBusinessAudit();
}

document.getElementById('analytics-ops-pct')?.addEventListener('change', renderAnalytics);

function renderSmartBusinessAudit() {
  const confirmed = state.bookings.filter((b) => b.status === 'Paid' || b.status === 'DP');
  let rev = 0;
  let hpp = 0;
  let reserve = 0;
  const itemStats = {};
  const invValues = [];
  let indoorCount = 0;
  let outdoorCount = 0;

  confirmed.forEach((b) => {
    const { revenueTotal } = window.EvolineStore.computeInvoiceTotals(b, state);
    const bHpp = Number(b.hpp) || 0;
    rev += revenueTotal;
    hpp += bHpp;
    reserve += Math.round(revenueTotal * window.EVOLINE_RESERVE_RATE);
    invValues.push({ id: b.id, date: b.date, client: b.clientName, total: revenueTotal });
    if (b.venueType === 'Outdoor') outdoorCount++;
    else indoorCount++;

    (b.items || []).forEach((it) => {
      if (!itemStats[it.name]) itemStats[it.name] = { qty: 0, rev: 0, hpp: 0 };
      const q = (Number(it.qty) || 1) * (Number(it.duration) || 1);
      const ref = state.pricelist.find((p) => p.id === it.id);
      itemStats[it.name].qty += q;
      itemStats[it.name].rev += q * (Number(it.price) || 0);
      itemStats[it.name].hpp += q * (ref?.hpp || 0);
    });
  });

  const netActual = Math.max(0, rev - hpp - reserve);
  const netMarginPct = rev > 0 ? ((netActual / rev) * 100).toFixed(1) : '0.0';
  const hppRatioPct = rev > 0 ? ((hpp / rev) * 100).toFixed(1) : '0.0';
  const avgTx = confirmed.length > 0 ? rev / confirmed.length : 0;

  document.getElementById('smart-audit-kpis').innerHTML = `
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
      <div style="font-size:11px; font-weight:700; color:#64748b;">NETT PROFIT AKTUAL</div>
      <div style="font-size:20px; font-weight:800; color:#16a34a;">${formatRp(netActual)}</div>
      <div style="font-size:11.5px; color:#475569;">Margin Bersih: ${netMarginPct}% (Setelah HPP & Reserve)</div>
    </div>
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
      <div style="font-size:11px; font-weight:700; color:#64748b;">RASIO HPP & CREW VS OMZET</div>
      <div style="font-size:20px; font-weight:800; color:#2563eb;">${hppRatioPct}%</div>
      <div style="font-size:11.5px; color:#475569;">Total HPP: ${formatRp(hpp)} (Ideal &lt; 35%)</div>
    </div>
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
      <div style="font-size:11px; font-weight:700; color:#64748b;">RATA-RATA NILAI INVOICE</div>
      <div style="font-size:20px; font-weight:800; color:#0f172a;">${formatRp(avgTx)}</div>
      <div style="font-size:11.5px; color:#475569;">Dari ${confirmed.length} transaksi aktif</div>
    </div>
    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
      <div style="font-size:11px; font-weight:700; color:#64748b;">PROYEKSI OMZET 30 HARI</div>
      <div style="font-size:20px; font-weight:800; color:#ea580c;">${formatRp(avgTx * 6)}</div>
      <div style="font-size:11.5px; color:#475569;">Asumsi 6 event/bulan</div>
    </div>
  `;

  const sortedByQty = Object.entries(itemStats).sort((a, b) => b[1].qty - a[1].qty);
  const top3 = sortedByQty.slice(0, 3);
  const sortedByHpp = Object.entries(itemStats).sort((a, b) => b[1].hpp - a[1].hpp).slice(0, 4);

  invValues.sort((a, b) => b.total - a.total);
  const highestTx = invValues[0];
  const lowestTx = invValues[invValues.length - 1];

  const paidCount = state.bookings.filter((b) => b.status === 'Paid').length;
  const dpCount = state.bookings.filter((b) => b.status === 'DP').length;
  const draftCount = state.bookings.filter((b) => b.status === 'Draft').length;

  const forecast1MRev = avgTx * 6;
  const forecast3MRev = forecast1MRev * 3;
  const forecast1MNet = netActual > 0 && confirmed.length > 0 ? (netActual / confirmed.length) * 6 : forecast1MRev * 0.55;

  document.getElementById('smart-audit-grid').innerHTML = `
    <div class="audit-card">
      <div class="audit-title">🔥 Alat Terlaris & Slow-Moving</div>
      ${top3.length ? top3.map(([name, st], i) => `<div class="audit-row"><span><strong>#${i + 1} ${name}</strong></span><span class="badge badge-dp">${st.qty}x</span></div>`).join('') : '<div style="font-size:12px; color:#64748b;">Belum ada data</div>'}
      <div style="font-size:11.5px; color:#64748b; margin-top:6px;">Fokus promosikan paket bundling untuk menaikkan nilai per event.</div>
    </div>

    <div class="audit-card">
      <div class="audit-title">📈 Anomali Tren & Pola Unik</div>
      <div class="audit-row"><span>Transaksi Tertinggi</span><strong style="color:#16a34a;">${highestTx ? formatRp(highestTx.total) : '-'}</strong></div>
      <div class="audit-row"><span>Transaksi Terendah</span><strong style="color:#dc2626;">${lowestTx ? formatRp(lowestTx.total) : '-'}</strong></div>
      <div class="audit-row"><span>Dominasi Venue</span><strong>Indoor (${indoorCount}) vs Outdoor (${outdoorCount})</strong></div>
    </div>

    <div class="audit-card">
      <div class="audit-title">💸 Pos HPP Terbesar</div>
      ${sortedByHpp.length ? sortedByHpp.map(([name, st]) => `<div class="audit-row"><span>${name}</span><strong style="color:#dc2626;">${formatRp(st.hpp)}</strong></div>`).join('') : '<div style="font-size:12px; color:#64748b;">Belum ada data</div>'}
    </div>

    <div class="audit-card">
      <div class="audit-title">🔮 Forecasting 30 Hari & 3 Bulan</div>
      <div class="audit-row"><span>Proyeksi Omzet 30 Hari</span><strong style="color:#2563eb;">${formatRp(forecast1MRev)}</strong></div>
      <div class="audit-row"><span>Proyeksi Net Profit / Bln</span><strong style="color:#16a34a;">${formatRp(forecast1MNet)}</strong></div>
      <div class="audit-row"><span>Proyeksi Omzet 3 Bulan</span><strong>${formatRp(forecast3MRev)}</strong></div>
    </div>

    <div class="audit-card">
      <div class="audit-title">💳 Status Pipeline Pembayaran</div>
      <div class="audit-row"><span>Paid (Lunas)</span><strong style="color:#16a34a;">${paidCount} Order</strong></div>
      <div class="audit-row"><span>DP (Booking Terkunci)</span><strong style="color:#d97706;">${dpCount} Order</strong></div>
      <div class="audit-row"><span>Draft (Perlu Follow-up WA)</span><strong>${draftCount} Order</strong></div>
    </div>

    <div class="audit-card" style="background:#eff6ff; border-color:#bfdbfe;">
      <div class="audit-title">💡 Tips Efisiensi & Aksi Cepat</div>
      <ul style="padding-left:16px; font-size:12px; color:#1e293b; display:flex; flex-direction:column; gap:6px;">
        <li><strong>Kontrol HPP (${hppRatioPct}%):</strong> ${Number(hppRatioPct) > 35 ? 'Rasio HPP di atas 35%, evaluasi biaya transport & consumable.' : 'Rasio HPP sehat (&lt; 35%), pertahankan efisiensi loading crew.'}</li>
        <li><strong>Follow-up ${draftCount} Draft:</strong> Konfirmasi DP 30% agar slot tanggal tidak bentrok dan cashflow lebih cepat masuk.</li>
      </ul>
    </div>
  `;
}

function renderSimulator() {
  const ev = Math.max(1, Number(document.getElementById('sim-events').value) || 6);
  const price = Math.max(0, Number(document.getElementById('sim-price').value) || 4000000);
  const hpp = Math.max(0, Number(document.getElementById('sim-hpp').value) || 1050000);

  const mRev = ev * price;
  const mRes = mRev * window.EVOLINE_RESERVE_RATE;
  const mNet = Math.max(0, mRev - ev * hpp - mRes);
  const mInv = mNet * 0.6;
  const months = mInv > 0 ? (window.EVOLINE_CAPEX_TOTAL / mInv).toFixed(1) : '∞';

  document.getElementById('sim-output').innerHTML = `
    <div class="grid-2" style="gap:6px;">
      <div>Omzet/Bln: <strong>${formatRp(mRev)}</strong></div>
      <div>15% Reserve: <strong>${formatRp(mRes)}</strong></div>
      <div>Net Profit/Bln: <strong style="color:#16a34a;">${formatRp(mNet)}</strong></div>
      <div>Investor (60%): <strong>${formatRp(mInv)}/bln</strong></div>
      <div style="grid-column:span 2; padding-top:4px; border-top:1px dashed #cbd5e1;">
        Estimasi BEP CapEx Rp 34 Juta: <strong style="color:#ea580c;">~${months} Bulan</strong>
      </div>
    </div>
  `;
}

['sim-events', 'sim-price', 'sim-hpp'].forEach((id) => {
  document.getElementById(id).addEventListener('input', renderSimulator);
});

/* ==================== POS & INVOICE KASIR ==================== */
function createBlankDraft() {
  return {
    id: `INV-2027-${String(state.bookings.length + 1).padStart(3, '0')}`,
    date: new Date(Date.now() + 86400000).toISOString().split('T')[0],
    clientName: '',
    phone: '',
    venueType: 'Indoor',
    address: '',
    items: [],
    discountType: 'nominal',
    discountVal: 0,
    transportFee: state.defaultTransportFee || 250000,
    cleaningFee: false,
    securityDeposit: false,
    hpp: 0,
    status: 'Draft',
  };
}

function renderPos() {
  if (!activeDraft) {
    activeDraft = state.bookings.length > 0 ? JSON.parse(JSON.stringify(state.bookings[0])) : createBlankDraft();
  }

  const catSel = document.getElementById('pos-cat-filter');
  if (catSel.options.length === 0) {
    catSel.innerHTML = window.EVOLINE_CATEGORIES.map((c) => `<option value="${c.id}">${c.label}</option>`).join('');
  }

  renderPosCatalog();

  document.getElementById('pos-inv-id').value = activeDraft.id;
  document.getElementById('pos-date').value = activeDraft.date;
  document.getElementById('pos-status').value = activeDraft.status;
  document.getElementById('pos-client').value = activeDraft.clientName;
  document.getElementById('pos-phone').value = activeDraft.phone;
  document.getElementById('pos-address').value = activeDraft.address;
  document.getElementById('pos-disc-type').value = activeDraft.discountType || 'nominal';
  document.getElementById('pos-disc-val').value = activeDraft.discountVal || 0;
  document.getElementById('pos-transport').value = activeDraft.transportFee || 0;
  document.getElementById('pos-cleaning').checked = !!activeDraft.cleaningFee;
  document.getElementById('pos-deposit').checked = !!activeDraft.securityDeposit;

  renderPosCart();
}

function renderPosCatalog() {
  const q = (document.getElementById('pos-search').value || '').toLowerCase();
  const cat = document.getElementById('pos-cat-filter').value || 'all';
  const items = state.pricelist.filter((p) => (cat === 'all' || p.category === cat) && (!q || p.name.toLowerCase().includes(q)));

  document.getElementById('pos-catalog-grid').innerHTML = items
    .map(
      (p) => `
      <button type="button" class="pos-tile" onclick="addPosItem('${p.id}')">
        <div style="font-size:13px; font-weight:800; color:#0f172a; margin-bottom:3px;">${p.name}</div>
        <div style="font-size:11.5px; color:#64748b; margin-bottom:6px;">${p.unit} • Stok ${p.stock}</div>
        <div style="font-size:13.5px; font-weight:800; color:#ea580c;">${formatRp(p.price)}</div>
      </button>
    `
    )
    .join('');
}

window.addPosItem = function (id) {
  const item = state.pricelist.find((p) => p.id === id);
  if (!item) return;
  const existing = activeDraft.items.find((i) => i.id === id);
  if (existing) existing.qty += 1;
  else activeDraft.items.push({ id: item.id, name: item.name, desc: item.desc || '', unit: item.unit || 'unit', duration: 1, qty: 1, price: item.price });
  activeDraft.hpp = (Number(activeDraft.hpp) || 0) + (Number(item.hpp) || 0);
  renderPosCart();
};

function renderPosCart() {
  const tbody = document.getElementById('pos-cart-tbody');
  if (activeDraft.items.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; color:#64748b;">Klik item di sebelah kiri untuk menambahkan ke invoice.</td></tr>`;
  } else {
    tbody.innerHTML = activeDraft.items
      .map(
        (it, idx) => `
        <tr>
          <td><input type="text" class="form-input" value="${it.name}" onchange="editPosLine(${idx}, 'name', this.value)" /></td>
          <td><input type="number" class="form-input no-spin" style="text-align:center; padding:8px 4px;" min="1" value="${it.qty}" oninput="editPosLine(${idx}, 'qty', Number(this.value))" /></td>
          <td><input type="number" class="form-input no-spin" style="text-align:center; padding:8px 4px;" min="1" value="${it.duration || 1}" oninput="editPosLine(${idx}, 'duration', Number(this.value))" /></td>
          <td><input type="number" class="form-input no-spin" style="padding:8px 6px;" step="25000" value="${it.price}" oninput="editPosLine(${idx}, 'price', Number(this.value))" /></td>
          <td><button type="button" class="btn btn-danger btn-sm" onclick="delPosLine(${idx})">✕</button></td>
        </tr>`
      )
      .join('');
  }
  renderPosTotals();
}

window.editPosLine = function (idx, f, v) {
  activeDraft.items[idx][f] = v;
  renderPosTotals();
};

window.delPosLine = function (idx) {
  activeDraft.items.splice(idx, 1);
  renderPosCart();
};

function syncPosInputs() {
  activeDraft.id = document.getElementById('pos-inv-id').value.trim() || activeDraft.id;
  activeDraft.date = document.getElementById('pos-date').value;
  activeDraft.status = document.getElementById('pos-status').value;
  activeDraft.clientName = document.getElementById('pos-client').value;
  activeDraft.phone = document.getElementById('pos-phone').value;
  activeDraft.address = document.getElementById('pos-address').value;
  activeDraft.discountType = document.getElementById('pos-disc-type').value;
  activeDraft.discountVal = Number(document.getElementById('pos-disc-val').value) || 0;
  activeDraft.transportFee = Number(document.getElementById('pos-transport').value) || 0;
  activeDraft.cleaningFee = document.getElementById('pos-cleaning').checked;
  activeDraft.securityDeposit = document.getElementById('pos-deposit').checked;
}

function renderPosTotals() {
  const t = window.EvolineStore.computeInvoiceTotals(activeDraft, state);
  document.getElementById('pos-totals-summary').innerHTML = `
    <div style="display:flex; justify-content:space-between; font-size:12.5px;"><span>Subtotal Item</span><strong>${formatRp(t.itemsSubtotal)}</strong></div>
    <div style="display:flex; justify-content:space-between; font-size:12.5px;"><span>Diskon</span><strong style="color:#dc2626;">− ${formatRp(t.discountAmount)}</strong></div>
    <div style="display:flex; justify-content:space-between; font-size:12.5px;"><span>Transport + Tambahan</span><strong>${formatRp(t.transport + t.cleaning + t.deposit)}</strong></div>
    <div style="border-top:1px dashed #cbd5e1; margin-top:6px; padding-top:6px; display:flex; justify-content:space-between; font-size:15px;">
      <strong>Total Tagihan</strong><strong style="color:#ea580c;">${formatRp(t.grandTotal)}</strong>
    </div>
  `;
}

document.getElementById('pos-search').addEventListener('input', renderPosCatalog);
document.getElementById('pos-cat-filter').addEventListener('change', renderPosCatalog);
document.getElementById('btn-pos-new').addEventListener('click', () => {
  activeDraft = createBlankDraft();
  renderPos();
});
document.getElementById('btn-pos-custom').addEventListener('click', () => {
  activeDraft.items.push({ id: 'custom', name: 'Custom Item / Crew Overtime', qty: 1, price: 250000 });
  renderPosCart();
});

['pos-inv-id', 'pos-date', 'pos-status', 'pos-client', 'pos-phone', 'pos-address', 'pos-disc-type', 'pos-disc-val', 'pos-transport', 'pos-cleaning', 'pos-deposit'].forEach((id) => {
  document.getElementById(id).addEventListener('input', () => {
    syncPosInputs();
    renderPosTotals();
  });
  document.getElementById(id).addEventListener('change', () => {
    syncPosInputs();
    renderPosTotals();
  });
});

document.getElementById('btn-pos-save').addEventListener('click', async () => {
  syncPosInputs();
  const idx = state.bookings.findIndex((b) => b.id === activeDraft.id);
  if (idx >= 0) state.bookings[idx] = JSON.parse(JSON.stringify(activeDraft));
  else state.bookings.unshift(JSON.parse(JSON.stringify(activeDraft)));
  window.EvolineStore.saveLocalState(state);

  const res = await window.EvolineStore.upsertBookingToSupabase(activeDraft, state);
  showToast(res.ok ? `Invoice ${activeDraft.id} disimpan & tersinkron ke Supabase!` : `Invoice ${activeDraft.id} disimpan di lokal.`);
});

function formatDateIndoAdmin(dateStr) {
  if (!dateStr) return '-';
  const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const [y, m, d] = dateStr.split('-').map(Number);
  return `${d} ${months[(m || 1) - 1]} ${y}`;
}

function formatInvNumber(rawId, dateStr) {
  if (rawId && rawId.startsWith('EVOLINE/')) return rawId;
  const d = dateStr ? new Date(dateStr) : new Date();
  const m = d.getMonth() + 1;
  const y = d.getFullYear();
  const num = (rawId || '001').split('-').pop();
  return `EVOLINE/${m}/${y}/${num}`;
}

document.getElementById('btn-pos-print').addEventListener('click', () => {
  syncPosInputs();
  const t = window.EvolineStore.computeInvoiceTotals(activeDraft, state);
  const tglIndo = formatDateIndoAdmin(activeDraft.date || new Date().toISOString().split('T')[0]);
  const invNum = formatInvNumber(activeDraft.id, activeDraft.date);

  const itemRows = activeDraft.items
    .map((i) => {
      const ref = state.pricelist.find((p) => p.id === i.id);
      const dur = Number(i.duration) || 1;
      const unit = i.unit || ref?.unit || 'unit';
      const desc = i.desc || ref?.desc || '';
      const rowTotal = (Number(i.qty) || 0) * dur * (Number(i.price) || 0);
      return `
        <tr>
          <td style="border:1px solid #000; padding:5px 7px;">${i.name}</td>
          <td style="border:1px solid #000; padding:5px 7px; font-size:11.5px;">${desc}</td>
          <td style="border:1px solid #000; padding:5px 7px; text-align:center;">${i.qty}</td>
          <td style="border:1px solid #000; padding:5px 7px; text-align:center;">${unit}</td>
          <td style="border:1px solid #000; padding:5px 7px; text-align:center;">${dur}</td>
          <td style="border:1px solid #000; padding:5px 7px; text-align:right;">${formatRp(i.price).replace('Rp ', 'Rp')}</td>
          <td style="border:1px solid #000; padding:5px 7px; text-align:right;">${formatRp(rowTotal).replace('Rp ', 'Rp')}</td>
        </tr>`;
    })
    .join('');

  const extraTransport = t.transport + t.cleaning + t.deposit;
  const transportRow = extraTransport > 0
    ? `<tr>
        <td style="border:1px solid #000; padding:5px 7px;">Transport / Tambahan</td>
        <td style="border:1px solid #000; padding:5px 7px; font-size:11.5px;">${[t.transport > 0 ? 'Transport & Crew' : '', t.cleaning > 0 ? 'Cleaning Fee' : '', t.deposit > 0 ? 'Security Deposit' : ''].filter(Boolean).join(', ')}</td>
        <td style="border:1px solid #000; padding:5px 7px; text-align:center;">1</td>
        <td style="border:1px solid #000; padding:5px 7px; text-align:center;">paket</td>
        <td style="border:1px solid #000; padding:5px 7px; text-align:center;">1</td>
        <td style="border:1px solid #000; padding:5px 7px; text-align:right;">${formatRp(extraTransport).replace('Rp ', 'Rp')}</td>
        <td style="border:1px solid #000; padding:5px 7px; text-align:right;">${formatRp(extraTransport).replace('Rp ', 'Rp')}</td>
      </tr>`
    : '';

  const subTotalAll = t.itemsSubtotal + extraTransport;

  document.getElementById('invoice-print-area').innerHTML = `
    <div style="font-family:Arial, Helvetica, sans-serif; color:#000; font-size:12.5px; line-height:1.4;">
      <!-- Header -->
      <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px;">
        <div>
          <img src="logo-evoline-dark.png" alt="Evoline Event Supplies" style="height:36px; width:auto; object-fit:contain; display:block; margin-bottom:5px;" />
          <div>Wonoboyo, Kab. Wonogiri</div>
          <div>Jawa Tengah,</div>
          <div>Indonesia</div>
          <div>Telp. +6285 6414 02 440</div>
        </div>
        <div style="text-align:center; min-width:150px; margin-top:20px;">
          <div style="font-weight:700; font-size:13px; border-bottom:1.5px solid #000; padding-bottom:3px; margin-bottom:3px;">INVOICE</div>
          <div style="font-weight:700; font-size:13px;">KWITANSI</div>
        </div>
      </div>

      <!-- Meta Boxes -->
      <div style="display:flex; justify-content:space-between; gap:16px; margin-bottom:16px;">
        <table style="width:46%; border-collapse:collapse; border:1px solid #000;">
          <tr>
            <td style="padding:6px 8px; vertical-align:top; width:95px; border:none;">Delivered To</td>
            <td style="padding:6px 8px; vertical-align:top; border:none;">: ${activeDraft.clientName || '-'}<br /><span style="font-size:11.5px;">${activeDraft.address || ''}</span></td>
          </tr>
        </table>
        <table style="width:48%; border-collapse:collapse; border:1px solid #000;">
          <tr>
            <td style="padding:4px 8px; border:none; width:115px;">Invoice Number</td>
            <td style="padding:4px 8px; border:none;">: ${invNum}</td>
          </tr>
          <tr>
            <td style="padding:4px 8px; border:none;">Date</td>
            <td style="padding:4px 8px; border:none;">: ${tglIndo}</td>
          </tr>
        </table>
      </div>

      <!-- Items Table -->
      <table style="width:100%; border-collapse:collapse; margin-bottom:18px; font-size:12px;">
        <thead>
          <tr>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff;">Nama Barang</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff;">Deskripsi Produk</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff; width:42px;">Qty</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff; width:56px;">Satuan</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff; width:56px;">Durasi<br/>(Hari)</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff; width:92px;">Unit Price</th>
            <th style="border:1px solid #000; padding:6px; text-align:center; background:#fff; width:96px;">Total</th>
          </tr>
        </thead>
        <tbody>
          ${itemRows}
          ${transportRow}
          <tr>
            <td colspan="5" style="border:none;"></td>
            <td style="border:1px solid #000; padding:5px 7px; font-weight:700;">Sub Total</td>
            <td style="border:1px solid #000; padding:5px 7px; text-align:right; font-weight:700;">${formatRp(subTotalAll).replace('Rp ', 'Rp')}</td>
          </tr>
          ${
            t.discountAmount > 0
              ? `<tr>
                  <td colspan="5" style="border:none;"></td>
                  <td style="border:1px solid #000; padding:5px 7px; font-weight:700;">Diskon</td>
                  <td style="border:1px solid #000; padding:5px 7px; text-align:right; font-weight:700;">${formatRp(t.discountAmount).replace('Rp ', 'Rp')}</td>
                </tr>`
              : ''
          }
          <tr>
            <td colspan="5" style="border:none;"></td>
            <td style="border:1px solid #000; padding:5px 7px; font-weight:700;">Total Bayar</td>
            <td style="border:1px solid #000; padding:5px 7px; text-align:right; font-weight:700;">${formatRp(t.grandTotal).replace('Rp ', 'Rp')}</td>
          </tr>
        </tbody>
      </table>

      <!-- Bottom Note, Catatan, Payment & Signature -->
      <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px;">
        <table style="width:62%; border-collapse:collapse; font-size:12px;">
          <tr>
            <td style="border:1px solid #000; padding:5px 8px; width:95px; vertical-align:top;">Note</td>
            <td style="border:1px solid #000; padding:5px 8px;">- Harga belum termasuk pajak bila diperlukan</td>
          </tr>
          <tr>
            <td style="border:1px solid #000; padding:5px 8px; vertical-align:top;">Catatan</td>
            <td style="border:1px solid #000; padding:5px 8px;">
              - DP 30% maksimal H-7 Acara<br />
              - Pelunasan maksimal H-1 Acara<br />
              - Kerusakan / kehilangan merupakan tanggungjawab penyewa
            </td>
          </tr>
          <tr>
            <td style="border:1px solid #000; padding:5px 8px; vertical-align:top;">Payment</td>
            <td style="border:1px solid #000; padding:5px 8px;">Cash / Transfer ke Bank Jago (542)</td>
          </tr>
          <tr>
            <td style="border:1px solid #000; padding:5px 8px; vertical-align:top;">Pembayaran</td>
            <td style="border:1px solid #000; padding:5px 8px;">
              1052 7010 8589<br />
              a/n Rizal Aditya R.M.
            </td>
          </tr>
        </table>

        <div style="text-align:center; min-width:190px;">
          <div style="margin-bottom:4px;">Wonogiri, ${tglIndo}</div>
          <div style="margin-bottom:4px;">Dengan hormat,</div>
          <img src="ttd-evoline.png" alt="TTD Evoline" style="height:64px; width:auto; object-fit:contain; display:block; margin:4px auto;" />
          <div style="font-size:12.5px; margin-top:2px;">Rizal Aditya R.M.</div>
        </div>
      </div>
    </div>
  `;
  document.getElementById('invoice-modal').classList.remove('hidden');
});

document.getElementById('btn-modal-close').addEventListener('click', () => {
  document.getElementById('invoice-modal').classList.add('hidden');
  document.getElementById('invoice-modal').classList.remove('print-active');
});
document.getElementById('btn-modal-print').addEventListener('click', () => {
  document.querySelectorAll('.modal-backdrop').forEach((m) => m.classList.remove('print-active'));
  document.getElementById('invoice-modal').classList.add('print-active');
  window.print();
});

/* ==================== ORDERS TABLE ==================== */
function renderOrders() {
  const filter = document.getElementById('orders-filter-status').value;
  const rows = state.bookings.filter((b) => filter === 'all' || b.status === filter);
  document.getElementById('orders-tbody').innerHTML = rows
    .map((b) => {
      const { grandTotal } = window.EvolineStore.computeInvoiceTotals(b, state);
      const cls = b.status === 'Paid' ? 'badge-paid' : b.status === 'DP' ? 'badge-dp' : 'badge-draft';
      return `
        <tr>
          <td><strong>${b.id}</strong><br /><span style="font-size:11.5px; color:var(--text-muted);">${b.date}</span></td>
          <td><strong>${b.clientName}</strong><br /><span style="font-size:11.5px; color:var(--text-muted);">${b.address}</span></td>
          <td>${(b.items || []).map((i) => `${i.qty}x ${i.name}`).join(', ')}</td>
          <td><strong>${formatRp(grandTotal)}</strong></td>
          <td><span class="badge ${cls}">${b.status}</span></td>
          <td>
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <button class="btn btn-outline btn-sm" type="button" onclick="loadToPos('${b.id}')">Buka POS</button>
              <button class="btn btn-yellow btn-sm" type="button" onclick="openOrderPackingList('${b.id}')">📋 Packing List</button>
              <button class="btn btn-danger btn-sm" type="button" onclick="removeOrder('${b.id}')">Hapus</button>
            </div>
          </td>
        </tr>
      `;
    })
    .join('');
}

document.getElementById('orders-filter-status').addEventListener('change', renderOrders);
window.loadToPos = function (id) {
  const found = state.bookings.find((b) => b.id === id);
  if (found) {
    activeDraft = JSON.parse(JSON.stringify(found));
    openTab('tab-pos');
  }
};
window.removeOrder = async function (id) {
  state.bookings = state.bookings.filter((b) => b.id !== id);
  window.EvolineStore.saveLocalState(state);
  await window.EvolineStore.deleteBookingFromSupabase(id);
  renderOrders();
  showToast(`Order ${id} dihapus.`);
};

/* ==================== INVENTORY, AUTO-ID, QR STICKERS & K3 ==================== */
function getFilteredAssets() {
  const q = (document.getElementById('inv-search')?.value || '').toLowerCase();
  const cond = document.getElementById('inv-cond-filter')?.value || 'all';
  return state.assets.filter((a) => {
    const matchQ = !q || a.id.toLowerCase().includes(q) || a.name.toLowerCase().includes(q);
    const matchCond = cond === 'all' || (a.condition || 'Layak Pakai') === cond;
    return matchQ && matchCond;
  });
}

function renderInventory() {
  document.getElementById('inv-tanks').innerHTML = state.co2Tanks
    .map(
      (t, idx) => `
      <div style="background:#f8fafc; padding:10px; border-radius:10px; border:1px solid #e2e8f0;">
        <div style="display:flex; justify-content:space-between; font-size:12.5px; margin-bottom:4px;">
          <strong>${t.label}</strong>
          <span class="badge ${t.fillPct >= 70 ? 'badge-paid' : t.fillPct >= 40 ? 'badge-dp' : 'badge-danger'}">${t.fillPct}% (${t.pressureBar} Bar)</span>
        </div>
        <input type="range" min="0" max="100" value="${t.fillPct}" style="width:100%;" oninput="setTank(${idx}, Number(this.value))" />
      </div>`
    )
    .join('');

  document.getElementById('inv-consumables').innerHTML = state.consumables
    .map((c, idx) => {
      const low = c.qty <= c.minAlert;
      return `
        <div style="background:#f8fafc; padding:10px; border-radius:10px; border:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
          <div>
            <div style="font-size:12.5px; font-weight:700;">${c.name}</div>
            <div style="font-size:11px; color:${low ? '#dc2626' : '#64748b'};">${low ? `⚠️ Menipis (Min ${c.minAlert})` : `Aman (Min ${c.minAlert})`}</div>
          </div>
          <div style="display:flex; align-items:center; gap:4px;">
            <input type="number" class="form-input" style="width:72px;" value="${c.qty}" onchange="setCons(${idx}, Number(this.value))" />
            <span style="font-size:11.5px; font-weight:700;">${c.unit}</span>
          </div>
        </div>`;
    })
    .join('');

  const filtered = getFilteredAssets();
  const rusakCount = state.assets.filter((a) => a.condition === 'Rusak' || a.condition === 'Perlu Perbaikan').length;
  document.getElementById('inv-summary-badge').textContent = `Total: ${state.assets.length} unit • Layak: ${state.assets.length - rusakCount} • Bermasalah: ${rusakCount}`;

  document.getElementById('inv-assets-tbody').innerHTML = filtered
    .map((a) => {
      const realIdx = state.assets.findIndex((x) => x.id === a.id);
      const cond = a.condition || 'Layak Pakai';
      const isChecked = selectedAssetIds.has(a.id);
      return `
      <tr>
        <td style="text-align:center;"><input type="checkbox" class="inv-row-check" ${isChecked ? 'checked' : ''} onchange="toggleAssetCheck('${a.id}', this.checked)" /></td>
        <td><code style="font-weight:800; font-size:12px;">${a.id}</code></td>
        <td><strong>${a.name}</strong></td>
        <td><span class="badge badge-draft">${a.moduleInfo || '1/1'}</span></td>
        <td>
          <select class="form-select" style="padding:5px 7px; font-size:12px; color:${cond === 'Rusak' ? '#dc2626' : cond === 'Perlu Perbaikan' ? '#b45309' : '#16a34a'}; font-weight:700;" onchange="setAssetCondition(${realIdx}, this.value)">
            <option value="Layak Pakai" ${cond === 'Layak Pakai' ? 'selected' : ''}>Layak Pakai</option>
            <option value="Perlu Perbaikan" ${cond === 'Perlu Perbaikan' ? 'selected' : ''}>Perlu Perbaikan</option>
            <option value="Rusak" ${cond === 'Rusak' ? 'selected' : ''}>Rusak</option>
          </select>
        </td>
        <td>
          <select class="form-select" style="padding:5px 7px; font-size:12px;" onchange="setAssetStatus(${realIdx}, this.value)">
            <option value="Ready" ${a.status === 'Ready' ? 'selected' : ''}>Ready</option>
            <option value="Booked" ${a.status === 'Booked' ? 'selected' : ''}>Booked</option>
            <option value="Maintenance" ${a.status === 'Maintenance' ? 'selected' : ''}>Maintenance</option>
          </select>
        </td>
        <td>
          <button type="button" class="btn btn-outline btn-sm" onclick="openQrStickers(['${a.id}'])">🏷️ QR</button>
        </td>
      </tr>`;
    })
    .join('');

  document.getElementById('inv-k3').innerHTML = state.k3Checklist
    .map(
      (k, idx) => `
      <label style="display:flex; gap:8px; align-items:flex-start; background:#f8fafc; padding:8px 10px; border-radius:9px; font-size:12px; cursor:pointer;">
        <input type="checkbox" ${k.checked ? 'checked' : ''} onchange="setK3(${idx}, this.checked)" style="margin-top:2px;" />
        <span style="${k.checked ? 'text-decoration:line-through; color:#64748b;' : ''}">${k.text}</span>
      </label>`
    )
    .join('');
}

document.getElementById('inv-search')?.addEventListener('input', renderInventory);
document.getElementById('inv-cond-filter')?.addEventListener('change', renderInventory);

document.getElementById('btn-add-asset')?.addEventListener('click', () => {
  const name = document.getElementById('new-asset-name').value.trim();
  const qty = Math.max(1, Number(document.getElementById('new-asset-qty').value) || 1);
  const cat = document.getElementById('new-asset-cat').value;
  const capex = Math.max(0, Number(document.getElementById('new-asset-capex').value) || 0);

  if (!name) {
    showToast('Masukkan Nama Barang terlebih dahulu.');
    return;
  }

  const prefixWord = name.replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 4) || 'ITEM';
  const baseSeq = String(state.assets.length + 1).slice(-2).padStart(2, '0');
  const createdIds = [];

  for (let i = 1; i <= qty; i++) {
    const id = `EVL-${prefixWord}-${baseSeq}${qty > 1 ? `-${String(i).padStart(2, '0')}` : ''}`;
    state.assets.unshift({
      id,
      name,
      category: cat,
      moduleInfo: `${i}/${qty}`,
      capex,
      condition: 'Layak Pakai',
      status: 'Ready',
    });
    createdIds.push(id);
  }

  window.EvolineStore.saveLocalState(state);
  document.getElementById('new-asset-name').value = '';
  renderInventory();
  showToast(`${qty} unit "${name}" berhasil digenerate kodenya!`);
});

let currentStickerIds = [];
const selectedAssetIds = new Set();

function updateQrSelectionCount() {
  const el = document.getElementById('qr-sel-count');
  if (el) el.textContent = selectedAssetIds.size > 0 ? `${selectedAssetIds.size} dipilih` : 'Semua';
}

window.toggleAssetCheck = function (id, checked) {
  if (checked) selectedAssetIds.add(id);
  else selectedAssetIds.delete(id);
  updateQrSelectionCount();
};

document.getElementById('inv-select-all')?.addEventListener('change', (e) => {
  const filtered = getFilteredAssets();
  if (e.target.checked) filtered.forEach((a) => selectedAssetIds.add(a.id));
  else filtered.forEach((a) => selectedAssetIds.delete(a.id));
  renderInventory();
  updateQrSelectionCount();
});

function getTargetQrAssetIds() {
  if (selectedAssetIds.size > 0) return Array.from(selectedAssetIds);
  return getFilteredAssets().map((a) => a.id);
}

window.openQrStickers = function (assetIds) {
  currentStickerIds = assetIds;
  const items = state.assets.filter((a) => assetIds.includes(a.id));
  const area = document.getElementById('sticker-print-area');
  area.innerHTML = items
    .map(
      (a, idx) => `
      <div class="sticker-10x3">
        <div id="qr-box-${idx}" class="sticker-qr"></div>
        <div style="flex:1; min-width:0;">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; margin-bottom:2px;">
            <img src="logo-evoline.png" alt="Evoline" style="height:12px; width:auto; object-fit:contain;" />
            <span style="font-size:9px; font-weight:800; background:#facc15; color:#111827; padding:1px 5px; border-radius:4px;">Modul ${a.moduleInfo || '1/1'}</span>
          </div>
          <div style="font-size:12.5px; font-weight:900; color:#facc15; letter-spacing:0.3px;">${a.id}</div>
          <div style="font-size:10.5px; font-weight:600; color:#ffffff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:1px;">${a.name}</div>
        </div>
      </div>`
    )
    .join('');

  document.getElementById('sticker-modal').classList.remove('hidden');

  // Render QR codes
  items.forEach((a, idx) => {
    const target = document.getElementById(`qr-box-${idx}`);
    if (target && typeof QRCode !== 'undefined') {
      new QRCode(target, {
        text: `${a.id} | ${a.name} (${a.moduleInfo || '1/1'})`,
        width: 78,
        height: 78,
        correctLevel: QRCode.CorrectLevel.M,
      });
    }
  });
};

document.getElementById('btn-print-selected-qr')?.addEventListener('click', () => {
  const ids = getTargetQrAssetIds();
  if (ids.length === 0) {
    showToast('Tidak ada barang untuk dicetak.');
    return;
  }
  openQrStickers(ids);
});

async function downloadQrStickersPng(assetIds) {
  const items = state.assets.filter((a) => assetIds.includes(a.id));
  if (items.length === 0) {
    showToast('Tidak ada barang untuk didownload.');
    return;
  }

  // Render high-res canvas: 1000x300 px per sticker (rasio 10x3 cm), 2 kolom per baris
  const stW = 1000;
  const stH = 300;
  const gap = 28;
  const cols = items.length === 1 ? 1 : 2;
  const rows = Math.ceil(items.length / cols);

  const canvas = document.createElement('canvas');
  canvas.width = cols * stW + (cols + 1) * gap;
  canvas.height = rows * stH + (rows + 1) * gap;
  const ctx = canvas.getContext('2d');
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 0, canvas.width, canvas.height);

  // Load white Evoline logo
  const logoImg = await new Promise((resolve) => {
    const im = new Image();
    im.onload = () => resolve(im);
    im.onerror = () => resolve(null);
    im.src = 'logo-evoline.png';
  });

  // Helper to generate QR canvas via QRCode
  for (let i = 0; i < items.length; i++) {
    const a = items[i];
    const col = i % cols;
    const row = Math.floor(i / cols);
    const x = gap + col * (stW + gap);
    const y = gap + row * (stH + gap);

    // Black card + yellow border & left stripe
    ctx.fillStyle = '#111827';
    ctx.fillRect(x, y, stW, stH);
    ctx.strokeStyle = '#facc15';
    ctx.lineWidth = 8;
    ctx.strokeRect(x + 4, y + 4, stW - 8, stH - 8);
    ctx.fillStyle = '#facc15';
    ctx.fillRect(x, y, 36, stH);

    // White QR box
    const qrBoxSize = 230;
    const qrX = x + 58;
    const qrY = y + 35;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(qrX, qrY, qrBoxSize, qrBoxSize);

    if (typeof QRCode !== 'undefined') {
      const tmp = document.createElement('div');
      new QRCode(tmp, { text: `${a.id} | ${a.name} (${a.moduleInfo || '1/1'})`, width: 206, height: 206, correctLevel: QRCode.CorrectLevel.M });
      const qrCanvas = tmp.querySelector('canvas');
      if (qrCanvas) ctx.drawImage(qrCanvas, qrX + 12, qrY + 12, 206, 206);
    }

    // Text & Logo
    const tx = qrX + qrBoxSize + 30;
    if (logoImg) {
      const lh = 34;
      const lw = (logoImg.width / logoImg.height) * lh;
      ctx.drawImage(logoImg, tx, y + 40, lw, lh);
    }

    // Modul badge
    const modTxt = `Modul ${a.moduleInfo || '1/1'}`;
    ctx.fillStyle = '#facc15';
    ctx.fillRect(x + stW - 185, y + 38, 155, 38);
    ctx.fillStyle = '#111827';
    ctx.font = 'bold 21px Arial, sans-serif';
    ctx.fillText(modTxt, x + stW - 172, y + 64);

    // Asset ID
    ctx.fillStyle = '#facc15';
    ctx.font = '900 38px Arial, sans-serif';
    ctx.fillText(a.id, tx, y + 145);

    // Asset Name
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 26px Arial, sans-serif';
    ctx.fillText(a.name.slice(0, 34), tx, y + 205);
  }

  const link = document.createElement('a');
  link.download = `evoline-qr-stiker-${items.length}item.png`;
  link.href = canvas.toDataURL('image/png');
  link.click();
  showToast(`Berhasil download ${items.length} stiker QR (.PNG)!`);
}

document.getElementById('btn-download-qr-png')?.addEventListener('click', () => {
  downloadQrStickersPng(getTargetQrAssetIds());
});
document.getElementById('btn-sticker-download-png')?.addEventListener('click', () => {
  downloadQrStickersPng(currentStickerIds.length ? currentStickerIds : getTargetQrAssetIds());
});

document.getElementById('btn-sticker-close')?.addEventListener('click', () => {
  document.getElementById('sticker-modal').classList.add('hidden');
  document.getElementById('sticker-modal').classList.remove('print-active');
});
document.getElementById('btn-sticker-print')?.addEventListener('click', () => {
  document.querySelectorAll('.modal-backdrop').forEach((m) => m.classList.remove('print-active'));
  document.getElementById('sticker-modal').classList.add('print-active');
  window.print();
});

window.setTank = function (idx, val) {
  state.co2Tanks[idx].fillPct = val;
  state.co2Tanks[idx].pressureBar = Math.round(val * 0.65);
  window.EvolineStore.saveLocalState(state);
  renderInventory();
};
window.setCons = function (idx, val) {
  state.consumables[idx].qty = Math.max(0, val);
  window.EvolineStore.saveLocalState(state);
  renderInventory();
};
window.setAssetCondition = function (idx, val) {
  state.assets[idx].condition = val;
  window.EvolineStore.saveLocalState(state);
  renderInventory();
  showToast(`Kondisi ${state.assets[idx].id} diubah ke ${val}.`);
};
window.setAssetStatus = function (idx, val) {
  state.assets[idx].status = val;
  window.EvolineStore.saveLocalState(state);
  showToast('Status aset diperbarui.');
};
window.setK3 = function (idx, val) {
  state.k3Checklist[idx].checked = val;
  window.EvolineStore.saveLocalState(state);
  renderInventory();
};
document.getElementById('btn-reset-k3').addEventListener('click', () => {
  state.k3Checklist.forEach((k) => (k.checked = false));
  window.EvolineStore.saveLocalState(state);
  renderInventory();
});

/* ==================== PACKING LIST / ITEM KERJA ==================== */
function renderPackingRules() {
  if (!Array.isArray(state.packingRules) || state.packingRules.length === 0) {
    state.packingRules = JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_PACKING_RULES || []));
  }

  // Populate dropdown barang/paket tanpa perlu mengetik ID
  const sel = document.getElementById('new-packing-item');
  if (sel) {
    const nonPb = state.pricelist.filter((p) => !p.id.startsWith('dec_pb_'));
    sel.innerHTML =
      `<option value="dec_pb_::Photobooth (Semua Ukuran)">Photobooth (Semua Ukuran)</option>` +
      nonPb.map((p) => `<option value="${p.id}::${p.name}">${p.name}</option>`).join('');
  }

  const container = document.getElementById('packing-rules-list');
  container.innerHTML = state.packingRules
    .map(
      (r, idx) => `
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:8px;">
          <input type="text" id="packing-title-${idx}" class="form-input" style="font-weight:800; font-size:13.5px;" value="${r.title}" />
          <div style="display:flex; gap:6px; flex-shrink:0;">
            <button type="button" class="btn btn-primary btn-sm" onclick="savePackingRuleEdit(${idx})">💾 Simpan</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="deletePackingRule(${idx})">Hapus</button>
          </div>
        </div>
        <label class="form-label">Daftar Barang Bawaan (1 item per baris):</label>
        <textarea id="packing-items-${idx}" class="form-input" rows="5">${(r.items || []).join('\n')}</textarea>
      </div>`
    )
    .join('');
}

window.savePackingRuleEdit = function (idx) {
  const titleEl = document.getElementById(`packing-title-${idx}`);
  const itemsEl = document.getElementById(`packing-items-${idx}`);
  if (titleEl && titleEl.value.trim()) state.packingRules[idx].title = titleEl.value.trim();
  if (itemsEl) state.packingRules[idx].items = itemsEl.value.split('\n').map((s) => s.trim()).filter(Boolean);
  window.EvolineStore.saveLocalState(state);
  showToast(`Aturan "${state.packingRules[idx].title}" berhasil diperbarui!`);
};

window.deletePackingRule = function (idx) {
  state.packingRules.splice(idx, 1);
  window.EvolineStore.saveLocalState(state);
  renderPackingRules();
};

document.getElementById('btn-add-packing-rule')?.addEventListener('click', () => {
  const val = document.getElementById('new-packing-item')?.value || '';
  const listTxt = document.getElementById('new-packing-list')?.value || '';
  const [matchPrefix, title] = val.split('::');
  const items = listTxt.split('\n').map((s) => s.trim()).filter(Boolean);

  if (!matchPrefix) return;
  if (items.length === 0) {
    showToast('Ketik minimal 1 barang bawaan di kolom daftar.');
    return;
  }

  const existingIdx = state.packingRules.findIndex((r) => r.matchPrefix === matchPrefix);
  if (existingIdx >= 0) {
    state.packingRules[existingIdx].items = items;
    showToast(`Aturan untuk "${title}" diperbarui.`);
  } else {
    state.packingRules.unshift({
      id: 'rule_' + Date.now(),
      matchPrefix,
      title,
      items,
    });
    showToast(`Aturan untuk "${title}" ditambahkan.`);
  }

  window.EvolineStore.saveLocalState(state);
  document.getElementById('new-packing-list').value = '';
  renderPackingRules();
});

window.openOrderPackingList = function (orderId) {
  const order = state.bookings.find((b) => b.id === orderId);
  if (!order) return;

  const sections = (order.items || []).map((it) => {
    const rule = (state.packingRules || []).find((r) => (it.id || '').startsWith(r.matchPrefix));
    let checklist = rule ? [...rule.items] : [`${it.qty}x ${it.name} + kelengkapan standar`];

    // Hitung otomatis jumlah modul Photobooth sesuai ukuran di invoice (1,22=1 modul, 2,44=2 modul, 3,66=3 modul, dst)
    if ((it.id || '').startsWith('dec_pb_')) {
      const pbNum = Number(it.id.replace('dec_pb_', '')) || 1;
      const totalModuls = pbNum * (Number(it.qty) || 1);
      const penyangga = totalModuls + 1;
      checklist = [
        `${totalModuls}x Modul Photobooth (1,22 x 2,44 m)`,
        `${penyangga}x Besi Penyangga`,
        `${totalModuls}x Pemberat`,
        `${totalModuls * 2}x Plat Besi Sambungan Modul ke Penyangga`,
        `1 Set Baut & Mur`,
        `1x Gun Tacker + Isi Staples (Stepless)`,
        `1x Hot Gun`,
        `1x Impact Drill`,
        `1x Kain Hitam Penutup Belakang`,
        `1x Cetak MMT (${it.name})`,
      ];
    }

    return `
      <div style="margin-bottom:14px; border:1px solid #cbd5e1; border-radius:10px; padding:12px;">
        <div style="font-weight:800; font-size:14px; margin-bottom:8px; color:#111827;">📦 ${it.qty}x ${it.name}</div>
        ${checklist.map((c) => `<label style="display:flex; align-items:center; gap:8px; font-size:13px; padding:4px 0;"><input type="checkbox" /> <span>${c}</span></label>`).join('')}
      </div>`;
  });

  document.getElementById('packing-print-area').innerHTML = `
    <div style="margin-bottom:14px;">
      <h3 style="font-size:18px; font-weight:800;">ITEM KERJA / PACKING LIST CREW</h3>
      <div style="font-size:13px; color:#475569;">Order: <strong>${order.id}</strong> • Klien: <strong>${order.clientName}</strong> • Tgl: <strong>${order.date}</strong></div>
      <div style="font-size:12.5px; color:#475569;">Lokasi: ${order.address}</div>
    </div>
    ${sections.join('')}
  `;
  document.getElementById('packing-modal').classList.remove('hidden');
};

document.getElementById('btn-packing-close')?.addEventListener('click', () => {
  document.getElementById('packing-modal').classList.add('hidden');
  document.getElementById('packing-modal').classList.remove('print-active');
});
document.getElementById('btn-packing-print')?.addEventListener('click', () => {
  document.querySelectorAll('.modal-backdrop').forEach((m) => m.classList.remove('print-active'));
  document.getElementById('packing-modal').classList.add('print-active');
  window.print();
});

/* ==================== AUTO-COMPRESS GAMBAR (MAKS 300 KB) ==================== */
async function compressImageUnder300KB(file, initialMaxDim = 640) {
  const MAX_BYTES = 300 * 1024;
  const img = await new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = (e) => {
      const im = new Image();
      im.onload = () => resolve(im);
      im.onerror = reject;
      im.src = e.target.result;
    };
    reader.onerror = reject;
    reader.readAsDataURL(file);
  });

  let maxDim = initialMaxDim;
  let quality = 0.86;
  let dataUrl = '';

  for (let attempt = 0; attempt < 10; attempt++) {
    const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
    const w = Math.max(64, Math.round(img.width * scale));
    const h = Math.max(64, Math.round(img.height * scale));
    const canvas = document.createElement('canvas');
    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(img, 0, 0, w, h);

    dataUrl = canvas.toDataURL('image/webp', quality);
    if (!dataUrl.startsWith('data:image/webp')) {
      dataUrl = canvas.toDataURL('image/jpeg', quality);
    }

    const approxBytes = Math.round((dataUrl.length * 3) / 4);
    if (approxBytes <= MAX_BYTES) {
      return { dataUrl, sizeKB: Math.round(approxBytes / 1024), origKB: Math.round(file.size / 1024) };
    }
    quality = Math.max(0.35, quality - 0.1);
    if (attempt >= 4) maxDim = Math.max(160, Math.round(maxDim * 0.78));
  }
  const approxBytes = Math.round((dataUrl.length * 3) / 4);
  return { dataUrl, sizeKB: Math.round(approxBytes / 1024), origKB: Math.round(file.size / 1024) };
}

/* ==================== PRICELIST DB ==================== */
function renderPricelistDb() {
  document.getElementById('pricelist-tbody').innerHTML = state.pricelist
    .map(
      (p, idx) => `
      <tr>
        <td style="min-width:130px;">
          <div style="display:flex; align-items:center; gap:6px;">
            ${
              p.customImage
                ? `<img src="${p.customImage}" alt="${p.name}" style="width:36px; height:36px; border-radius:8px; object-fit:cover; border:1px solid #cbd5e1;" />`
                : `<div style="width:36px; height:36px; border-radius:8px; background:#fef9c3; display:grid; place-items:center; font-size:16px; border:1px solid #fde047;">📦</div>`
            }
            <label class="btn btn-outline btn-sm" style="cursor:pointer; padding:4px 7px; font-size:11px;">
              📷 Ganti
              <input type="file" accept="image/*" style="display:none;" onchange="uploadItemIcon(${idx}, this)" />
            </label>
            ${p.customImage ? `<button type="button" class="btn btn-danger btn-sm" style="padding:4px 6px; font-size:11px;" onclick="resetItemIcon(${idx})">✕</button>` : ''}
          </div>
        </td>
        <td><span class="badge badge-draft">${p.category}</span></td>
        <td><strong>${p.name}</strong></td>
        <td>${p.unit}</td>
        <td><input type="number" class="form-input" style="width:120px;" step="25000" value="${p.price}" onchange="editPrice(${idx}, 'price', Number(this.value))" /></td>
        <td><input type="number" class="form-input" style="width:110px;" step="10000" value="${p.hpp}" onchange="editPrice(${idx}, 'hpp', Number(this.value))" /></td>
        <td><input type="number" class="form-input" style="width:70px;" value="${p.stock}" onchange="editPrice(${idx}, 'stock', Number(this.value))" /></td>
      </tr>`
    )
    .join('');
}

window.uploadItemIcon = async function (idx, inputEl) {
  const file = inputEl.files?.[0];
  if (!file) return;
  try {
    const res = await compressImageUnder300KB(file, 520);
    state.pricelist[idx].customImage = res.dataUrl;
    window.EvolineStore.saveLocalState(state);
    renderPricelistDb();
    showToast(`Icon dikompres otomatis (${res.origKB} KB → ${res.sizeKB} KB) & disimpan!`);
  } catch (err) {
    showToast('Gagal memproses gambar: ' + err.message);
  }
};

window.resetItemIcon = function (idx) {
  delete state.pricelist[idx].customImage;
  window.EvolineStore.saveLocalState(state);
  renderPricelistDb();
  showToast('Icon dikembalikan ke default.');
};

window.editPrice = function (idx, field, val) {
  state.pricelist[idx][field] = val;
  window.EvolineStore.saveLocalState(state);
  showToast('Pricelist diperbarui.');
};

document.getElementById('btn-reset-pricelist').addEventListener('click', () => {
  state.pricelist = JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_PRICELIST));
  window.EvolineStore.saveLocalState(state);
  renderPricelistDb();
  showToast('Pricelist dikembalikan ke data brosur default.');
});

document.getElementById('btn-sync-pricelist-sb').addEventListener('click', async () => {
  const res = await window.EvolineStore.syncPricelistToSupabase(state.pricelist);
  showToast(res.ok ? 'Seluruh pricelist berhasil di-push ke Supabase!' : 'Atur koneksi Supabase terlebih dahulu di menu Pengaturan.');
});

/* ==================== SETTINGS, USER RESET & EXPORT ==================== */
async function renderSettings() {
  const cfg = window.EvolineStore.getSupabaseConfig();
  document.getElementById('sb-url').value = cfg.url || '';
  document.getElementById('sb-key').value = cfg.anonKey || '';

  const pinEl = document.getElementById('owner-reset-pin');
  if (pinEl) pinEl.value = localStorage.getItem('evoline_owner_reset_pin') || 'EVOLINE2027';

  const tbody = document.getElementById('users-mgmt-tbody');
  if (tbody) {
    tbody.innerHTML = `<tr><td colspan="4" style="color:#64748b;">Memuat daftar akun...</td></tr>`;
    const res = await window.EvolineStore.listSevencoUsers();
    if (!res.ok) {
      tbody.innerHTML = `<tr><td colspan="4" style="color:#dc2626;">Gagal memuat akun sevenco_users.</td></tr>`;
      return;
    }
    tbody.innerHTML = res.users
      .map((u, idx) => {
        const isOwner = u.email === 'reza@sevenco.pro' || u.email === 'rizaltiger@sevenco.pro';
        return `
          <tr>
            <td><strong>${u.name || '-'}</strong></td>
            <td><code>${u.email}</code></td>
            <td><span class="badge ${isOwner ? 'badge-paid' : 'badge-draft'}">${isOwner ? 'Owner' : 'Admin'}</span></td>
            <td>
              <div style="display:flex; gap:6px;">
                <input type="password" id="reset-pass-${idx}" class="form-input" style="max-width:170px;" placeholder="Password baru..." />
                <button type="button" class="btn btn-primary btn-sm" onclick="ownerResetUserPass('${u.email}', 'reset-pass-${idx}')">Reset</button>
              </div>
            </td>
          </tr>`;
      })
      .join('');
  }
}

document.getElementById('btn-save-reset-pin')?.addEventListener('click', () => {
  const val = document.getElementById('owner-reset-pin').value.trim();
  if (!val) {
    showToast('Kode Otorisasi tidak boleh kosong.');
    return;
  }
  localStorage.setItem('evoline_owner_reset_pin', val);
  showToast('Kode Otorisasi Lupa Password disimpan!');
});

window.ownerResetUserPass = async function (email, inputId) {
  const newPass = document.getElementById(inputId)?.value || '';
  if (newPass.length < 4) {
    showToast('Password baru minimal 4 karakter.');
    return;
  }
  const res = await window.EvolineStore.updateSevencoPassword(email, newPass);
  if (res.ok) {
    document.getElementById(inputId).value = '';
    showToast(`Password untuk ${email} berhasil di-reset!`);
  } else {
    showToast(res.error || 'Gagal reset password.');
  }
};

document.getElementById('btn-save-sb').addEventListener('click', async () => {
  const url = document.getElementById('sb-url').value;
  const key = document.getElementById('sb-key').value;
  window.EvolineStore.saveSupabaseConfig(url, key);
  await refreshSupabaseSync();
  showToast('Konfigurasi Supabase disimpan & dites.');
});

document.getElementById('btn-exp-json').addEventListener('click', () => {
  const blob = new Blob([JSON.stringify(state, null, 2)], { type: 'application/json' });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `evoline-backup-${new Date().toISOString().split('T')[0]}.json`;
  a.click();
});

document.getElementById('btn-exp-csv').addEventListener('click', () => {
  const hdr = ['ID', 'Tanggal', 'Klien', 'HP', 'Alamat', 'Status', 'Total', 'HPP'];
  const rows = state.bookings.map((b) => {
    const { grandTotal } = window.EvolineStore.computeInvoiceTotals(b, state);
    return [b.id, b.date, b.clientName, b.phone, b.address, b.status, grandTotal, b.hpp || 0].map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',');
  });
  const blob = new Blob([[hdr.join(','), ...rows].join('\n')], { type: 'text/csv;charset=utf-8;' });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `evoline-orders-${new Date().toISOString().split('T')[0]}.csv`;
  a.click();
});

document.getElementById('imp-json').addEventListener('change', (e) => {
  const file = e.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (ev) => {
    try {
      const parsed = JSON.parse(ev.target.result);
      if (!parsed.pricelist || !parsed.bookings) throw new Error('Format JSON tidak valid');
      state = parsed;
      window.EvolineStore.saveLocalState(state);
      renderAnalytics();
      showToast('Backup JSON berhasil di-restore!');
    } catch (err) {
      showToast('Gagal restore: ' + err.message);
    }
  };
  reader.readAsText(file);
});

document.getElementById('imp-favicon')?.addEventListener('change', async (e) => {
  const file = e.target.files?.[0];
  if (!file) return;
  try {
    const res = await compressImageUnder300KB(file, 192);
    localStorage.setItem('evoline_custom_favicon', res.dataUrl);
    document.getElementById('preview-favicon').src = res.dataUrl;
    document.querySelectorAll('link[rel="icon"], link[rel="shortcut icon"]').forEach((lk) => {
      lk.href = res.dataUrl;
    });
    showToast(`Favicon diperbarui (${res.origKB} KB → ${res.sizeKB} KB)!`);
  } catch (err) {
    showToast('Gagal mengganti favicon: ' + err.message);
  }
});

function bootAdminApp() {
  const isOwner = currentUser && currentUser.accessRole === 'owner';
  const analyticsNav = document.querySelector('.nav-item[data-tab="tab-analytics"]');
  const settingsNav = document.querySelector('.nav-item[data-tab="tab-settings"]');
  if (analyticsNav) analyticsNav.classList.toggle('hidden', !isOwner);
  if (settingsNav) settingsNav.classList.toggle('hidden', !isOwner);

  const displayName = currentUser?.name || currentUser?.email || 'User';
  document.getElementById('topbar-avatar').textContent = displayName.charAt(0).toUpperCase();
  document.getElementById('topbar-username').textContent = displayName;
  document.getElementById('topbar-role').textContent = isOwner ? 'Owner' : 'Admin';

  openTab(isOwner ? 'tab-analytics' : 'tab-pos');
  refreshSupabaseSync();
}

// Auto-sync antar tab (ketika ada order baru dari index.html) & saat tab admin difokuskan
window.addEventListener('storage', (e) => {
  if (e.key === 'evoline_sfx_pos_v3') {
    state = window.EvolineStore.loadLocalState();
    if (currentUser?.accessRole === 'owner') renderAnalytics();
    renderOrders();
    showToast('Order baru masuk ke dashboard!');
  }
});

window.addEventListener('focus', () => {
  if (getLoggedUser()) {
    state = window.EvolineStore.loadLocalState();
    if (currentUser?.accessRole === 'owner') renderAnalytics();
    renderOrders();
    refreshSupabaseSync();
  }
});

checkAuth();
