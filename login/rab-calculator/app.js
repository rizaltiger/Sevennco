// =============================================
// DEFAULT DATABASE (Bisa diganti/diedit di tab Database)
// =============================================
let database = [
  { id: 1, category: 'panggung', name: 'Panggung Rigging 8x6m', unit: 'set', price: 4500000 },
  { id: 2, category: 'panggung', name: 'Frame Custom Design', unit: 'pax', price: 3500000 },
  { id: 3, category: 'panggung', name: 'Panggung Terob 8 x 6', unit: 'pax', price: 2100000 },
  { id: 17, category: 'panggung', name: 'Barikade 80m', unit: 'set', price: 2000000 },
  { id: 18, category: 'sound', name: 'Sound system 5.000 watt indoor', unit: 'set', price: 3500000 },
  { id: 19, category: 'sound', name: 'Sound sistem 10.000 watt outdoor', unit: 'set', price: 6000000 },
  { id: 20, category: 'sound', name: 'Sound system 20.000 watt outdoor spek standar artis', unit: 'set', price: 8000000 },
  { id: 21, category: 'sound', name: 'Lighting', unit: 'set', price: 2000000 },
  { id: 6, category: 'led', name: 'LED Screen Indoor (per meter)', unit: 'meter', price: 500000 },
  { id: 7, category: 'led', name: 'Genset 60 KVA (Otomatis LED)', unit: 'unit', price: 2500000 },
  { id: 8, category: 'led', name: 'Video Jockey (VJ)', unit: 'orang', price: 1500000 },
  { id: 9, category: 'katering', name: 'Snack Box (Siswa/Guru)', unit: 'pax', price: 15000 },
  { id: 10, category: 'katering', name: 'Makan Siang (Siswa/Guru)', unit: 'pax', price: 35000 },
  { id: 11, category: 'katering', name: 'Makan Siang VIP (Tamu Undangan)', unit: 'pax', price: 75000 },
  { id: 12, category: 'dokumentasi', name: 'Dokumentasi Yearvid', unit: 'paket', price: 5000000 },
  { id: 14, category: 'kaos', name: 'Kaos Siswa (Cotton Combed 24s)', unit: 'pcs', price: 55000 },
  { id: 22, category: 'kaos', name: 'Kaos Siswa (Cotton Combed 30s)', unit: 'pcs', price: 53000 },
  { id: 16, category: 'kaos', name: 'Jaket Panitia', unit: 'pcs', price: 165000 },
  { id: 24, category: 'panggung', name: 'Panggung Riging 10 x 8', unit: 'set', price: 5000000 }
];

let nextDbId = 25;

// =============================================
// STATE
// =============================================
const state = {
  fixedCosts: [
    { id: 'fc-2', name: 'Kebersihan', price: 500000, unit: 'pax', qty: 1 },
    { id: 'fc-3', name: 'Special Effect', price: 1500000, unit: 'pax', qty: 1 },
    { id: 'fc-4', name: 'Frame Dekorasi Panggung', price: 3000000, unit: 'pax', qty: 1 },
    { id: 'fc-5', name: 'Photobooth', price: 500000, unit: 'pax', qty: 1 },
    { id: 'fc-6', name: 'Intercom', price: 500000, unit: 'pax', qty: 1 },
    { id: 'fc-7', name: 'HT', price: 200000, unit: 'pax', qty: 1 },
    { id: 'fc-8', name: 'Dokumentasi', price: 3500000, unit: 'pax', qty: 1 },
    { id: 'fc-9', name: 'Live cam', price: 2500000, unit: 'pax', qty: 1 },
    { id: 'fc-11', name: 'Damkar', price: 300000, unit: 'pax', qty: 1 },
    { id: 'fc-12', name: 'Lanyard dan ID Card', price: 500000, unit: 'pax', qty: 1 },
    { id: 'fc-13', name: 'Flare', price: 250000, unit: 'pax', qty: 1 },
    { id: 'fc-14', name: 'Stage Manager', price: 1000000, unit: 'pax', qty: 1 },
    { id: 'fc-15', name: 'Konsumsi crew & vendor', price: 3000000, unit: 'pax', qty: 1 },
    { id: 'fc-16', name: 'MC', price: 3000000, unit: 'pax', qty: 1 },
    { id: 'fc-17', name: 'Band Opening', price: 4500000, unit: 'pax', qty: 1 },
    { id: 'fc-18', name: 'Cashback', price: 5000000, unit: 'pax', qty: 1 },
    { id: 'fc-19', name: 'Fee Crew', price: 5000000, unit: 'pax', qty: 1 }
  ],
  extraCosts: [],
  artists: [],
  kaos: [
    { id: 'ks-1', name: 'Kaos Siswa (Cotton Combed 24s)', price: 55000, qty: 500 },
    { id: 'ks-2', name: 'Kaos Guru (Polo Shirt)', price: 55000, qty: 50 }
  ],
  features: {
    panggung: { active: false, items: [{ dbId: 1, qty: 1 }, { dbId: 3, qty: 1 }, { dbId: 17, qty: 1 }] },
    sound: { active: false, items: [{ dbId: 18, qty: 1 }, { dbId: 21, qty: 1 }] },
    led: { active: false, meters: 15 },
    artis: { active: false },
    katering: { active: false, items: [{ dbId: 9, qty: 500 }, { dbId: 10, qty: 500 }, { dbId: 11, qty: 20 }] },
    dokumentasi: { active: false, items: [{ dbId: 12, qty: 1 }] }
  }
};

