/* ==========================================================================
   Evoline Event Supplies — Supabase & LocalStorage Sync Layer
   Siap dihubungkan ke database Supabase Seven&Co
   ========================================================================== */

(function () {
  const STATE_KEY = 'evoline_sfx_pos_v3';
  const SUPABASE_CFG_KEY = 'evoline_supabase_cfg_v1';

  // Koneksi default ke Supabase Seven&Co
  const DEFAULT_SUPABASE_CFG = {
    url: 'https://jsjdhkkjwnspxppgcakh.supabase.co',
    anonKey: 'sb_publishable_1w3iQxOdW01P4KlY2leY2w_he9diEaR',
  };

  function getSupabaseConfig() {
    try {
      const saved = JSON.parse(localStorage.getItem(SUPABASE_CFG_KEY) || '{}');
      return {
        url: (saved.url || DEFAULT_SUPABASE_CFG.url || '').replace(/\/+$/, ''),
        anonKey: saved.anonKey || DEFAULT_SUPABASE_CFG.anonKey || '',
      };
    } catch {
      return DEFAULT_SUPABASE_CFG;
    }
  }

  function saveSupabaseConfig(url, anonKey) {
    localStorage.setItem(
      SUPABASE_CFG_KEY,
      JSON.stringify({
        url: (url || '').trim().replace(/\/+$/, ''),
        anonKey: (anonKey || '').trim(),
      })
    );
  }

  function isSupabaseConfigured() {
    const cfg = getSupabaseConfig();
    return Boolean(cfg.url && cfg.anonKey);
  }

  async function sbRequest(table, method = 'GET', body = null, query = '') {
    const cfg = getSupabaseConfig();
    if (!cfg.url || !cfg.anonKey) return { ok: false, reason: 'not_configured' };

    const headers = {
      apikey: cfg.anonKey,
      Authorization: `Bearer ${cfg.anonKey}`,
      'Content-Type': 'application/json',
      Prefer: method === 'POST' ? 'resolution=merge-duplicates,return=representation' : 'return=representation',
    };

    const res = await fetch(`${cfg.url}/rest/v1/${table}${query}`, {
      method,
      headers,
      body: body ? JSON.stringify(body) : undefined,
    });

    if (!res.ok) {
      const errText = await res.text();
      return { ok: false, status: res.status, error: errText };
    }
    const data = method === 'DELETE' ? [] : await res.json();
    return { ok: true, data };
  }

  function createInitialState() {
    return {
      pricelist: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_PRICELIST)),
      assets: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_ASSETS)),
      packingRules: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_PACKING_RULES || [])),
      co2Tanks: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_TANKS)),
      consumables: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_CONSUMABLES)),
      k3Checklist: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_K3)),
      bookings: JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_BOOKINGS)),
      cleaningFeeDefault: 250000,
      securityDepositDefault: 500000,
      defaultTransportFee: 250000,
      lastSyncAt: null,
    };
  }

  function loadLocalState() {
    try {
      const raw = localStorage.getItem(STATE_KEY);
      if (!raw) return createInitialState();
      const parsed = JSON.parse(raw);
      if (!parsed || !Array.isArray(parsed.pricelist) || !Array.isArray(parsed.bookings)) {
        return createInitialState();
      }
      if (!Array.isArray(parsed.packingRules)) {
        parsed.packingRules = JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_PACKING_RULES || []));
      }
      if (!Array.isArray(parsed.assets) || parsed.assets.length < 15) {
        parsed.assets = JSON.parse(JSON.stringify(window.EVOLINE_DEFAULT_ASSETS));
      }
      return parsed;
    } catch {
      return createInitialState();
    }
  }

  function saveLocalState(state) {
    localStorage.setItem(STATE_KEY, JSON.stringify(state));
  }

  function computeInvoiceTotals(inv, state) {
    const itemsSubtotal = (inv.items || []).reduce((sum, it) => {
      const qty = Number(it.qty) || 0;
      const dur = Number(it.duration) || 1;
      const price = Number(it.price) || 0;
      return sum + qty * dur * price;
    }, 0);
    const discountAmount =
      inv.discountType === 'percent'
        ? Math.round(itemsSubtotal * ((Number(inv.discountVal) || 0) / 100))
        : Number(inv.discountVal) || 0;
    const transport = Number(inv.transportFee) || 0;
    const cleaning = inv.cleaningFee ? (state?.cleaningFeeDefault || 250000) : 0;
    const deposit = inv.securityDeposit ? (state?.securityDepositDefault || 500000) : 0;
    const revenueTotal = Math.max(0, itemsSubtotal - discountAmount + transport + cleaning);
    const grandTotal = revenueTotal + deposit;
    return { itemsSubtotal, discountAmount, transport, cleaning, deposit, revenueTotal, grandTotal };
  }

  async function pullFromSupabase(state) {
    if (!isSupabaseConfigured()) return { synced: false, reason: 'local_only' };
    try {
      const [bRes, pRes] = await Promise.all([
        sbRequest('evoline_bookings', 'GET', null, '?select=*&order=created_at.desc'),
        sbRequest('evoline_pricelist', 'GET', null, '?select=*'),
      ]);

      if (!bRes.ok && !pRes.ok) {
        return { synced: false, error: bRes.error || pRes.error };
      }

      if (bRes.ok && Array.isArray(bRes.data)) {
        state.bookings = bRes.data.map((row) => ({
          id: row.id,
          date: row.event_date,
          clientName: row.client_name,
          phone: row.client_phone,
          venueType: row.venue_type,
          address: row.address,
          loadInTime: row.load_in_time || '',
          smokeDetectorReady: Boolean(row.smoke_detector_ready),
          items: Array.isArray(row.items) ? row.items : [],
          discountType: row.discount_type || 'nominal',
          discountVal: Number(row.discount_val) || 0,
          transportFee: Number(row.transport_fee) || 0,
          cleaningFee: Boolean(row.cleaning_fee),
          securityDeposit: Boolean(row.security_deposit),
          hpp: Number(row.hpp) || 0,
          status: row.status || 'Draft',
        }));
      }

      if (pRes.ok && Array.isArray(pRes.data) && pRes.data.length > 0) {
        state.pricelist = pRes.data.map((r) => ({
          id: r.id,
          category: r.category,
          name: r.name,
          unit: r.unit_label || 'hari',
          desc: r.description || '',
          price: Number(r.price) || 0,
          hpp: Number(r.hpp) || 0,
          stock: Number(r.stock_total) || 1,
        }));
      }

      state.lastSyncAt = new Date().toISOString();
      saveLocalState(state);
      return { synced: true };
    } catch (err) {
      return { synced: false, error: err.message };
    }
  }

  async function upsertBookingToSupabase(booking, state) {
    if (!isSupabaseConfigured()) return { ok: false, reason: 'local_only' };
    const { grandTotal } = computeInvoiceTotals(booking, state);
    return sbRequest('evoline_bookings', 'POST', {
      id: booking.id,
      event_date: booking.date,
      client_name: booking.clientName,
      client_phone: booking.phone,
      venue_type: booking.venueType || 'Indoor',
      address: booking.address || '-',
      load_in_time: booking.loadInTime || '',
      smoke_detector_ready: Boolean(booking.smokeDetectorReady),
      items: booking.items || [],
      discount_type: booking.discountType || 'nominal',
      discount_val: Number(booking.discountVal) || 0,
      transport_fee: Number(booking.transportFee) || 0,
      cleaning_fee: Boolean(booking.cleaningFee),
      security_deposit: Boolean(booking.securityDeposit),
      hpp: Number(booking.hpp) || 0,
      total_amount: grandTotal,
      status: booking.status || 'Draft',
      notes: booking.notes || '',
    });
  }

  async function deleteBookingFromSupabase(id) {
    if (!isSupabaseConfigured()) return { ok: false, reason: 'local_only' };
    return sbRequest('evoline_bookings', 'DELETE', null, `?id=eq.${encodeURIComponent(id)}`);
  }

  async function syncPricelistToSupabase(pricelist) {
    if (!isSupabaseConfigured()) return { ok: false, reason: 'local_only' };
    const rows = pricelist.map((p) => ({
      id: p.id,
      category: p.category,
      name: p.name,
      unit_label: p.unit,
      description: p.desc || '',
      price: Number(p.price) || 0,
      hpp: Number(p.hpp) || 0,
      stock_total: Number(p.stock) || 1,
      is_active: true,
    }));
    return sbRequest('evoline_pricelist', 'POST', rows);
  }

  async function loginWithSevencoUser(identifier, password) {
    const raw = (identifier || '').trim().toLowerCase();
    const email = raw.includes('@') ? raw : `${raw}@sevenco.pro`;
    const res = await sbRequest('sevenco_users', 'GET', null, `?email=eq.${encodeURIComponent(email)}&select=email,password,name,divisi,role`);
    if (!res.ok || !Array.isArray(res.data) || res.data.length === 0) {
      return { ok: false, error: 'Akun tidak ditemukan di database sevenco_users.' };
    }
    const user = res.data[0];
    if (String(user.password || '') !== String(password || '')) {
      return { ok: false, error: 'Password salah.' };
    }
    const isOwner = user.email === 'reza@sevenco.pro' || user.email === 'rizaltiger@sevenco.pro';
    return {
      ok: true,
      user: {
        email: user.email,
        name: user.name || user.email.split('@')[0],
        divisi: user.divisi || '',
        accessRole: isOwner ? 'owner' : 'admin',
      },
    };
  }

  async function listSevencoUsers() {
    const res = await sbRequest('sevenco_users', 'GET', null, '?select=email,name,divisi,role&order=email.asc');
    if (!res.ok) return { ok: false, error: res.error || 'Gagal memuat daftar akun' };
    return { ok: true, users: res.data || [] };
  }

  async function updateSevencoPassword(emailInput, newPassword) {
    const raw = (emailInput || '').trim().toLowerCase();
    const email = raw.includes('@') ? raw : `${raw}@sevenco.pro`;
    const res = await sbRequest('sevenco_users', 'PATCH', { password: newPassword }, `?email=eq.${encodeURIComponent(email)}`);
    if (!res.ok) return { ok: false, error: res.error || 'Gagal memperbarui password' };
    return { ok: true };
  }

  async function verifyOwnerAuthCode(code) {
    const trimmed = (code || '').trim();
    if (!trimmed) return false;
    const savedPin = localStorage.getItem('evoline_owner_reset_pin') || 'EVOLINE2027';
    if (trimmed === savedPin) return true;
    // Juga izinkan otorisasi menggunakan password salah satu akun Owner di sevenco_users
    const res = await sbRequest(
      'sevenco_users',
      'GET',
      null,
      `?email=in.(reza@sevenco.pro,rizaltiger@sevenco.pro)&select=email,password`
    );
    if (res.ok && Array.isArray(res.data)) {
      return res.data.some((u) => String(u.password || '') === trimmed);
    }
    return false;
  }

  window.EvolineStore = {
    getSupabaseConfig,
    saveSupabaseConfig,
    isSupabaseConfigured,
    createInitialState,
    loadLocalState,
    saveLocalState,
    computeInvoiceTotals,
    pullFromSupabase,
    upsertBookingToSupabase,
    deleteBookingFromSupabase,
    syncPricelistToSupabase,
    loginWithSevencoUser,
    listSevencoUsers,
    updateSevencoPassword,
    verifyOwnerAuthCode,
  };
})();
