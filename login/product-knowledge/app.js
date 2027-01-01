// =============================================
// STATE & INITIALIZATION
// =============================================
const DEFAULT_TERMS = [
  // ================= UMUM =================
  { id: '1', word: 'Crew Call', category: 'Umum', 
    desc: 'Waktu resmi yang ditetapkan oleh manajemen bagi seluruh anggota tim untuk berkumpul di lokasi acara (venue) sebelum rangkaian kegiatan dimulai.\\n\\nFungsi: Memastikan seluruh kru memiliki waktu yang cukup untuk melakukan persiapan (briefing, set-up peralatan, penyesuaian teknis) sehingga acara dapat berjalan lancar tanpa keterlambatan.' },
  { id: '2', word: 'Rundown', category: 'Umum', 
    desc: 'Jadwal dan susunan acara yang disusun secara kronologis dari awal hingga akhir. Rundown umum biasanya dapat dibagikan kepada pihak eksternal (klien, pengisi acara) sebagai panduan durasi dan urutan tampil.\\n\\nCatatan: Selalu memiliki keterangan revisi/update terakhir di bagian atas untuk memastikan semua pihak memegang versi terbaru.' },
  { id: '3', word: 'Technical Rundown', category: 'Umum', 
    desc: 'Versi sangat detail dari Rundown yang bersifat sangat rahasia (Internal Only) dan tidak boleh dibagikan kepada klien atau audiens luar.\\n\\nFungsi: Berisi cue (aba-aba) teknis spesifik untuk divisi Audio, Lighting, Multimedia, dan Stage Management di setiap detiknya.' },
  { id: '4', word: 'Running', category: 'Umum', 
    desc: 'Fase eksekusi di mana acara benar-benar sedang berlangsung. Fase ini mencakup tahapan eksekusi produksi panggung, jalannya pertunjukan (Showtime), hingga persiapan awal bongkaran (Loading Out).' },
  { id: '5', word: 'Bumper Opening', category: 'Umum', 
    desc: 'Video pendek atau animasi pembuka yang diputar di layar utama yang diiringi oleh tata cahaya (Lighting) dan tata suara (Audio) secara sinkron.\\n\\nFungsi: Mencuri perhatian penonton dan memberikan tanda resmi bahwa acara telah dimulai dengan suasana yang megah.' },
  { id: '6', word: 'Fanfare', category: 'Umum', 
    desc: 'Komposisi musik instrumental (biasanya menggunakan instrumen tiup/brass) yang dimainkan untuk memberikan kesan megah, dramatis, atau heroik.\\n\\nFungsi: Digunakan sebagai penanda kedatangan tamu VVIP, pemberian penghargaan, atau kemunculan artis utama.' },
  { id: '7', word: 'Showtime', category: 'Umum', 
    desc: 'Momen puncak di mana pertunjukan atau agenda utama acara sedang dilangsungkan di atas panggung dan disaksikan langsung oleh audiens.' },
  { id: '8', word: 'Music Cooling Down', category: 'Umum', 
    desc: 'Musik latar bernada tenang atau rileks yang sengaja diputar tepat setelah acara mencapai puncaknya (klimaks) atau saat acara resmi ditutup.\\n\\nFungsi: Menurunkan adrenalin penonton dan mengiringi mereka saat berjalan keluar (walk-out) dari venue.' },
  { id: '9', word: 'Event Day', category: 'Umum', 
    desc: 'Hari-H atau hari pelaksanaan acara inti di mana audiens dan tamu undangan hadir. Istilah ini sering digunakan untuk keperluan publikasi dan komunikasi eksternal.' },
  { id: '10', word: 'Shift Day', category: 'Umum', 
    desc: 'Total jumlah hari kerja keseluruhan tim, yang mencakup hari persiapan (Loading In), hari acara (Event Day), hingga hari pembongkaran (Loading Out).\\n\\nFungsi: Digunakan sebagai dasar penghitungan honor (fee) kru, sewa alat, dan konsumsi logistik.' },
  { id: '11', word: 'Loading In', category: 'Umum', 
    desc: 'Proses memasukkan, merakit, dan mengatur tata letak seluruh peralatan teknis (seperti rigging, sound system, lighting, dan dekorasi) ke dalam venue sebelum acara dimulai.' },
  { id: '12', word: 'Loading Out', category: 'Umum', 
    desc: 'Proses membongkar, mengemas, dan mengeluarkan seluruh perlengkapan teknis dari venue setelah acara benar-benar selesai sesuai dengan batas waktu (clearance time) yang diberikan gedung.' },
  { id: '13', word: 'Break', category: 'Umum', 
    desc: 'Waktu jeda istirahat yang telah disepakati bersama oleh tim produksi maupun pengisi acara. Biasanya digunakan untuk Ishoma (Istirahat, Sholat, Makan).' },

  // ================= SHOW TEAM =================
  { id: '65', word: 'Show Director', category: 'Show Team', 
    desc: 'Pimpinan tertinggi di meja pengendali pertunjukan (FOH) yang bertanggung jawab atas estetika, ritme, dan sinkronisasi seluruh elemen panggung.\\n\\nFungsi: Memberikan komando (cue) kepada operator Audio, Lighting, Multimedia, dan Stage Manager agar semua berjalan sesuai Technical Rundown.' },
  { id: '66', word: 'Stage Manager', category: 'Show Team', 
    desc: 'Penguasa area panggung dan belakang panggung (backstage). Menjadi perpanjangan tangan Show Director di area stage.\\n\\nFungsi: Memastikan keluar masuknya talent, pergeseran properti, dan kesiapan pengisi acara berjalan lancar dan tepat waktu.' },
  { id: '67', word: 'Floor Crew / Stage Crew', category: 'Show Team', 
    desc: 'Tim taktis yang bekerja di atas panggung (biasanya menggunakan pakaian serba hitam/ninja) untuk melakukan perpindahan alat secara cepat (clearance) atau membantu artis selama pergantian segmen.' },
  { id: '68', word: 'Talent Coordinator', category: 'Show Team', 
    desc: 'Anggota tim yang bertugas mengatur jadwal, kebutuhan khusus (riders), dan pergerakan para artis/pengisi acara dari mulai kedatangan (hotel/bandara) hingga naik ke panggung.' },
  { id: '69', word: 'Liaison Officer (LO)', category: 'Show Team', 
    desc: 'Pendamping khusus (naradamping) yang ditugaskan untuk melayani dan mendampingi tamu VIP, artis, atau pemateri secara personal selama mereka terlibat di acara.' },
  { id: '70', word: 'Runner', category: 'Show Team', 
    desc: 'Kru yang memiliki mobilitas tinggi dan bertugas menyelesaikan kebutuhan logistik mendadak, pengantaran barang darurat, atau pesan-antar lintas divisi selama acara berlangsung.' },

  // ================= VENUE DAN PRODUKSI =================
  { id: '14', word: 'Stage A', category: 'Venue dan Produksi', 
    desc: 'Bagian panggung yang terletak di sebelah KIRI apabila dilihat dari sudut pandang penonton.' },
  { id: '15', word: 'Stage B', category: 'Venue dan Produksi', 
    desc: 'Bagian utama panggung (Center Stage) yang letaknya persis di tengah sudut pandang penonton, menjadi titik fokus (focal point) pertunjukan.' },
  { id: '16', word: 'Stage C', category: 'Venue dan Produksi', 
    desc: 'Bagian panggung yang terletak di sebelah KANAN apabila dilihat dari sudut pandang penonton.' },
  { id: '17', word: 'FOH (Front Of House)', category: 'Venue dan Produksi', 
    desc: 'Area kendali utama pertunjukan (Control Center) yang biasanya didirikan berupa tenda atau panggung kecil di tengah-tengah penonton (berhadapan langsung dengan panggung utama).\\n\\nFungsi: Tempat berkumpulnya Show Director dan para operator teknis (Sound, Lighting, Multimedia) agar dapat melihat dan mendengar hasil *output* sama persis seperti yang dirasakan penonton.' },
  { id: '18', word: 'MOH (Monitor Of House)', category: 'Venue dan Produksi', 
    desc: 'Area kendali sekunder yang biasanya terletak tersembunyi di sayap panggung (wings).\\n\\nFungsi: Bertugas khusus untuk memonitor dan mengatur tata suara yang didengar oleh artis di atas panggung (Monitor Audio), tanpa mengganggu *output* suara ke arah penonton.' },
  { id: '19', word: 'Backstage', category: 'Venue dan Produksi', 
    desc: 'Area privat di belakang panggung yang sepenuhnya tertutup dari pandangan penonton. Digunakan sebagai area transit artis, penyimpanan properti, dan ruang ganti darurat.' },
  { id: '20', word: 'Holding Tent', category: 'Venue dan Produksi', 
    desc: 'Tenda khusus yang diletakkan di sayap panggung (biasanya berlawanan dengan letak MOH). Bertindak sebagai "Waiting Room" terakhir sebelum talent menaiki tangga panggung. Disinilah MC dan Stage Manager bersiap.' },
  { id: '21', word: 'Tenda Sarnafil', category: 'Venue dan Produksi', 
    desc: 'Tenda kerucut berwarna putih dengan kerangka aluminium yang ikonik. Sangat populer untuk pameran, bazar, maupun posko medis karena bentuknya yang elegan. Umumnya berdimensi 3x3m atau 5x5m.' },
  { id: '22', word: 'Tenda Roders', category: 'Venue dan Produksi', 
    desc: 'Tenda hangar atau aula berukuran raksasa tanpa tiang penyangga di tengah. Sangat kuat, tahan cuaca ekstrem, dan bisa dipasang AC di dalamnya. Sering digunakan untuk resepsi pernikahan luar ruang atau konser VIP.' },
  { id: '23', word: 'Tenda Terob', category: 'Venue dan Produksi', 
    desc: 'Tenda fungsional berbahan atap galvalum/seng atau kain tebal. Cocok untuk menaungi area makan, area parkir, atau area kru.' },
  { id: '24', word: 'Tenda VIP', category: 'Venue dan Produksi', 
    desc: 'Tenda terob standar yang ditingkatkan estetikanya dengan cara dibungkus menggunakan kain plafon dekoratif (plafon serut, ombak, atau VIP) sehingga rangka besi tidak terlihat sama sekali.' },
  { id: '25', word: 'Kursi / Sofa VIP', category: 'Venue dan Produksi', 
    desc: 'Sofa single (biasanya berlapis kulit putih atau hitam) dengan busa sangat tebal dan empuk. Khusus disediakan di baris terdepan untuk tamu kehormatan, menteri, atau sponsor utama.' },
  { id: '26', word: 'Kursi Futura', category: 'Venue dan Produksi', 
    desc: 'Kursi banquet standar hotel yang memiliki busa penyangga punggung dan dudukan. Sering dibalut dengan kain penutup kursi (cover) agar terlihat lebih rapi.' },
  { id: '27', word: 'Kursi Lipat', category: 'Venue dan Produksi', 
    desc: 'Kursi besi lipat fungsional yang memiliki bantalan tipis. Praktis untuk kebutuhan kru atau audiens kelas festival duduk.' },
  { id: '31', word: 'Rigging Stage', category: 'Venue dan Produksi', 
    desc: 'Struktur rangka besi balok (truss) raksasa yang dirakit menjadi panggung utama sekaligus tiang gawang. Rangka ini sangat krusial karena bertugas menopang puluhan ton alat berat seperti Line Array Speaker, Lampu Ratusan Watt, dan Layar LED.' },
  { id: '35', word: 'Barricade', category: 'Venue dan Produksi', 
    desc: 'Pagar besi pembatas tipe standar yang digunakan untuk mengatur antrean penonton atau menutup area-area terlarang bagi pengunjung umum.' },
  { id: '36', word: 'Mojo Barriers', category: 'Venue dan Produksi', 
    desc: 'Pagar barikade kelas konser berbahan aluminium alloy yang dirancang khusus untuk menahan dorongan massa dalam jumlah masif. Dilengkapi dengan pijakan kaki untuk penjaga keamanan (Security) di sisi dalamnya.' },

  // ================= AUDIO =================
  { id: '37', word: 'Mixer FOH', category: 'Audio', 
    desc: 'Konsol audio utama berskala besar (digital atau analog) yang berada di area FOH. Alat ini adalah otak dari segala pengaturan frekuensi, efek, dan volume suara yang ditujukan ke telinga penonton.' },
  { id: '38', word: 'Mixer Monitor', category: 'Audio', 
    desc: 'Konsol audio sekunder yang letaknya di sayap panggung (MOH). Alat ini bertugas melakukan "mixing" suara secara independen untuk dikirim kembali ke earphone (IEM) atau speaker monitor milik masing-masing musisi di panggung.' },
  { id: '39', word: 'Unplugged', category: 'Audio', 
    desc: 'Format pertunjukan musik di mana instrumen dimainkan secara akustik murni tanpa atau minim alat elektronik/distorsi, menciptakan nuansa organik dan intim.' },
  { id: '40', word: 'DI Box (Direct Injection)', category: 'Audio', 
    desc: 'Perangkat penengah yang mengubah sinyal tidak seimbang (unbalanced) dari instrumen seperti gitar atau keyboard menjadi sinyal seimbang (balanced).\\n\\nFungsi: Memastikan suara dapat dikirim melalui kabel panjang ke FOH tanpa noise atau dengung listrik.' },
  { id: '42', word: 'Floor Monitor', category: 'Audio', 
    desc: 'Speaker pengeras suara berbentuk baji (wedge) yang diletakkan di lantai panggung menghadap ke artis.\\n\\nFungsi: Membantu artis mendengar suara vokalnya sendiri dan instrumen temannya agar tidak sumbang/fals.' },
  { id: '43', word: 'Sidefill Monitor', category: 'Audio', 
    desc: 'Speaker monitor raksasa yang didirikan di kanan dan kiri panggung menghadap ke arah dalam.\\n\\nFungsi: Memberikan zona suara merata untuk penyanyi/dancer yang aktif bergerak menghindari *blind spot* dari Floor Monitor.' },
  { id: '44', word: 'IEM (In-Ear Monitor)', category: 'Audio', 
    desc: 'Sistem earphone nirkabel khusus musisi profesional yang dimasukkan langsung ke liang telinga.\\n\\nFungsi: Memberikan isolasi suara yang sempurna dan melindungi pendengaran dari kebisingan panggung yang ekstrem.' },
  { id: '48', word: 'Kabel XLR', category: 'Audio', 
    desc: 'Kabel standar industri audio profesional (memiliki tiga pin) yang paling sering digunakan untuk menyambungkan mikrofon berkualitas tinggi ke mixer. Mampu meredam noise pada tarikan kabel panjang.' },

  // ================= LIGHTING =================
  { id: '58', word: 'MOVING BEAM', category: 'Lighting', 
    desc: 'Lampu panggung paling ikonik yang bisa berputar 360 derajat. Menghasilkan pancaran garis cahaya tunggal (laser-like) yang sangat tajam dan kuat untuk membelah udara panggung.' },
  { id: '59', word: 'PARLED', category: 'Lighting', 
    desc: 'Lampu sorot statis berbentuk bulat bertenaga LED yang digunakan untuk "mewarnai" (washing) lantai panggung atau dekorasi dengan warna-warna RGB padat.' },
  { id: '60', word: 'STROBO (Stromy)', category: 'Lighting', 
    desc: 'Lampu intensitas ultra-tinggi yang berkedip dengan sangat cepat menyerupai kilat petir.\\n\\nFungsi: Memberikan efek dramatis atau efek "gerakan lambat" saat diputar pada musik beat cepat (EDM / Rock).' },
  { id: '61', word: 'BEE EYE', category: 'Lighting', 
    desc: 'Lampu moving-head canggih yang kepalanya terdiri dari puluhan lensa mikro. Dapat menghasilkan efek putaran cahaya mirip mata lebah (kaleidoskop) yang sangat indah secara visual.' },
  { id: '63', word: 'FRESNEL', category: 'Lighting', 
    desc: 'Lampu sorot halogen klasik dengan lensa khusus berbantuk lingkar bersusun. Cahayanya hangat (warm white) dan memiliki tepian yang lembut (soft edge), sangat krusial untuk pencahayaan wajah artis/pemateri agar terlihat natural di kamera.' },
  { id: '64', word: 'FOLLOW SPOT', category: 'Lighting', 
    desc: 'Lampu sorot raksasa berbentuk meriam yang dioperasikan manual oleh manusia dari jarak jauh (biasanya dari atas tower/FOH).\\n\\nFungsi: Mengikuti kemana pun MC atau artis utama berjalan menembus kegelapan.' },

  // ================= SPECIAL EFFECT =================
  { id: '49', word: 'GIANT CONFETTI', category: 'Special Effect', 
    desc: 'Mesin pendorong berkekuatan tinggi yang menyemburkan ribuan potongan kertas metalik atau warna-warni ke udara, menciptakan efek hujan kertas yang meriah saat puncak selebrasi.' },
  { id: '50', word: 'PYRO (Pyrotechnics)', category: 'Special Effect', 
    desc: 'Efek kembang api panggung yang nyata dan menghasilkan panas/asap.\\n\\nCatatan: Membutuhkan izin khusus dan pengawasan ketat dari pemadam kebakaran karena memicu suhu sangat tinggi.' },
  { id: '52', word: 'SPARKULAR', category: 'Special Effect', 
    desc: 'Mesin kembang api "dingin" modern yang menyemburkan partikel titanium berkilau tanpa api sungguhan dan tanpa asap bau belerang. Sangat aman disentuh dan 100% aman untuk penggunaan dalam ruangan (indoor).' },
  { id: '53', word: 'CO2 JET', category: 'Special Effect', 
    desc: 'Mesin tabung yang menyemburkan pilar asap kabut putih es secara mendadak ke udara (dengan suara mendesis keras). Asapnya hilang dalam hitungan detik tanpa meninggalkan residu, cocok untuk musik bertempo cepat.' },
  { id: '54', word: 'SMOKE GUN / CO2 GUN', category: 'Special Effect', 
    desc: 'Versi portabel berbentuk seperti senapan dari efek CO2. Sering dipegang oleh artis, DJ, atau kru untuk disemburkan secara interaktif langsung ke arah audiens.' }
];

