/* ==========================================================================
   Evoline Event Supplies — Master Pricelist & Seeded Operational Data
   Sumber: Brosur Resmi Evoline Event Supplies Rental (Wonogiri)
   ========================================================================== */

window.EVOLINE_CAPEX_TOTAL = 34000000; // Rp 34.000.000 (SFX Core)
window.EVOLINE_RESERVE_RATE = 0.15;    // 15% Cash Reserve
window.EVOLINE_OPS_RATE_DEFAULT = 0.25; // 25-30% Operasional (Fee Crew, Makan, Transport)

// Modal CapEx per Kategori/Barang untuk perhitungan BEP per barang
window.EVOLINE_ITEM_CAPEX = {
  sfx_confetti: { name: 'Giant Confetti (2 Unit)', capex: 9000000 },
  sfx_sparkular: { name: 'Cold Sparkular (2 Unit)', capex: 10000000 },
  sfx_co2: { name: 'CO2 Jet + Tabung (1 Set)', capex: 15000000 },
  sfx_hazer: { name: 'Vertical Hazer', capex: 3600000 },
  snd_full: { name: 'Sound System Set', capex: 24000000 },
  snd_simple: { name: 'Simple Sound System', capex: 12000000 },
  lgt_paket_a: { name: 'Lighting Paket A', capex: 30000000 },
  lgt_paket_b: { name: 'Lighting Paket B (+ Genset)', capex: 65000000 },
  gen_7kva: { name: 'Genset Silent 7 KVA', capex: 18000000 },
  gen_30kva: { name: 'Genset Silent 20-30 KVA', capex: 35000000 },
  tnd_sarnavil_3: { name: 'Tenda Sarnavil 3x3 m', capex: 21000000 },
  tnd_sarnavil_5: { name: 'Tenda Sarnavil 5x5 m', capex: 26000000 },
  dec_balon_gate: { name: 'Balon Gate 4x6 m', capex: 6000000 },
  dec_pb: { name: 'Photobooth (12 Modul)', capex: 10200000 },
  utl_misty_fan: { name: 'Misty Fan', capex: 13200000 },
  utl_toilet_vip: { name: 'Toilet Portable VIP', capex: 28000000 },
};

window.EVOLINE_CATEGORIES = [
  { id: 'all', label: 'Semua' },
  { id: 'sfx', label: 'Special Effect' },
  { id: 'sound', label: 'Sound System' },
  { id: 'lighting', label: 'Lighting & Genset' },
  { id: 'rigging', label: 'Rigging & Barricade' },
  { id: 'tenda', label: 'Tenda & Utility' },
  { id: 'multimedia', label: 'LED & Multimedia' },
  { id: 'decor', label: 'Decoration & Support' },
];