let history = JSON.parse(localStorage.getItem('eventRAB_history')) || [];
if (localStorage.getItem('eventRAB_database')) {
  database = JSON.parse(localStorage.getItem('eventRAB_database'));
  // Force update LED price if exists
  const ledItem = database.find(d => d.id == 6);
  if (ledItem) ledItem.price = 500000;
  // Force update Kaos prices if exists
  const ks1 = database.find(d => d.id == 14);
  if (ks1) { ks1.name = 'Kaos Siswa (Cotton Combed 24s)'; ks1.price = 55000; }
  const ks30s = database.find(d => d.id == 22);
  if (!ks30s) { database.push({ id: 22, category: 'kaos', name: 'Kaos Siswa (Cotton Combed 30s)', unit: 'pcs', price: 53000 }); }
  const ks2 = database.find(d => d.id == 15);
  if (ks2) ks2.price = 55000;

  // Force update Dokumentasi to Yearvid and remove others
  database = database.filter(d => d.category !== 'dokumentasi' || d.id == 12);
  const dokItem = database.find(d => d.id == 12);
  if (dokItem) {
    dokItem.name = 'Dokumentasi Yearvid';
    dokItem.price = 5000000;
    dokItem.unit = 'paket';
  } else {
    database.push({ id: 12, category: 'dokumentasi', name: 'Dokumentasi Yearvid', unit: 'paket', price: 5000000 });
  }

  // Force update Panggung and Sound additions
  const updateOrAdd = (id, cat, name, unit, price) => {
    let item = database.find(d => d.id === id);
    if (item) {
      item.name = name; item.category = cat; item.unit = unit; item.price = price;
    } else {
      database.push({ id, category: cat, name, unit, price });
    }
  };
  updateOrAdd(3, 'panggung', 'Panggung Terob 8 x 6', 'pax', 2100000);
  updateOrAdd(17, 'panggung', 'Barikade 80m', 'set', 2000000);
  database = database.filter(d => d.id !== 4 && d.id !== 5 && d.id !== 2);
  updateOrAdd(18, 'sound', 'Sound system 5.000 watt indoor', 'set', 3500000);
  updateOrAdd(19, 'sound', 'Sound sistem 10.000 watt outdoor', 'set', 6000000);
  updateOrAdd(20, 'sound', 'Sound system 20.000 watt outdoor spek standar artis', 'set', 8000000);
  updateOrAdd(21, 'sound', 'Lighting', 'set', 2000000);

  localStorage.setItem('eventRAB_database', JSON.stringify(database));

  nextDbId = Math.max(...database.map(d => d.id)) + 1;
}

// =============================================
// INITIALIZATION
// =============================================
document.addEventListener('DOMContentLoaded', () => {
  // Set default date to today
  document.getElementById('eventDate').valueAsDate = new Date();

  // Force reset all feature checkboxes
  document.querySelectorAll('.toggle-switch input[type="checkbox"]').forEach(cb => {
    cb.checked = false;
  });

  renderFixedCosts();
  renderExtraCosts();
  renderArtists();
  renderKaos();
  renderFeatureItems('panggung');
  renderFeatureItems('sound');
  renderFeatureItems('katering');
  renderFeatureItems('dokumentasi');

  renderDBTable();
  renderHistory();
  populateCatFilter();

  calculate();
});

// =============================================
// UI: SIDEBAR & TABS
// =============================================
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('mobile-open');
}

function switchTab(tabId, el) {
  if (tabId === 'database' && !promptDBPassword()) {
    return; // Block entry if password fails
  }

  document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));

  document.getElementById('tab-' + tabId).classList.add('active');
  el.classList.add('active');

  if (window.innerWidth <= 768) {
    document.getElementById('sidebar').classList.remove('mobile-open');
  }

  if (tabId === 'history') renderHistory();
  if (tabId === 'database') renderDBTable();
}

function toggleSummary() {
  const body = document.getElementById('summaryBody');
  const btn = document.getElementById('summaryCollapseBtn');
  if (body.style.display === 'none') {
    body.style.display = 'block';
    btn.innerText = '▼';
  } else {
    body.style.display = 'none';
    btn.innerText = '▲';
  }
}

// =============================================
// HELPERS
// =============================================
function formatRp(num) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
}
function parseRpInput(val) {
  return parseInt(val.replace(/[^0-9]/g, '')) || 0;
}
function getDBItem(id) {
  return database.find(d => d.id == id);
}
function generateId() {
  return Math.random().toString(36).substr(2, 9);
}

// =============================================
// FEATURES (VARIABLE COST)
// =============================================
function toggleFeature(feature) {
  const isChecked = document.getElementById(`toggle-${feature}`).checked;
  state.features[feature].active = isChecked;

  const card = document.getElementById(`fc-${feature}`);
  const body = document.getElementById(`body-${feature}`);

  if (isChecked) {
    card.classList.add('active');
    body.classList.remove('collapsed');
  } else {
    card.classList.remove('active');
    body.classList.add('collapsed');
  }
  calculate();
}

function renderFeatureItems(feature) {
  const container = document.getElementById(`items-${feature}`);
  if (!container) return;

  const options = database.filter(d => d.category === feature);
  if (options.length === 0) return;

  let html = `<table>
    <thead><tr><th>Item</th><th>Qty</th><th>Harga</th><th></th></tr></thead>
    <tbody>`;

  state.features[feature].items.forEach((item, index) => {
    const dbItem = getDBItem(item.dbId);
    let optionsHtml = options.map(opt => `<option value="${opt.id}" ${opt.id == item.dbId ? 'selected' : ''}>${opt.name}</option>`).join('');

    html += `<tr>
      <td>
        <select class="form-input" style="padding:4px 8px; font-size:0.8rem; width:100%" onchange="updateFeatureItem('${feature}', ${index}, this.value)">
          ${optionsHtml}
        </select>
      </td>
      <td style="width:70px"><input type="number" class="form-input" style="padding:4px; text-align:center;" min="1" value="${item.qty}" oninput="updateFeatureQty('${feature}', ${index}, this.value)"></td>
      <td style="width:100px">${dbItem ? formatRp(dbItem.price) : '-'}</td>
      <td style="width:40px"><button class="btn-delete" onclick="removeFeatureItem('${feature}', ${index})">✕</button></td>
    </tr>`;
  });
  html += `</tbody></table>
  <button class="btn-add-row" style="margin-top:8px" onclick="addFeatureItem('${feature}')">+ Tambah Item</button>`;
  container.innerHTML = html;
}