let terms = JSON.parse(localStorage.getItem('sevenco_terms')) || DEFAULT_TERMS;
let currentSearch = '';
let currentCategoryFilter = 'All';

document.addEventListener('DOMContentLoaded', () => {
  // Force Update to latest v4 terminology
  if (!localStorage.getItem('sevenco_terms_v4')) {
    localStorage.setItem('sevenco_terms', JSON.stringify(DEFAULT_TERMS));
    localStorage.setItem('sevenco_terms_v4', 'true');
    terms = DEFAULT_TERMS;
  }
  
  renderCategoryFilter();
  renderTerms();
});

function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('mobile-open');
}

// =============================================
// RENDER UI
// =============================================

function setCategoryFilter(cat) {
  currentCategoryFilter = cat;
  renderCategoryFilter();
  renderTerms();
}

function renderCategoryFilter() {
  const container = document.getElementById('categoryFilterContainer');
  if (!container) return; // fail safe
  
  const categories = ['All', 'Umum', 'Show Team', 'Venue dan Produksi', 'Audio', 'Lighting', 'Special Effect'];
  
  container.innerHTML = categories.map(cat => {
    const isActive = cat === currentCategoryFilter ? 'active' : '';
    // Color mapping based on category for aesthetics
    let colorClass = 'cat-all';
    if (cat === 'Umum') colorClass = 'cat-umum';
    if (cat === 'Show Team') colorClass = 'cat-showteam';
    if (cat === 'Venue dan Produksi') colorClass = 'cat-venue';
    if (cat === 'Audio') colorClass = 'cat-audio';
    if (cat === 'Lighting') colorClass = 'cat-lighting';
    if (cat === 'Special Effect') colorClass = 'cat-sfx';
    
    return `<button class="category-badge ${colorClass} ${isActive}" onclick="setCategoryFilter('${cat}')">${cat}</button>`;
  }).join('');
}

