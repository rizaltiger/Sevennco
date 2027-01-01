document.addEventListener('DOMContentLoaded', () => {
    // Mobile Nav Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navbarLinks = document.getElementById('navbarLinks');
    
    if (mobileMenuBtn && navbarLinks) {
        mobileMenuBtn.addEventListener('click', () => {
            navbarLinks.classList.toggle('show');
        });
    }

    // Countdown Timer (Target: August 22, 2026 06:00:00)
    const targetDate = new Date('2026-08-22T06:00:00').getTime();
    const daysEl = document.getElementById('cd-days');
    const hoursEl = document.getElementById('cd-hours');
    const minsEl = document.getElementById('cd-minutes');
    const secsEl = document.getElementById('cd-seconds');

    if (daysEl && hoursEl && minsEl && secsEl) {
        const updateTimer = () => {
            const now = new Date().getTime();
            const distance = targetDate - now;
            
            if (distance < 0) {
                daysEl.innerText = "00";
                hoursEl.innerText = "00";
                minsEl.innerText = "00";
                secsEl.innerText = "00";
                return;
            }
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            daysEl.innerText = days.toString().padStart(2, '0');
            hoursEl.innerText = hours.toString().padStart(2, '0');
            minsEl.innerText = minutes.toString().padStart(2, '0');
            secsEl.innerText = seconds.toString().padStart(2, '0');
        };
        
        setInterval(updateTimer, 1000);
        updateTimer();
    }
});

// Modal Logic for Home Page Pillars
const modalData = {
    'fun-run': {
        title: 'Fun Run 3K/5K',
        body: `
            <p><strong>Deskripsi:</strong> Lari santai mengelilingi ikon-ikon kota Wonogiri. Cocok untuk pelari pemula maupun yang ingin sekadar menikmati suasana pagi yang segar.</p>
            <br>
            <p><strong>Fasilitas Peserta:</strong></p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-top: 10px;">
                <li>Jersey Lari Eksklusif</li>
                <li>Medali Akrilik Finisher</li>
                <li>Nomor Dada (BIB)</li>
                <li>Refreshment di rute dan garis finis</li>
            </ul>
            <br>
            <p><strong>Biaya Pendaftaran:</strong> Rp 100.000 / Pax</p>
        `
    },
    'futsal': {
        title: 'Futsal Tournament',
        body: `
            <p><strong>Deskripsi:</strong> Panggung bergengsi untuk tim-tim futsal terbaik se-Wonogiri. Tunjukkan skill tim sekolahmu dalam atmosfer liga profesional.</p>
            <br>
            <p><strong>Detail Turnamen:</strong></p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-top: 10px;">
                <li>Kategori: SMP & SMA Sederajat (Putra)</li>
                <li>Sistem Kompetisi: Setengah Kompetisi & Gugur</li>
                <li>Prizepool Jutaan Rupiah & Trofi Eksklusif</li>
                <li>Peliputan & Interview Man of the Match</li>
            </ul>
            <br>
            <p><strong>Biaya Pendaftaran:</strong> Rp 350.000 / Tim</p>
        `
    },
    'dance': {
        title: 'Modern Dance Competition',
        body: `
            <p><strong>Deskripsi:</strong> Ajang kreativitas tari modern untuk grup-grup dance pelajar. Bakal ditampilkan sebagai "Halftime Show Battle" yang spektakuler!</p>
            <br>
            <p><strong>Regulasi Dasar:</strong></p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-top: 10px;">
                <li>Durasi: 5-7 Menit</li>
                <li>Konsep: Bebas, enerjik, dan sopan</li>
                <li>Jumlah Anggota: 3 - 7 orang per tim</li>
                <li>Penampilan dilakukan di tengah lapangan (Circle Battle format)</li>
            </ul>
            <br>
            <p><strong>Biaya Pendaftaran:</strong> Rp 200.000 / Tim</p>
        `
    }
};

function openModal(category) {
    const modal = document.getElementById('pillarModal');
    const titleEl = document.getElementById('modalTitle');
    const bodyEl = document.getElementById('modalBody');

    if (modal && modalData[category]) {
        titleEl.innerText = modalData[category].title;
        bodyEl.innerHTML = modalData[category].body;
        
        modal.classList.add('show');
        document.body.style.overflow = 'hidden'; // Prevent background scrolling
    }
}

function closeModal() {
    const modal = document.getElementById('pillarModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside of modal content
window.onclick = function(event) {
    const modal = document.getElementById('pillarModal');
    if (event.target == modal) {
        closeModal();
    }
}


// Registration Form Logic
let selectedCategory = '';
let currentPrice = 0;
let currentStep = 1;

function selectCategory(category, price) {
    selectedCategory = category;
    currentPrice = price;
    
    document.querySelectorAll('.radio-card').forEach(card => {
        card.classList.remove('selected');
        card.querySelector('input').checked = false;
    });
    
    const selectedCard = document.querySelector(`.radio-card input[value="${category}"]`).parentElement;
    selectedCard.classList.add('selected');
    selectedCard.querySelector('input').checked = true;
    
    const priceDisplay = document.getElementById('totalPriceDisplay');
    if(priceDisplay) priceDisplay.innerText = `Rp ${price.toLocaleString('id-ID')}`;
    
    const titleElem = document.getElementById('teamFormTitle');
    if(titleElem) {
        titleElem.innerText = category === 'futsal' ? 'Data Tim (Futsal Tournament)' : 'Data Tim (Modern Dance)';
    }
}

function goToStep(stepNumber) {
    if (stepNumber === 2 && !selectedCategory) {
        alert("Silakan pilih kategori terlebih dahulu.");
        return;
    }
    
    const s1 = document.getElementById('step1');
    const s2f = document.getElementById('step2_funrun');
    const s2t = document.getElementById('step2_futsal');
    const s3 = document.getElementById('step3');

    if(s1) s1.style.display = 'none';
    if(s2f) s2f.style.display = 'none';
    if(s2t) s2t.style.display = 'none';
    if(s3) s3.style.display = 'none';
    
    const i1 = document.getElementById('indicator1');
    const i2 = document.getElementById('indicator2');
    const i3 = document.getElementById('indicator3');

    if(i1) i1.classList.remove('active');
    if(i2) i2.classList.remove('active');
    if(i3) i3.classList.remove('active');
    
    currentStep = stepNumber;
    
    if (stepNumber === 1 && s1) {
        s1.style.display = 'block';
        i1.classList.add('active');
    } else if (stepNumber === 2) {
        if(i1) i1.classList.add('active');
        if(i2) i2.classList.add('active');
        
        if (selectedCategory === 'funrun' && s2f) {
            s2f.style.display = 'block';
        } else if (s2t) {
            s2t.style.display = 'block';
        }
    } else if (stepNumber === 3 && s3) {
        if(i1) i1.classList.add('active');
        if(i2) i2.classList.add('active');
        if(i3) i3.classList.add('active');
        s3.style.display = 'block';
    }
}