function updateFeatureItem(feature, index, dbId) {
  state.features[feature].items[index].dbId = parseInt(dbId);
  calculate();
  renderFeatureItems(feature);
}

function addFeatureItem(feature) {
  const options = database.filter(d => d.category === feature);
  if (options.length > 0) {
    state.features[feature].items.push({ dbId: options[0].id, qty: 1 });
    renderFeatureItems(feature);
    calculate();
  }
}

function removeFeatureItem(feature, index) {
  state.features[feature].items.splice(index, 1);
  renderFeatureItems(feature);
  calculate();
}

function updateFeatureQty(feature, index, val) {
  state.features[feature].items[index].qty = parseInt(val) || 0;
  calculate();
}

function changeLEDMeter(delta) {
  let meterInput = document.getElementById('led-meters');
  let current = parseInt(meterInput.value) || 0;
  let next = current + delta;
  if (next >= 1) {
    meterInput.value = next;
    state.features.led.meters = next;
    calculate();
  }
}

// =============================================
// DYNAMIC ROWS (FIXED, EXTRA, ARTIST, KAOS)
// =============================================
function renderFixedCosts() {
  const tbody = document.getElementById('fixedCostBody');
  tbody.innerHTML = state.fixedCosts.map((item, idx) => `
    <tr>
      <td>${item.name}</td>
      <td class="unit-cell">${item.unit}</td>
      <td style="width:90px"><input type="number" class="form-input" style="padding:4px 8px; text-align:center" value="${item.qty}" min="0" oninput="updateFixedCost(${idx}, 'qty', this.value)"></td>
    </tr>
  `).join('');
}
function updateFixedCost(idx, field, val) {
  state.fixedCosts[idx][field] = field === 'qty' ? (parseInt(val) || 0) : val;
  if (field === 'qty') {
    calculate();
  }
}


// EXTRA COSTS
function renderExtraCosts() {
  const tbody = document.getElementById('extraCostBody');
  tbody.innerHTML = state.extraCosts.map((item, idx) => `
    <tr>
      <td><input type="text" value="${item.name}" oninput="updateExtraCost(${idx}, 'name', this.value)"></td>
      <td><input type="text" value="${formatRp(item.price)}" oninput="updateExtraCostPrice(${idx}, this.value)" onblur="this.value=formatRp(parseRpInput(this.value))"></td>
      <td class="unit-cell"><input type="text" value="${item.unit}" oninput="updateExtraCost(${idx}, 'unit', this.value)"></td>
      <td style="width:70px"><input type="number" value="${item.qty}" min="1" oninput="updateExtraCost(${idx}, 'qty', this.value)"></td>
      <td class="subtotal-cell">${formatRp(item.price * item.qty)}</td>
      <td><button class="btn-delete" onclick="removeExtraCost(${idx})">🗑️</button></td>
    </tr>
  `).join('');
}
function updateExtraCost(idx, field, val) {
  state.extraCosts[idx][field] = field === 'qty' ? (parseInt(val) || 0) : val;
  if (field === 'qty') {
    calculate();
    renderExtraCosts();
  }
}
function updateExtraCostPrice(idx, val) {
  state.extraCosts[idx].price = parseRpInput(val);
  calculate();
}
function addExtraCostRow() {
  state.extraCosts.push({ id: generateId(), name: 'Item Tambahan', price: 0, unit: 'pax', qty: 1 });
  renderExtraCosts();
}
function removeExtraCost(idx) {
  state.extraCosts.splice(idx, 1);
  renderExtraCosts();
  calculate();
}

// ARTISTS
const ARTIST_OPTIONS = [
  { name: 'Pilih Artis / Talent', price: 0 },
  { name: 'Difarina Indra', price: 35000000 },
  { name: 'Rina Aditama', price: 20000000 },
  { name: 'Shinta Arshinta', price: 35000000 },
  { name: 'Ajeng Febria', price: 35000000 },
  { name: 'Sasya Arkisna', price: 35000000 },
  { name: 'Jihan Audy', price: 35000000 },
  { name: 'OM WAWES', price: 45000000 },
  { name: 'Aftershine', price: 80000000 },
  { name: 'Lavora', price: 15000000 },
  { name: 'OM PNS', price: 10000000 }
];

function renderArtists() {
  const container = document.getElementById('artist-list');
  container.innerHTML = state.artists.map((item, idx) => {
    const isCustom = item.isCustom;
    const optionsHtml = ARTIST_OPTIONS.map(opt => `<option value="${opt.name}" ${item.name === opt.name && !isCustom ? 'selected' : ''}>${opt.name}</option>`).join('');

    return `
    <div class="artist-row ${isCustom ? 'is-custom' : ''}">
      <span>👤</span>
      ${!isCustom ? `
      <select class="form-input" onchange="updateArtistSelection(${idx}, this.value)" style="flex:1;">
        ${optionsHtml}
        <option value="__custom__">Tulis Sendiri...</option>
      </select>
      ` : `
      <input type="text" class="form-input" placeholder="Nama Artis" value="${item.name}" oninput="updateArtist(${idx}, 'name', this.value)" style="flex:1;">
      `}
      <input type="text" class="form-input price-input" style="max-width:140px;" placeholder="Harga" value="${formatRp(item.price)}" oninput="updateArtistPrice(${idx}, this.value)" onblur="this.value=formatRp(parseRpInput(this.value))">
      ${isCustom ? `<button class="btn-outline" style="padding:4px; font-size:12px; margin-right:8px;" onclick="cancelCustomArtist(${idx})">Batal</button>` : ''}
      <button class="btn-delete" onclick="removeArtist(${idx})">✕</button>
    </div>
  `}).join('');
}