function renderTerms() {
  const listContainer = document.getElementById('termsList');
  
  // Sort terms alphabetically
  const sortedTerms = [...terms].sort((a, b) => a.word.localeCompare(b.word));
  
  // Filter by search and Category
  const filteredTerms = sortedTerms.filter(t => {
    const matchSearch = t.word.toLowerCase().includes(currentSearch) || t.desc.toLowerCase().includes(currentSearch);
    const matchCat = currentCategoryFilter === 'All' || t.category === currentCategoryFilter;
    return matchSearch && matchCat;
  });
  
  // Group by category
  const grouped = {};
  filteredTerms.forEach(t => {
    const cat = t.category || 'Lain-lain';
    if (!grouped[cat]) grouped[cat] = [];
    grouped[cat].push(t);
  });
  
  // Render List
  if (filteredTerms.length === 0) {
    listContainer.innerHTML = `
      <div style="text-align: center; color: var(--text-muted); margin-top: 50px; padding:40px; background:white; border-radius:12px; box-shadow:var(--shadow);">
        <div style="font-size:3rem; margin-bottom:16px;">🔍</div>
        <h3>Istilah tidak ditemukan</h3>
        <p>Coba gunakan kata kunci lain atau pilih kategori "All".</p>
      </div>`;
    return;
  }
  
  const allCategories = ['Umum', 'Show Team', 'Venue dan Produksi', 'Audio', 'Lighting', 'Special Effect', 'Lain-lain'];
  
  listContainer.innerHTML = allCategories.map(cat => {
    if (!grouped[cat] || grouped[cat].length === 0) return '';
    return `
      <div class="category-section" id="cat-${cat.replace(/\s+/g, '-')}">
        <h2 class="cat-section-title">${cat}</h2>
        <div class="terms-grid">
          ${grouped[cat].map(term => {
            // Determine image
            let imgUrl = term.image;
            if (!imgUrl) {
              if (term.category === 'Audio') imgUrl = 'img/cat_audio.png';
              else if (term.category === 'Lighting') imgUrl = 'img/cat_lighting.png';
              else if (term.category === 'Special Effect') imgUrl = 'img/cat_sfx.png';
              else if (term.category === 'Venue dan Produksi') imgUrl = 'img/cat_venue.png';
              else if (term.category === 'Show Team') imgUrl = 'img/cat_showteam.png';
              else imgUrl = 'img/cat_umum.png'; // default fallback for Umum/Lain-lain
            }
            
            return `
            <div class="term-card">
              <img src="${imgUrl}" alt="${term.word}" class="term-image" onerror="this.src='img/cat_umum.png'">
              <div class="term-content">
                <div class="term-header">
                  <div class="term-title">${term.word}</div>
                  <div class="term-actions">
                    <button onclick="editTerm('${term.id}')" title="Edit">✏️</button>
                  </div>
                </div>
                <div class="term-category-label">${term.category || 'Umum'}</div>
                <div class="term-desc">${term.desc.replace(/\n/g, '<br>')}</div>
              </div>
            </div>
            `;
          }).join('')}
        </div>
      </div>
    `;
  }).join('');
}