window.EVOLINE_DEFAULT_PRICELIST = [
  // SPECIAL EFFECT (SFX)
  { id: 'sfx_bundle', category: 'sfx', name: 'Bundling Package Full SFX', unit: 'paket', desc: '2x Giant Confetti + 2x Cold Sparkular + 1x CO2 Jet Setup', price: 4000000, hpp: 1050000, stock: 1 },
  { id: 'sfx_confetti', category: 'sfx', name: 'Giant Confetti', unit: 'pcs', desc: '2 units launcher • Incl. 2 kg kertas confetti (@ Rp 200rb)', price: 2000000, hpp: 400000, stock: 2 },
  { id: 'sfx_sparkular', category: 'sfx', name: 'Cold Sparkular', unit: 'pcs', desc: '2 units DMX • Incl. 200 gr titanium powder (@ Rp 200rb)', price: 1750000, hpp: 250000, stock: 2 },
  { id: 'sfx_co2', category: 'sfx', name: 'CO2 Jet Cryo Cannon', unit: 'set', desc: '1 unit + 2x 20kg tanks + 1x 8kg tank', price: 1650000, hpp: 450000, stock: 1 },
  { id: 'sfx_hazer', category: 'sfx', name: 'Vertical Hazer', unit: 'pcs', desc: 'Mesin kabut panggung DMX vertical output', price: 750000, hpp: 120000, stock: 2 },
  { id: 'addon_confetti', category: 'sfx', name: 'Extra Confetti Paper (1 kg)', unit: 'kg', desc: 'Add-on consumable kertas confetti', price: 200000, hpp: 120000, stock: 20 },
  { id: 'addon_sparkular', category: 'sfx', name: 'Extra Sparkular Powder (200 gr)', unit: 'pack', desc: 'Add-on bubuk titanium cold spark', price: 200000, hpp: 110000, stock: 15 },
  { id: 'addon_co2_20', category: 'sfx', name: 'Refill Tabung CO2 (20 kg)', unit: 'tabung', desc: 'Refill gas CO2 Siphon 20 kg', price: 300000, hpp: 180000, stock: 4 },
  { id: 'addon_co2_8', category: 'sfx', name: 'Refill Tabung CO2 (8 kg)', unit: 'tabung', desc: 'Refill gas CO2 backup 8 kg', price: 150000, hpp: 90000, stock: 4 },

  // SOUND SYSTEM & KOMUNIKASI
  { id: 'snd_full', category: 'sound', name: 'Sound System Set', unit: 'shift', desc: '2 Speaker 15" + 2 Sub 18" + 2 Monitor + Mixer 12ch + 2 Mic Wireless', price: 1700000, hpp: 400000, stock: 2 },
  { id: 'snd_simple', category: 'sound', name: 'Simple Sound System Set', unit: 'shift', desc: '2 Speaker Aktif 15" + 1 Monitor + 2 Mic Wireless + Stand', price: 1200000, hpp: 250000, stock: 2 },
  { id: 'snd_ht', category: 'sound', name: 'HT (Handy Talky)', unit: 'hari', desc: 'Komunikasi crew lapangan + earpiece', price: 35000, hpp: 5000, stock: 20 },
  { id: 'snd_intercom', category: 'sound', name: 'Intercom Hollyland Solidcom C1 Pro', unit: 'unit', desc: 'Full-duplex wireless intercom crew produksi', price: 150000, hpp: 25000, stock: 8 },

  // LIGHTING & GENSET
  { id: 'lgt_paket_a', category: 'lighting', name: 'Lighting Paket A', unit: 'shift', desc: 'Beam 2, Strobe 8, Parled 8, Fresnel 2, Smoke 1, Mixer 1', price: 2500000, hpp: 500000, stock: 2 },
  { id: 'lgt_paket_b', category: 'lighting', name: 'Lighting Paket B (+ Genset)', unit: 'shift', desc: 'Beam 4, Strobe 8, Parled 8, Fresnel 2, Smoke 1, Mixer 1 + Genset', price: 5000000, hpp: 1200000, stock: 1 },
  { id: 'gen_7kva', category: 'lighting', name: 'Genset Silent 7 KVA', unit: 'shift', desc: 'Sewa per shift (8 jam), include operator standar', price: 900000, hpp: 300000, stock: 2 },
  { id: 'gen_30kva', category: 'lighting', name: 'Genset Silent 20 - 30 KVA', unit: 'shift', desc: 'Sewa per shift (8 jam) untuk event menengah', price: 2000000, hpp: 650000, stock: 2 },
  { id: 'gen_60kva', category: 'lighting', name: 'Genset Silent 40 - 60 KVA', unit: 'shift', desc: 'Sewa per shift (8 jam) untuk konser/stage besar', price: 3000000, hpp: 950000, stock: 1 },

  // RIGGING & BARRICADE
  { id: 'rig_8x6', category: 'rigging', name: 'Rigging Stage Uk 8 x 6 m', unit: 'set', desc: 'Struktur rigging alumunium panggung 8x6 meter', price: 6000000, hpp: 1800000, stock: 1 },
  { id: 'rig_10x8', category: 'rigging', name: 'Rigging Stage Uk 10 x 8 m', unit: 'set', desc: 'Struktur rigging alumunium panggung 10x8 meter', price: 8500000, hpp: 2500000, stock: 1 },
  { id: 'rig_12x10', category: 'rigging', name: 'Rigging Stage Uk 12 x 10 m', unit: 'set', desc: 'Struktur rigging alumunium panggung 12x10 meter', price: 11500000, hpp: 3400000, stock: 1 },
  { id: 'barricade', category: 'rigging', name: 'Barricade Pembatas (per meter)', unit: 'm/hari', desc: 'Besi pembatas crowd/FOH Rp 25.000 / meter / hari', price: 25000, hpp: 5000, stock: 100 },

  // TENDA & UTILITY
  { id: 'tnd_sarnavil_3', category: 'tenda', name: 'Tenda Sarnavil Uk 3 x 3 m', unit: 'hari', desc: 'Tenda kerucut putih bersih 3x3m', price: 350000, hpp: 80000, stock: 6 },
  { id: 'tnd_sarnavil_5', category: 'tenda', name: 'Tenda Sarnavil Uk 5 x 5 m', unit: 'hari', desc: 'Tenda kerucut putih bersih 5x5m', price: 750000, hpp: 180000, stock: 4 },
  { id: 'tnd_lipat', category: 'tenda', name: 'Tenda Lipat Uk 3 x 3 m', unit: 'hari', desc: 'Praktis untuk booth bazaar / registrasi', price: 100000, hpp: 20000, stock: 10 },
  { id: 'utl_meja', category: 'tenda', name: 'Meja Lipat (150x74x70 cm)', unit: 'hari', desc: 'Opsional cover meja + Rp 15.000', price: 35000, hpp: 5000, stock: 25 },
  { id: 'utl_lampu_cafe', category: 'tenda', name: 'Lampu Gantung Cafe (per meter)', unit: 'meter', desc: '5 Lampu per 5m, LED Warm White', price: 4000, hpp: 1000, stock: 200 },
  { id: 'utl_listrik_booth', category: 'tenda', name: 'Instalasi Listrik Booth Pameran', unit: 'booth', desc: 'Kabel antar booth, MCB 4A, Stop kontak 3 lubang, lampu', price: 200000, hpp: 60000, stock: 20 },
  { id: 'utl_misty_fan', category: 'tenda', name: 'Misty Fan (Kipas Embun)', unit: 'hari', desc: 'Pendingin area outdoor / tenda', price: 300000, hpp: 60000, stock: 6 },
  { id: 'utl_toilet_vip', category: 'tenda', name: 'Toilet Portable VIP', unit: 'hari', desc: 'Unit toilet portable bersih untuk event outdoor', price: 2000000, hpp: 700000, stock: 2 },

  // LED & MULTIMEDIA + FURNITURE
  { id: 'mm_led_p39', category: 'multimedia', name: 'LED Screen Indoor / Outdoor P3.9', unit: 'm²', desc: 'Harga per meter persegi (m²)', price: 600000, hpp: 200000, stock: 30 },
  { id: 'mm_proyektor', category: 'multimedia', name: 'Proyektor 3.300 Lumens', unit: 'hari', desc: 'Proyektor presentasi / wedding', price: 75000, hpp: 15000, stock: 4 },
  { id: 'mm_layar', category: 'multimedia', name: 'Layar Proyektor', unit: 'hari', desc: 'Screen tripod proyektor', price: 25000, hpp: 5000, stock: 4 },
  { id: 'mm_tv_prompter', category: 'multimedia', name: 'TV Prompter (Monitor 32" + HDMI 20m)', unit: 'hari', desc: 'Monitor stage prompter MC/pembicara', price: 250000, hpp: 50000, stock: 3 },
  { id: 'mm_sofa_set', category: 'multimedia', name: '1 Set Sofa VIP', unit: 'hari', desc: '1 Double, 2 Single, 2 Stool / Meja', price: 1000000, hpp: 200000, stock: 2 },

  // DECORATION & EVENT SUPPORT
  { id: 'dec_balon_gate', category: 'decor', name: 'Balon Gate (4 x 6 m)', unit: 'shift', desc: 'Warna Merah Putih / event start-finish', price: 500000, hpp: 120000, stock: 2 },
  { id: 'dec_pb_1', category: 'decor', name: 'Photobooth Uk 1.22 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 500000, hpp: 200000, stock: 3 },
  { id: 'dec_pb_2', category: 'decor', name: 'Photobooth Uk 2.44 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 1000000, hpp: 400000, stock: 3 },
  { id: 'dec_pb_3', category: 'decor', name: 'Photobooth Uk 3.66 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 1500000, hpp: 600000, stock: 2 },
  { id: 'dec_pb_4', category: 'decor', name: 'Photobooth Uk 4.88 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 2000000, hpp: 800000, stock: 2 },
  { id: 'dec_pb_5', category: 'decor', name: 'Photobooth Uk 6.00 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 2500000, hpp: 1000000, stock: 2 },
  { id: 'dec_pb_6', category: 'decor', name: 'Photobooth Uk 7.22 x 2.44 m', unit: 'paket', desc: 'Backdrop rangka & cetak photobooth', price: 3000000, hpp: 1200000, stock: 1 },
  { id: 'dec_gate_custom', category: 'decor', name: 'Gate Custom Design (per m²)', unit: 'm²', desc: 'Range Rp 150.000 - 250.000 / m²', price: 200000, hpp: 90000, stock: 50 },
  { id: 'dec_frame_custom', category: 'decor', name: 'Frame Custom Design (per m²)', unit: 'm²', desc: 'Range Rp 150.000 - 250.000 / m²', price: 200000, hpp: 90000, stock: 50 },
];

function makeModuleAssets(prefix, baseName, category, count, capexPerUnit) {
  const list = [];
  for (let i = 1; i <= count; i++) {
    const num = String(i).padStart(2, '0');
    list.push({
      id: `${prefix}-${num}`,
      name: baseName,
      category,
      moduleInfo: `${i}/${count}`,
      capex: capexPerUnit,
      condition: 'Layak Pakai',
      status: 'Ready',
    });
  }
  return list;
}

window.EVOLINE_DEFAULT_ASSETS = [
  // Special Effect (CapEx Rp 34.000.000)
  ...makeModuleAssets('EVL-CF', 'Giant Confetti Launcher', 'sfx', 2, 4500000),
  ...makeModuleAssets('EVL-SP', 'Cold Sparkular DMX', 'sfx', 2, 5000000),
  { id: 'EVL-CO2-01', name: 'CO2 Jet Cryo Cannon + Hose', category: 'sfx', moduleInfo: '1/1', capex: 6500000, condition: 'Layak Pakai', status: 'Ready' },
  ...makeModuleAssets('EVL-TNK20', 'Tabung CO2 20kg (Siphon)', 'sfx', 2, 3250000),
  { id: 'EVL-TNK08-01', name: 'Tabung CO2 8kg (Backup)', category: 'sfx', moduleInfo: '1/1', capex: 2000000, condition: 'Layak Pakai', status: 'Ready' },
  ...makeModuleAssets('EVL-HZ', 'Vertical Hazer DMX', 'sfx', 2, 1800000),

  // Gudang Utama: Photobooth, Flooring, Karpet Merah
  ...makeModuleAssets('EVL-PB', 'Modul Photobooth (1,22 x 2,44 m)', 'decor', 12, 850000),
  ...makeModuleAssets('EVL-FLB', 'Flooring Besi (1 x 1,5 m, T: 20 cm)', 'tenda', 15, 650000),
  ...makeModuleAssets('EVL-FLK', 'Flooring Kayu (1,22 x 2,44 m, T: 8 cm)', 'tenda', 10, 500000),
  ...makeModuleAssets('EVL-KRP', 'Karpet Merah (Roll/Potong)', 'decor', 6, 350000),

  // Sound, Lighting, Genset, Tenda, Multimedia
  ...makeModuleAssets('EVL-SND', 'Sound System Set 15" + Sub 18"', 'sound', 2, 12000000),
  ...makeModuleAssets('EVL-HT', 'HT (Handy Talky) Crew', 'sound', 10, 450000),
  ...makeModuleAssets('EVL-LGT', 'Lighting Paket A (Beam/Parled/Mixer)', 'lighting', 2, 15000000),
  ...makeModuleAssets('EVL-GEN', 'Genset Silent 20-30 KVA', 'lighting', 2, 35000000),
  ...makeModuleAssets('EVL-SRN3', 'Tenda Sarnavil 3x3 m', 'tenda', 6, 3500000),
  ...makeModuleAssets('EVL-SRN5', 'Tenda Sarnavil 5x5 m', 'tenda', 4, 6500000),
  ...makeModuleAssets('EVL-BLG', 'Balon Gate 4x6 m', 'decor', 2, 3000000),
  ...makeModuleAssets('EVL-MF', 'Misty Fan 26"', 'tenda', 6, 2200000),
  ...makeModuleAssets('EVL-WC', 'Toilet Portable VIP', 'tenda', 2, 14000000),
];

window.EVOLINE_DEFAULT_PACKING_RULES = [
  {
    id: 'rule_photobooth',
    matchPrefix: 'dec_pb_',
    title: 'Photobooth (Sistem Modul 1,22 x 2,44 m)',
    items: [
      'Modul Photobooth (1,22 x 2,44 m) sesuai jumlah modul ukuran',
      'Besi Penyangga (2N + 1 pcs sesuai jumlah modul)',
      'Pemberat (sesuai banyak modul)',
      'Plat Besi Sambungan Modul ke Penyangga',
      'Baut & Mur Set',
      'Gun Tacker + Isi Staples (Stepless)',
      'Hot Gun',
      'Impact Drill',
      'Kain Hitam Penutup Belakang',
      'Cetak MMT sesuai ukuran modul',
    ],
  },
  {
    id: 'rule_confetti',
    matchPrefix: 'sfx_confetti',
    title: 'Giant Confetti',
    items: [
      '2x Unit Giant Confetti Launcher',
      '2 kg Kertas Confetti + Cadangan',
      'Selang & Regulator CO2',
      'Tabung CO2 Dorong',
      'Kabel Power & Roll',
    ],
  },
  {
    id: 'rule_sparkular',
    matchPrefix: 'sfx_sparkular',
    title: 'Cold Sparkular DMX',
    items: [
      '2x Unit Mesin Cold Sparkular',
      '200 gr Titanium Powder (per unit) + Silica Gel',
      'Mixer DMX + Kabel DMX 10m',
      'Kabel Power Jumper',
      'APAR Portable (Standby K3)',
    ],
  },
  {
    id: 'rule_co2',
    matchPrefix: 'sfx_co2',
    title: 'CO2 Jet Cryo Cannon',
    items: [
      '1x Unit CO2 Jet Cannon',
      '2x Tabung CO2 20kg (Siphon) + 1x Tabung 8kg Backup',
      'Selang High-Pressure + Kunci Inggris',
      'Ratchet Strap / Bracket Pengikat Tabung',
      'Kabel Power / DMX Controller',
    ],
  },
  {
    id: 'rule_balon',
    matchPrefix: 'dec_balon_gate',
    title: 'Balon Gate (4 x 6 m)',
    items: [
      '1x Balon Gate 4x6 m + Blower Listrik',
      'Tali Tambang & Pemberat / Pasak',
      'Kabel Roll Outdoor',
      'MMT Branding Atas & Kanan Kiri (jika dipilih)',
    ],
  },
];

window.EVOLINE_DEFAULT_TANKS = [
  { id: 'T20-1', label: 'Tabung CO2 20kg #1 (Utama)', capacityKg: 20, fillPct: 90, pressureBar: 58 },
  { id: 'T20-2', label: 'Tabung CO2 20kg #2 (Utama)', capacityKg: 20, fillPct: 85, pressureBar: 55 },
  { id: 'T08-1', label: 'Tabung CO2 8kg #1 (Backup)', capacityKg: 8, fillPct: 45, pressureBar: 42 },
];

window.EVOLINE_DEFAULT_CONSUMABLES = [
  { id: 'CON-CF', name: 'Kertas Confetti (kg)', qty: 12, unit: 'kg', minAlert: 4 },
  { id: 'CON-SP', name: 'Bubuk Cold Sparkular (gr)', qty: 1200, unit: 'gr', minAlert: 400 },
  { id: 'CON-SG', name: 'Silica Gel Anti-Lembap (sachet)', qty: 3, unit: 'pcs', minAlert: 5 },
];

window.EVOLINE_DEFAULT_K3 = [
  { id: 'k3-1', text: 'Jarak aman audiens & dekorasi minimal 3 meter dari nozzle Sparkular & CO2 Jet', checked: true },
  { id: 'k3-2', text: 'Konfirmasi ke pihak gedung bahwa Smoke Detector area panggung sudah OFF', checked: true },
  { id: 'k3-3', text: 'Tabung CO2 20kg & 8kg terikat kuat dengan ratchet strap / bracket anti-jatuh', checked: false },
  { id: 'k3-4', text: 'APAR tersedia di sisi panggung dalam jangkauan crew', checked: false },
  { id: 'k3-5', text: 'Kabel power & DMX terbungkus cable protector dan jauh dari genangan air', checked: false },
];

function evolineOffsetDate(days) {
  const d = new Date();
  d.setDate(d.getDate() + days);
  return d.toISOString().split('T')[0];
}

window.EVOLINE_DEFAULT_BOOKINGS = [
  {
    id: 'INV-2027-001',
    date: evolineOffsetDate(-12),
    clientName: 'Rama & Nadia Wedding (WO Aurora)',
    phone: '081299887766',
    venueType: 'Indoor',
    address: 'Pendopo Agung Wonogiri',
    loadInTime: 'Load-in 13:00 / Show 19:30',
    smokeDetectorReady: true,
    items: [{ id: 'sfx_bundle', name: 'Bundling Package Full SFX', qty: 1, price: 4000000 }],
    discountType: 'nominal',
    discountVal: 0,
    transportFee: 300000,
    cleaningFee: true,
    securityDeposit: false,
    hpp: 1150000,
    status: 'Paid',
  },
  {
    id: 'INV-2027-002',
    date: evolineOffsetDate(-4),
    clientName: 'Event Musik Pemuda Solo',
    phone: '081344556677',
    venueType: 'Outdoor',
    address: 'Alun-Alun Giri Krida Bakti, Wonogiri',
    loadInTime: 'Load-in 09:00 / Show 20:00',
    smokeDetectorReady: true,
    items: [
      { id: 'sfx_confetti', name: 'Giant Confetti', qty: 1, price: 2000000 },
      { id: 'sfx_sparkular', name: 'Cold Sparkular', qty: 1, price: 1750000 },
      { id: 'snd_full', name: 'Sound System Set', qty: 1, price: 1700000 },
    ],
    discountType: 'nominal',
    discountVal: 200000,
    transportFee: 350000,
    cleaningFee: false,
    securityDeposit: false,
    hpp: 1350000,
    status: 'Paid',
  },
  {
    id: 'INV-2027-003',
    date: evolineOffsetDate(2),
    clientName: 'SMAN 1 Wonogiri Prom Night',
    phone: '085611223344',
    venueType: 'Indoor',
    address: 'Gedung Giri Wahana, Wonogiri',
    loadInTime: 'Load-in 14:00 / Show 20:30',
    smokeDetectorReady: true,
    items: [
      { id: 'sfx_bundle', name: 'Bundling Package Full SFX', qty: 1, price: 4000000 },
      { id: 'lgt_paket_a', name: 'Lighting Paket A', qty: 1, price: 2500000 },
    ],
    discountType: 'nominal',
    discountVal: 0,
    transportFee: 250000,
    cleaningFee: false,
    securityDeposit: true,
    hpp: 1650000,
    status: 'DP',
  },
];