function updateArtistSelection(idx, selectedName) {
  if (selectedName === '__custom__') {
    state.artists[idx].isCustom = true;
    state.artists[idx].name = '';
    state.artists[idx].price = 0;
    renderArtists();
    return;
  }
  const artist = ARTIST_OPTIONS.find(a => a.name === selectedName);
  if (artist) {
    state.artists[idx].name = artist.name;
    state.artists[idx].price = artist.price;
    state.artists[idx].isCustom = false;
    calculate();
  }
}
function cancelCustomArtist(idx) {
  state.artists[idx].isCustom = false;
  state.artists[idx].name = ARTIST_OPTIONS[0].name;
  state.artists[idx].price = ARTIST_OPTIONS[0].price;
  renderArtists();
  calculate();
}
function updateArtist(idx, field, val) {
  state.artists[idx][field] = val;
  calculate();
}
function updateArtistPrice(idx, val) {
  state.artists[idx].price = parseRpInput(val);
  calculate();
}
function addArtist() {
  state.artists.push({ id: generateId(), name: ARTIST_OPTIONS[0].name, price: ARTIST_OPTIONS[0].price, isCustom: false });
  renderArtists();
}
function removeArtist(idx) {
  state.artists.splice(idx, 1);
  renderArtists();
  calculate();
}

// KAOS
function renderKaos() {
  const container = document.getElementById('kaos-items-container');
  container.innerHTML = `<div class="kaos-grid">` + state.kaos.map((item, idx) => {
    const isSiswa = item.id === 'ks-1';
    const isGuru = item.id === 'ks-2';

    // Qty Display
    const qtyHtml = isSiswa
      ? `<div style="font-weight:700; font-size:1.1rem; text-align:center; padding:4px 8px; min-width:60px;">${item.qty} <span style="font-size:0.7rem; font-weight:normal;">pax</span></div>`
      : `<input type="number" class="form-input kaos-qty" value="${item.qty}" min="0" oninput="updateKaos(${idx}, 'qty', this.value)">`;

    const deleteBtn = (isSiswa || isGuru) ? '' : `<button class="btn-delete" onclick="removeKaos(${idx})" style="padding:4px">✕</button>`;

    // Name / Dropdown
    let nameHtml = '';
    if (isSiswa || isGuru) {
      const prefix = isSiswa ? 'Kaos Siswa' : 'Kaos Guru';
      nameHtml = `
        <div style="font-weight:600; font-size:0.85rem; margin-bottom:6px;">${prefix}</div>
        <select class="form-input" style="padding:4px 8px; font-size:0.8rem; width:100%" onchange="updateKaosVariant(${idx}, '${prefix}', this.value)">
          <option value="Cotton Combed 24s" ${item.name.includes('24s') ? 'selected' : ''}>Cotton Combed 24s</option>
          <option value="Cotton Combed 30s" ${item.name.includes('30s') ? 'selected' : ''}>Cotton Combed 30s</option>
        </select>
      `;
    } else {
      nameHtml = `<input type="text" class="form-input" style="padding:4px 8px; font-weight:600; font-size:0.85rem" value="${item.name}" oninput="updateKaos(${idx}, 'name', this.value)">`;
    }

    return `
    <div class="kaos-card">
      <div class="kaos-icon">👕</div>
      <div class="kaos-info">
        ${nameHtml}
        <div class="kaos-price-wrapper" style="margin-top:6px; display:flex; gap:6px;">
          <input type="text" class="form-input" style="padding:4px 8px; font-size:0.75rem" value="${formatRp(item.price)}" oninput="updateKaosPrice(${idx}, this.value)" onblur="this.value=formatRp(parseRpInput(this.value))">
        </div>
        <div class="kaos-subtotal">${formatRp(item.price * item.qty)}</div>
      </div>
      <div class="kaos-qty-wrap" style="align-items:center;">
        ${qtyHtml}
        ${deleteBtn}
      </div>
    </div>
  `}).join('') + `</div>`;
}
function updateKaos(idx, field, val) {
  state.kaos[idx][field] = field === 'qty' ? (parseInt(val) || 0) : val;
  if (field === 'qty') {
    calculate();
    renderKaos();
  }
}
function updateKaosVariant(idx, prefix, val) {
  state.kaos[idx].name = `${prefix} (${val})`;
  if (val.includes('30s')) state.kaos[idx].price = 53000;
  else if (val.includes('24s')) state.kaos[idx].price = 55000;
  calculate();
  renderKaos();
}
function updateKaosPrice(idx, val) {
  state.kaos[idx].price = parseRpInput(val);
  calculate();
}
function addKaosRow() {
  state.kaos.push({ id: generateId(), name: 'Kategori Kaos', price: 50000, qty: 0 });
  renderKaos();
}
function removeKaos(idx) {
  state.kaos.splice(idx, 1);
  renderKaos();
  calculate();
}