function filterTerms() {
  currentSearch = document.getElementById('searchInput').value.toLowerCase();
  renderTerms();
}

// =============================================
// MODAL & FORM LOGIC
// =============================================
function showTermModal(id = null) {
  const form = document.getElementById('termForm');
  form.reset();
  
  if (id) {
    const term = terms.find(t => t.id === id);
    if (!term) return;
    
    document.getElementById('termModalTitle').innerText = 'Edit Istilah';
    document.getElementById('termId').value = term.id;
    document.getElementById('termWord').value = term.word;
    document.getElementById('termCategory').value = term.category || 'Umum';
    document.getElementById('termImage').value = term.image || '';
    document.getElementById('termDesc').value = term.desc;
    document.getElementById('btnDeleteTerm').style.display = 'block';
  } else {
    document.getElementById('termModalTitle').innerText = 'Tambah Istilah Baru';
    document.getElementById('termId').value = '';
    document.getElementById('termCategory').value = 'Umum';
    document.getElementById('termImage').value = '';
    document.getElementById('btnDeleteTerm').style.display = 'none';
  }
  
  document.getElementById('termModalOverlay').classList.add('active');
  document.getElementById('termModal').classList.add('active');
}

function closeTermModal() {
  document.getElementById('termModalOverlay').classList.remove('active');
  document.getElementById('termModal').classList.remove('active');
}

function saveTerm() {
  const form = document.getElementById('termForm');
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }
  
  const idStr = document.getElementById('termId').value;
  const termData = {
    word: document.getElementById('termWord').value,
    category: document.getElementById('termCategory').value,
    image: document.getElementById('termImage').value,
    desc: document.getElementById('termDesc').value
  };
  
  if (idStr) {
    const idx = terms.findIndex(t => t.id === idStr);
    if (idx > -1) terms[idx] = { ...terms[idx], ...termData };
  } else {
    terms.push({ id: Date.now().toString(), ...termData });
  }
  
  saveData();
  closeTermModal();
  document.getElementById('searchInput').value = '';
  currentSearch = '';
  renderTerms();
}

function editTerm(id) {
  showTermModal(id);
}

function deleteTerm() {
  const id = document.getElementById('termId').value;
  if (confirm('Yakin ingin menghapus istilah ini?')) {
    terms = terms.filter(t => t.id !== id);
    saveData();
    closeTermModal();
  }
}

function saveData() {
  localStorage.setItem('sevenco_terms', JSON.stringify(terms));
  renderTerms();
}
