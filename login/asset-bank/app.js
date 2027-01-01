// =============================================
// STATE & INITIALIZATION
// =============================================
const DEFAULT_ASSETS = [
  { id: '1', name: 'Logo Seven&Co Resmi (PNG/SVG)', category: 'Brand Identity', link: 'https://drive.google.com/drive/folders/1XUdUrE_DFmzcgWK1R8KV9nLU4TEukL7v?usp=sharing' },
  { id: '2', name: 'Brand Guideline 2026', category: 'Brand Identity', link: 'https://drive.google.com/' },
  { id: '3', name: 'Template Proposal Acara Sekolah', category: 'Dokumen Bisnis', link: 'https://canva.link/y911xgx15pqym85' },
  { id: '4', name: 'Template RAB Master', category: 'Dokumen Bisnis', link: 'https://drive.google.com/' },
  { id: '5', name: 'Video Aftermovie Pensi SMAN 1', category: 'Portfolio & Dokumentasi', link: 'https://drive.google.com/' },
  { id: '6', name: 'Kumpulan Dokumentasi', category: 'Portfolio & Dokumentasi', link: 'https://drive.google.com/drive/folders/11shT0Hf5jnqzEP3RJ1kdMYS0yjVd20i6?usp=sharing' }
];

let assets = JSON.parse(localStorage.getItem('sevenco_assets')) || DEFAULT_ASSETS;
let currentFilter = 'All';

document.addEventListener('DOMContentLoaded', () => {
  if (!localStorage.getItem('sevenco_assets_v2')) {
    localStorage.setItem('sevenco_assets', JSON.stringify(DEFAULT_ASSETS));
    localStorage.setItem('sevenco_assets_v2', 'true');
    assets = DEFAULT_ASSETS;
  }
  
  renderNav();
  renderAssets();
});

function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('mobile-open');
}

// =============================================
// RENDER UI
// =============================================
function renderNav() {
  const nav = document.getElementById('categoryNav');
  const categories = ['All', ...new Set(assets.map(a => a.category))];
  
  nav.innerHTML = categories.map(cat => `
    <a class="nav-item ${currentFilter === cat ? 'active' : ''}" onclick="filterCategory('${cat}')">
      <span class="nav-icon">📁</span> ${cat === 'All' ? 'Semua Kategori' : cat}
    </a>
  `).join('');
}

function filterCategory(cat) {
  currentFilter = cat;
  renderNav();
  renderAssets();
  
  if (window.innerWidth <= 768) toggleSidebar();
}

function getIconForCategory(cat) {
  if (cat === 'Brand Identity') return '🎨';
  if (cat === 'Dokumen Bisnis') return '📄';
  if (cat === 'Portfolio & Dokumentasi') return '📸';
  return '🔗';
}

function renderAssets() {
  const grid = document.getElementById('assetsGrid');
  const title = document.getElementById('pageTitle');
  
  title.innerText = currentFilter === 'All' ? 'Semua Aset' : currentFilter;
  
  const filtered = currentFilter === 'All' ? assets : assets.filter(a => a.category === currentFilter);
  
  if (filtered.length === 0) {
    grid.innerHTML = `<div style="grid-column: 1/-1; padding: 40px; text-align: center; color: var(--text-muted);">Belum ada link di kategori ini.</div>`;
    return;
  }
  
  grid.innerHTML = filtered.map(asset => `
    <div class="asset-card">
      <div class="asset-header">
        <div class="asset-icon">${getIconForCategory(asset.category)}</div>
        <div class="asset-actions">
          <button onclick="editAsset('${asset.id}')" title="Edit">✏️</button>
        </div>
      </div>
      <div class="asset-title">${asset.name}</div>
      <div class="asset-cat">${asset.category}</div>
      <a href="${asset.link.startsWith('http') ? asset.link : 'https://' + asset.link}" target="_blank" class="asset-link-btn">
        Buka Tautan ↗
      </a>
    </div>
  `).join('');
}

// =============================================
// MODAL & FORM LOGIC
// =============================================
function showAssetModal(id = null) {
  const form = document.getElementById('assetForm');
  form.reset();
  
  if (id) {
    const asset = assets.find(a => a.id === id);
    if (!asset) return;
    
    document.getElementById('assetModalTitle').innerText = 'Edit Link Asset';
    document.getElementById('assetId').value = asset.id;
    document.getElementById('assetName').value = asset.name;
    document.getElementById('assetCategory').value = asset.category;
    document.getElementById('assetLink').value = asset.link;
    document.getElementById('btnDeleteAsset').style.display = 'block';
  } else {
    document.getElementById('assetModalTitle').innerText = 'Tambah Link Asset';
    document.getElementById('assetId').value = '';
    document.getElementById('btnDeleteAsset').style.display = 'none';
  }
  
  document.getElementById('assetModalOverlay').classList.add('active');
  document.getElementById('assetModal').classList.add('active');
}

function closeAssetModal() {
  document.getElementById('assetModalOverlay').classList.remove('active');
  document.getElementById('assetModal').classList.remove('active');
}

function saveAsset() {
  const form = document.getElementById('assetForm');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }
  
  const idStr = document.getElementById('assetId').value;
  const assetData = {
    name: document.getElementById('assetName').value,
    category: document.getElementById('assetCategory').value,
    link: document.getElementById('assetLink').value
  };
  
  if (idStr) {
    const idx = assets.findIndex(a => a.id === idStr);
    if (idx > -1) assets[idx] = { ...assets[idx], ...assetData };
  } else {
    assets.push({ id: Date.now().toString(), ...assetData });
  }
  
  saveData();
  closeAssetModal();
}

function editAsset(id) {
  showAssetModal(id);
}

function deleteAsset() {
  const id = document.getElementById('assetId').value;
  if (confirm('Yakin ingin menghapus link ini?')) {
    assets = assets.filter(a => a.id !== id);
    saveData();
    closeAssetModal();
  }
}

function saveData() {
  localStorage.setItem('sevenco_assets', JSON.stringify(assets));
  renderNav();
  renderAssets();
}