// =============================================
// MAIN CALCULATE LOGIC
// =============================================
function calculate() {
  // Sync Kaos Siswa with Total Pax
  const paxCount = parseInt(document.getElementById('totalPax').value) || 1;
  const kaosSiswa = state.kaos.find(k => k.id === 'ks-1');
  if (kaosSiswa && kaosSiswa.qty !== paxCount) {
    kaosSiswa.qty = paxCount;
    renderKaos(); // re-render to update the input field visually
  }

  let totalFixed = 0;
  let totalVariable = 0;
  let totalKaos = 0;
  let totalExtra = 0;

  // 1. Fixed
  state.fixedCosts.forEach(item => { totalFixed += item.price * item.qty; });

  // 2. Extra
  state.extraCosts.forEach(item => { totalExtra += item.price * item.qty; });

  // 3. Kaos
  state.kaos.forEach(item => { totalKaos += item.price * item.qty; });

  // 4. Features (Variable)
  // Panggung, Sound, Katering, Dokumentasi
  ['panggung', 'sound', 'katering', 'dokumentasi'].forEach(feat => {
    let sum = 0;
    if (state.features[feat].active) {
      state.features[feat].items.forEach(it => {
        const dbItem = getDBItem(it.dbId);
        if (dbItem) sum += dbItem.price * it.qty;
      });
    }
    totalVariable += sum;
    document.getElementById(`price-${feat}`).innerText = state.features[feat].active ? formatRp(sum) : '–';
  });

  // Artis
  let sumArtis = 0;
  if (state.features.artis.active) {
    state.artists.forEach(a => sumArtis += a.price);
  }
  totalVariable += sumArtis;
  document.getElementById(`price-artis`).innerText = state.features.artis.active ? formatRp(sumArtis) : '–';

  // LED (Special Logic: Meter * Harga + Genset + VJ)
  let sumLed = 0;
  state.features.led.meters = parseInt(document.getElementById('led-meters').value) || 0;

  if (state.features.led.active) {
    const ledItem = database.find(d => d.id == 6); // Hardcoded id for logic demonstration based on DB
    const gensetItem = database.find(d => d.id == 7);
    const vjItem = database.find(d => d.id == 8);

    let itemsHtml = `<table><thead><tr><th>Auto Items</th><th>Qty</th><th>Harga</th></tr></thead><tbody>`;

    if (ledItem) {
      const sub = ledItem.price * state.features.led.meters;
      sumLed += sub;
      itemsHtml += `<tr><td>${ledItem.name}</td><td>${state.features.led.meters} m</td><td>${formatRp(sub)}</td></tr>`;
    }
    if (gensetItem) {
      sumLed += gensetItem.price;
      itemsHtml += `<tr><td>${gensetItem.name} <span style="color:var(--orange);font-size:10px">Auto</span></td><td>1</td><td>${formatRp(gensetItem.price)}</td></tr>`;
    }
    if (vjItem) {
      sumLed += vjItem.price;
      itemsHtml += `<tr><td>${vjItem.name} <span style="color:var(--orange);font-size:10px">Auto</span></td><td>1</td><td>${formatRp(vjItem.price)}</td></tr>`;
    }
    itemsHtml += `</tbody></table>`;
    document.getElementById('items-led').innerHTML = itemsHtml;
  }
  totalVariable += sumLed;
  document.getElementById(`price-led`).innerText = state.features.led.active ? formatRp(sumLed) : '–';

  // Calculate Totals
  const hpp = totalFixed + totalVariable + totalKaos + totalExtra;

  const profitMarginPercent = 6; // Fixed hidden margin 6%
  const ppnPercent = parseFloat(document.getElementById('ppn').value) || 0;

  const marginAmt = hpp * (profitMarginPercent / 100);
  const totalBeforeTax = hpp + marginAmt;
  const ppnAmt = totalBeforeTax * (ppnPercent / 100);

  const grandTotal = totalBeforeTax + ppnAmt;

  const perPax = grandTotal / paxCount;

  // Update UI Panels
  const fixedCostTotalDisplay = document.getElementById('fixedCostTotalDisplay');
  if (fixedCostTotalDisplay) fixedCostTotalDisplay.innerText = formatRp(totalFixed);

  document.getElementById('sum-fixed').innerText = formatRp(totalFixed);
  document.getElementById('sum-variable').innerText = formatRp(totalVariable);
  document.getElementById('sum-kaos').innerText = formatRp(totalKaos);
  document.getElementById('sum-extra').innerText = formatRp(totalExtra);

  document.getElementById('ppn-label').innerText = `PPN (${ppnPercent}%)`;
  document.getElementById('sum-ppn').innerText = formatRp(ppnAmt);

  document.getElementById('sum-total').innerText = formatRp(grandTotal);
  document.getElementById('sum-pax-count').innerText = paxCount;
  document.getElementById('sum-perpax').innerText = formatRp(perPax);
}

// =============================================
// DATABASE MANAGEMENT
// =============================================
function renderDBTable() {
  const search = (document.getElementById('dbSearch').value || '').toLowerCase();
  const cat = document.getElementById('dbCatFilter').value;

  const tbody = document.getElementById('dbTableBody');

  const filtered = database.filter(item => {
    const matchSearch = item.name.toLowerCase().includes(search);
    const matchCat = cat ? item.category === cat : true;
    return matchSearch && matchCat;
  });

  tbody.innerHTML = filtered.map((item, idx) => `
    <tr>
      <td>${idx + 1}</td>
      <td><span style="background:var(--bg2);padding:2px 8px;border-radius:10px;font-size:0.75rem;border:1px solid var(--border)">${item.category}</span></td>
      <td style="font-weight:600">${item.name}</td>
      <td>${item.unit}</td>
      <td style="color:var(--green)">${formatRp(item.price)}</td>
      <td>
        <button class="btn-outline" style="padding:4px 8px; font-size:0.75rem" onclick="editDBItem(${item.id})">✏️ Edit</button>
        <button class="btn-delete" onclick="deleteDBItem(${item.id})">🗑️</button>
      </td>
    </tr>
  `).join('');
}

function filterDB() {
  renderDBTable();
}

function populateCatFilter() {
  const cats = [...new Set(database.map(d => d.category))];
  const select = document.getElementById('dbCatFilter');
  select.innerHTML = `<option value="">Semua Kategori</option>` +
    cats.map(c => `<option value="${c}">${c.toUpperCase()}</option>`).join('');
}

function saveDB() {
  localStorage.setItem('eventRAB_database', JSON.stringify(database));
  populateCatFilter();
  renderDBTable();
  // Refresh calc UI
  renderFeatureItems('panggung');
  renderFeatureItems('sound');
  renderFeatureItems('katering');
  renderFeatureItems('dokumentasi');
  calculate();
}

// MODAL & PASSWORD FOR DB
let dbUnlocked = false;
function promptDBPassword() {
  if (dbUnlocked) return true;
  const pass = prompt("Database terkunci. Masukkan password untuk mengubah database:");
  if (pass === "Wonogiri_321") {
    dbUnlocked = true;
    return true;
  } else {
    alert("Password salah atau dibatalkan!");
    return false;
  }
}

let modalMode = 'add';
let editingId = null;

function showModal(html, title, onConfirm, isDetail = false) {
  document.getElementById('modal-title').innerText = title;
  document.getElementById('modal-body').innerHTML = html;
  document.getElementById('modalOverlay').classList.add('active');
  document.getElementById('modal').classList.add('active');

  const confirmBtn = document.getElementById('modal-confirm');
  if (isDetail) {
    confirmBtn.style.display = 'none';
  } else {
    confirmBtn.style.display = 'inline-block';
    confirmBtn.onclick = onConfirm;
  }
}

function closeModal() {
  document.getElementById('modalOverlay').classList.remove('active');
  document.getElementById('modal').classList.remove('active');
}

function addDBItem() {
  modalMode = 'add';
  const html = `
    <div class="form-group">
      <label class="form-label">Kategori (panggung, sound, led, katering, dll)</label>
      <input type="text" id="m-cat" class="form-input" placeholder="contoh: dokumentasi">
    </div>
    <div class="form-group">
      <label class="form-label">Nama Item</label>
      <input type="text" id="m-name" class="form-input" placeholder="Nama Barang / Jasa">
    </div>
    <div class="form-group">
      <label class="form-label">Satuan</label>
      <input type="text" id="m-unit" class="form-input" placeholder="pax / set / meter">
    </div>
    <div class="form-group">
      <label class="form-label">Harga Satuan</label>
      <input type="number" id="m-price" class="form-input" placeholder="0">
    </div>
  `;
  showModal(html, 'Tambah Item Database', saveDBModal);
}

function editDBItem(id) {
  modalMode = 'edit';
  editingId = id;
  const item = getDBItem(id);
  const html = `
    <div class="form-group">
      <label class="form-label">Kategori</label>
      <input type="text" id="m-cat" class="form-input" value="${item.category}">
    </div>
    <div class="form-group">
      <label class="form-label">Nama Item</label>
      <input type="text" id="m-name" class="form-input" value="${item.name}">
    </div>
    <div class="form-group">
      <label class="form-label">Satuan</label>
      <input type="text" id="m-unit" class="form-input" value="${item.unit}">
    </div>
    <div class="form-group">
      <label class="form-label">Harga Satuan</label>
      <input type="number" id="m-price" class="form-input" value="${item.price}">
    </div>
  `;
  showModal(html, 'Edit Item Database', saveDBModal);
}

function saveDBModal() {
  const cat = document.getElementById('m-cat').value;
  const name = document.getElementById('m-name').value;
  const unit = document.getElementById('m-unit').value;
  const price = parseInt(document.getElementById('m-price').value) || 0;

  if (!cat || !name) return alert('Kategori dan Nama wajib diisi');

  if (modalMode === 'add') {
    database.push({ id: nextDbId++, category: cat.toLowerCase(), name, unit, price });
  } else {
    const idx = database.findIndex(d => d.id === editingId);
    if (idx > -1) {
      database[idx] = { ...database[idx], category: cat.toLowerCase(), name, unit, price };
    }
  }

  saveDB();
  closeModal();
}

function deleteDBItem(id) {
  if (confirm('Yakin ingin menghapus item ini dari database?')) {
    database = database.filter(d => d.id !== id);
    saveDB();
  }
}

function exportDB() {
  const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(database, null, 2));
  const el = document.createElement('a');
  el.setAttribute("href", dataStr);
  el.setAttribute("download", "eventRAB_database.json");
  document.body.appendChild(el);
  el.click();
  el.remove();
}

function importDB(event) {
  const file = event.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (e) => {
    try {
      const imported = JSON.parse(e.target.result);
      if (Array.isArray(imported)) {
        database = imported;
        nextDbId = Math.max(...database.map(d => d.id)) + 1;
        saveDB();
        alert('Database berhasil diimpor!');
      }
    } catch (err) {
      alert('File JSON tidak valid!');
    }
  };
  reader.readAsText(file);
}

// =============================================
// HISTORY MANAGEMENT
// =============================================
function saveCurrentProposal() {
  const school = document.getElementById('schoolName').value || 'Tanpa Nama Sekolah';
  const eventName = document.getElementById('eventName').value || 'Event Baru';
  const date = document.getElementById('eventDate').value;
  const total = document.getElementById('sum-total').innerText;
  const perpax = document.getElementById('sum-perpax').innerText;

  const proposal = {
    id: Date.now(),
    school, eventName, date, total, perpax,
    savedAt: new Date().toLocaleString('id-ID'),
    stateDump: JSON.stringify(state) // deep copy of state for loading later
  };

  history.unshift(proposal);
  localStorage.setItem('eventRAB_history', JSON.stringify(history));
  alert('Proposal berhasil disimpan!');
  switchTab('history', document.querySelector('[data-tab="history"]'));
}

function renderHistory() {
  const container = document.getElementById('historyList');
  if (history.length === 0) {
    container.innerHTML = `<div class="empty-state"><div style="font-size:3rem">📭</div><p>Belum ada proposal tersimpan.</p></div>`;
    return;
  }

  container.innerHTML = history.map((item, idx) => `
    <div class="history-card">
      <div style="font-size:2rem">📄</div>
      <div class="history-info">
        <div class="history-name">${item.school} - ${item.eventName}</div>
        <div class="history-meta">📅 Event: ${item.date} • 💾 Disimpan: ${item.savedAt}</div>
      </div>
      <div class="history-amount">
        <div class="history-total">${item.total}</div>
        <div class="history-perpax">${item.perpax} / pax</div>
      </div>
      <div class="history-actions">
        <button class="btn-outline" onclick="viewHistoryDetail(${idx})" style="padding:6px 10px; margin-right:4px;">🔍 Selengkapnya</button>
        <button class="btn-delete" onclick="deleteHistory(${idx})">🗑️</button>
      </div>
    </div>
  `).join('');
}

function deleteHistory(idx) {
  if (confirm('Hapus proposal ini?')) {
    history.splice(idx, 1);
    localStorage.setItem('eventRAB_history', JSON.stringify(history));
    renderHistory();
  }
}

function viewHistoryDetail(idx) {
  const proposal = history[idx];
  const s = JSON.parse(proposal.stateDump);

  let html = `<div style="font-size:0.9rem; line-height:1.5;">
    <div style="margin-bottom:12px; padding:10px; background:var(--bg2); border-radius:8px;">
      <strong>${proposal.school} - ${proposal.eventName}</strong><br/>
      ${proposal.date} | Total: <span style="color:var(--primary); font-weight:700;">${proposal.total}</span> (${proposal.perpax}/pax)
    </div>
  `;

  const addSection = (title, content) => {
    html += `<div style="margin-bottom:12px;">
      <div style="font-weight:700; color:var(--primary); margin-bottom:4px; border-bottom:1px solid var(--border); padding-bottom:4px;">${title}</div>
      ${content}
    </div>`;
  };

  // 1. Biaya Tetap
  let fixedSum = 0;
  let fixedContent = `<table style="width:100%; border-collapse:collapse; margin-top:4px;">`;
  s.fixedCosts.forEach(it => {
    const sub = it.price * it.qty;
    fixedSum += sub;
    fixedContent += `<tr><td style="padding:4px 0;">${it.name} (${it.qty} ${it.unit})</td><td style="text-align:right;">${formatRp(sub)}</td></tr>`;
  });
  fixedContent += `</table>`;
  addSection(`📌 Biaya Tetap (Fixed Cost) <span style="float:right;">Subtotal: ${formatRp(fixedSum)}</span>`, fixedContent);

  // 2. Fitur
  let varSum = 0;
  let varContent = `<table style="width:100%; border-collapse:collapse; margin-top:4px;">`;
  ['panggung', 'sound', 'katering', 'dokumentasi'].forEach(key => {
    if (s.features[key] && s.features[key].active) {
      s.features[key].items.forEach(it => {
        const db = database.find(d => d.id == it.dbId);
        if (db) {
          const sub = db.price * it.qty;
          varSum += sub;
          varContent += `<tr><td style="padding:4px 0;">[${key.toUpperCase()}] ${db.name} x${it.qty}</td><td style="text-align:right;">${formatRp(sub)}</td></tr>`;
        }
      });
    }
  });
  if (s.features.artis && s.features.artis.active) {
    s.artists.forEach(a => {
      varSum += a.price;
      varContent += `<tr><td style="padding:4px 0;">[ARTIS] ${a.name}</td><td style="text-align:right;">${formatRp(a.price)}</td></tr>`;
    });
  }
  if (s.features.led && s.features.led.active) {
    const l1 = database.find(d => d.id == 6), l2 = database.find(d => d.id == 7), l3 = database.find(d => d.id == 8);
    if (l1) {
      const sub = l1.price * s.features.led.meters;
      varSum += sub;
      varContent += `<tr><td style="padding:4px 0;">[LED] ${l1.name} x${s.features.led.meters}m</td><td style="text-align:right;">${formatRp(sub)}</td></tr>`;
    }
    if (l2) { varSum += l2.price; varContent += `<tr><td style="padding:4px 0;">[LED] ${l2.name}</td><td style="text-align:right;">${formatRp(l2.price)}</td></tr>`; }
    if (l3) { varSum += l3.price; varContent += `<tr><td style="padding:4px 0;">[LED] ${l3.name}</td><td style="text-align:right;">${formatRp(l3.price)}</td></tr>`; }
  }
  varContent += `</table>`;
  if (varContent.includes('<tr')) addSection(`🎛️ Fitur Aktif <span style="float:right;">Subtotal: ${formatRp(varSum)}</span>`, varContent);

  // 3. Kaos
  let kaosSum = 0;
  let kaosContent = `<table style="width:100%; border-collapse:collapse; margin-top:4px;">`;
  s.kaos.forEach(it => {
    if (it.qty > 0) {
      const sub = it.price * it.qty;
      kaosSum += sub;
      kaosContent += `<tr><td style="padding:4px 0;">${it.name} x${it.qty}</td><td style="text-align:right;">${formatRp(sub)}</td></tr>`;
    }
  });
  kaosContent += `</table>`;
  if (kaosContent.includes('<tr')) addSection(`👕 Kaos & Merchandise <span style="float:right;">Subtotal: ${formatRp(kaosSum)}</span>`, kaosContent);

  // 4. Biaya Tambahan
  if (s.extraCosts && s.extraCosts.length > 0) {
    let extraSum = 0;
    let extraContent = `<table style="width:100%; border-collapse:collapse; margin-top:4px;">`;
    s.extraCosts.forEach(it => {
      const sub = it.price * it.qty;
      extraSum += sub;
      extraContent += `<tr><td style="padding:4px 0;">${it.name} (${it.qty} ${it.unit})</td><td style="text-align:right;">${formatRp(sub)}</td></tr>`;
    });
    extraContent += `</table>`;
    addSection(`➕ Biaya Tambahan <span style="float:right;">Subtotal: ${formatRp(extraSum)}</span>`, extraContent);
  }

  const hpp = fixedSum + varSum + kaosSum + (typeof extraSum !== 'undefined' ? extraSum : 0);
  const marginAmt = hpp * 0.06;
  const totalBeforeTax = hpp + marginAmt;

  const grandTotalParsed = parseRpInput(proposal.total);
  const ppnAmt = grandTotalParsed - totalBeforeTax;

  let summaryContent = `<table style="width:100%; border-collapse:collapse; margin-top:4px;">
    <tr><td style="padding:4px 0;">Total HPP (Harga Pokok)</td><td style="text-align:right;">${formatRp(hpp)}</td></tr>
    <tr><td style="padding:4px 0;">Margin (6%)</td><td style="text-align:right; color:var(--primary); font-weight:600;">${formatRp(marginAmt)}</td></tr>
  `;
  if (ppnAmt > 10) {
    summaryContent += `<tr><td style="padding:4px 0;">PPN</td><td style="text-align:right;">${formatRp(ppnAmt)}</td></tr>`;
  }
  summaryContent += `<tr style="font-weight:700; border-top:1px dashed var(--border);"><td style="padding:8px 0 4px 0;">Grand Total</td><td style="text-align:right; padding:8px 0 4px 0;">${proposal.total}</td></tr>`;
  summaryContent += `</table>`;

  addSection(`📊 Rekapitulasi Margin & Total`, summaryContent);

  html += `</div>`;

  showModal(html, 'Detail Proposal', null, true);
}

function resetForm() {
  if (!confirm('Reset semua kalkulator?')) return;
  location.reload();
}

function printInvoice() {
  const school = document.getElementById('schoolName').value || 'Tanpa Nama Sekolah';
  const eventName = document.getElementById('eventName').value || 'Event Baru';
  const date = document.getElementById('eventDate').value;
  const paxCount = parseInt(document.getElementById('totalPax').value) || 1;
  const total = document.getElementById('sum-total').innerText;
  const perpax = document.getElementById('sum-perpax').innerText;
  const ppnPercent = parseFloat(document.getElementById('ppn').value) || 0;
  const ppnAmt = document.getElementById('sum-ppn').innerText;

  const now = new Date();
  const dateStr = date ? ` — ${date}` : '';
  document.getElementById('pt-school').innerText = school;
  document.getElementById('pt-event').innerText = 'Event: ' + eventName + dateStr;
  document.getElementById('pt-date-print').innerText = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  document.getElementById('pt-pax').innerText = paxCount + ' pax';

  document.getElementById('pt-school-text').innerText = school;
  document.getElementById('pt-ref').innerText = `INV/SAS/${now.getFullYear()}/${Date.now().toString().slice(-4)}`;

  const dueDate = new Date();
  dueDate.setDate(dueDate.getDate() + 7);
  document.getElementById('pt-due-date').innerText = dueDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

  // Sign date
  const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  document.getElementById('pt-sign-date').innerText = `Wonogiri, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

  // Gather all items
  let itemsList = [];

  // Fixed costs
  state.fixedCosts.filter(it => it.qty > 0).forEach(it => {
    itemsList.push({ desc: it.name, qty: it.qty + ' ' + it.unit });
  });

  // Features
  ['panggung', 'sound', 'katering', 'dokumentasi'].forEach(key => {
    if (state.features[key] && state.features[key].active) {
      state.features[key].items.forEach(it => {
        const db = database.find(d => d.id == it.dbId);
        if (db) itemsList.push({ desc: db.name, qty: it.qty + ' ' + db.unit });
      });
    }
  });

  // Artis
  if (state.features.artis && state.features.artis.active) {
    state.artists.forEach(a => itemsList.push({ desc: a.name, qty: '1 talent' }));
  }

  // LED
  if (state.features.led && state.features.led.active) {
    const l1 = database.find(d => d.id == 6), l2 = database.find(d => d.id == 7), l3 = database.find(d => d.id == 8);
    if (l1) itemsList.push({ desc: l1.name, qty: state.features.led.meters + ' meter' });
    if (l2) itemsList.push({ desc: l2.name, qty: '1 unit' });
    if (l3) itemsList.push({ desc: l3.name, qty: '1 orang' });
  }

  // Kaos
  state.kaos.filter(it => it.qty > 0).forEach(it => {
    itemsList.push({ desc: it.name, qty: it.qty + ' pcs' });
  });

  // Extra costs
  if (state.extraCosts && state.extraCosts.length > 0) {
    state.extraCosts.filter(it => it.qty > 0).forEach(it => {
      itemsList.push({ desc: it.name, qty: it.qty + ' ' + it.unit });
    });
  }

  // Render table rows
  document.getElementById('pt-sections').innerHTML = itemsList.map((item, i) => `
    <tr>
      <td style="text-align:center;">${i + 1}</td>
      <td>${item.desc}</td>
      <td style="text-align:center;">${item.qty}</td>
    </tr>
  `).join('');

  // Totals
  const totalParsed = parseRpInput(total);
  const ppnParsed = parseRpInput(ppnAmt);
  const subtotal = totalParsed - ppnParsed;

  document.getElementById('pt-subtotal').innerText = formatRp(subtotal);
  document.getElementById('pt-ppn-label').innerText = `PPN (${ppnPercent}%)`;
  document.getElementById('pt-ppn').innerText = ppnAmt;
  document.getElementById('pt-total').innerText = total;
  document.getElementById('pt-perpax').innerText = perpax;

  window.print();
}

// end of file
