/* ============================================
   Great Team Center — main.js
   Authentication & UI Logic
   ============================================ */

(function () {
    'use strict';

    // ——————————————————————————————————————————
    // USERS array is now imported from users.js
    // ——————————————————————————————————————————

    // ——————————————————————————————————————————
    // Supabase Initialization
    // ——————————————————————————————————————————
    const supabaseUrl = 'https://jsjdhkkjwnspxppgcakh.supabase.co';
    const supabaseKey = 'sb_publishable_1w3iQxOdW01P4KlY2leY2w_he9diEaR';
    const supabase = window.supabase ? window.supabase.createClient(supabaseUrl, supabaseKey) : null;

    // ——————————————————————————————————————————
    // Utility Functions
    // ——————————————————————————————————————————

    function showMessage(el, type, text) {
        if (!el) return;
        const icon = el.querySelector('.msg-icon');
        const textEl = el.querySelector('.msg-text');
        if (icon) icon.textContent = type === 'error' ? '⚠' : '✓';
        if (textEl) textEl.textContent = text;
        el.className = 'form-message show ' + type;
    }

    function hideMessage(el) {
        if (!el) return;
        el.className = 'form-message';
    }

    function setLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            btn.classList.add('loading');
            btn.disabled = true;
        } else {
            btn.classList.remove('loading');
            btn.disabled = false;
        }
    }

    function showToast(message, type) {
        const toast = document.getElementById('toast');
        if (!toast) return;
        toast.textContent = message;
        toast.className = 'toast show ' + (type || '');
        setTimeout(() => {
            toast.className = 'toast';
        }, 3000);
    }

    // ——————————————————————————————————————————
    // Auth Page — Tab Switching
    // ——————————————————————————————————————————

    const tabs = document.querySelectorAll('.auth-tab');
    const forms = document.querySelectorAll('.auth-form');
    const formTitle = document.getElementById('form-title');
    const formSubtitle = document.getElementById('form-subtitle');

    const tabConfig = {
        login: {
            title: 'Selamat Datang',
            subtitle: 'Masuk ke akun Anda untuk melanjutkan'
        },
        signup: {
            title: 'Buat Akun Baru',
            subtitle: 'Daftar untuk mulai berkolaborasi dengan tim'
        }
    };

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;

            // Update tabs
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Update forms
            forms.forEach(f => f.classList.remove('active'));
            const targetForm = document.getElementById(target + '-form');
            if (targetForm) targetForm.classList.add('active');

            // Update header text
            if (formTitle && tabConfig[target]) {
                formTitle.textContent = tabConfig[target].title;
            }
            if (formSubtitle && tabConfig[target]) {
                formSubtitle.textContent = tabConfig[target].subtitle;
            }

            // Clear messages
            hideMessage(document.getElementById('login-msg'));
            hideMessage(document.getElementById('signup-msg'));
        });
    });

    // ——————————————————————————————————————————
    // Auth Page — Password Visibility Toggle
    // ——————————————————————————————————————————

    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target);
            if (!target) return;
            const isPassword = target.type === 'password';
            target.type = isPassword ? 'text' : 'password';
            btn.textContent = isPassword ? '🔒' : '👁';
        });
    });

    // ——————————————————————————————————————————
    // Auth Page — Login Handler
    // ——————————————————————————————————————————

    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;
            const msgEl = document.getElementById('login-msg');
            const btn = document.getElementById('btn-login');

            if (!email || !password) {
                showMessage(msgEl, 'error', 'Silakan isi email dan password.');
                return;
            }

            hideMessage(msgEl);
            setLoading(btn, true);

            // Cek custom password dari localStorage dulu
            let customPasswords = JSON.parse(localStorage.getItem('sevenco_custom_passwords') || '{}');
            
            if (!supabase) {
                showMessage(msgEl, 'error', 'Supabase Client gagal dimuat.');
                setLoading(btn, false);
                return;
            }

            try {
                // Fetch user from Supabase sevenco_users table
                const { data: users, error } = await supabase
                    .from('sevenco_users')
                    .select('*')
                    .ilike('email', email);
                
                if (error) throw error;

                let matchedUser = (users && users.length > 0) ? users[0] : null;
                let isPasswordCorrect = false;
                
                if (matchedUser) {
                    if (customPasswords[matchedUser.email]) {
                        isPasswordCorrect = (customPasswords[matchedUser.email] === password);
                    } else {
                        isPasswordCorrect = (matchedUser.password === password);
                    }
                }

                if (matchedUser && isPasswordCorrect) {
                    showMessage(msgEl, 'success', 'Login berhasil! Mengalihkan...');
                    matchedUser.password = password; // Ensure password matches current session
                    localStorage.setItem('user', matchedUser.name);
                    localStorage.setItem('sevenco_currentUser', JSON.stringify(matchedUser));
                    setTimeout(() => {
                        window.location.href = 'dashboard.html';
                    }, 600);
                } else {
                    showMessage(msgEl, 'error', 'Email atau password salah.');
                    setLoading(btn, false);
                }
            } catch (err) {
                console.error(err);
                showMessage(msgEl, 'error', 'Gagal terhubung ke database.');
                setLoading(btn, false);
            }
        });
    }

    // ——————————————————————————————————————————
    // (Signup handler dihapus sesuai permintaan)

    // ——————————————————————————————————————————
    // Dashboard — Auth Check & User Display
    // ——————————————————————————————————————————

    const user = localStorage.getItem('user');
    const navUsername = document.getElementById('nav-username');
    const userAvatar = document.getElementById('user-avatar');

    if (navUsername && user) {
        navUsername.textContent = user;
    }
    if (userAvatar && user) {
        userAvatar.textContent = user.charAt(0).toUpperCase();
    }

    // Protected pages check
    const path = window.location.pathname;
    const isAuthPage = document.getElementById('login-form') !== null;
    const isDashboard = document.getElementById('card-rab') !== null;

    // Handle file:// protocol issues
    if (window.location.protocol === 'file:') {
        if (isAuthPage && user) {
            alert('PERHATIAN: Anda membuka file secara langsung (file://). Fitur login terpusat membutuhkan Local Server agar data tersimpan dengan baik. Silakan gunakan server.py atau XAMPP/Live Server.');
            localStorage.removeItem('user');
            localStorage.removeItem('sevenco_currentUser');
        }
    } else {
        // If user is not logged in and not on the auth page, redirect to auth page
        if (!isAuthPage && !user) {
            window.location.href = 'index.html';
        }

        // If user is already logged in and on auth page, redirect to dashboard
        if (isAuthPage && user) {
            window.location.href = 'dashboard.html';
        }
    }

    // ——————————————————————————————————————————
    // Dashboard — Logout
    // ——————————————————————————————————————————

    const logoutBtn = document.getElementById('logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            localStorage.removeItem('user');
            localStorage.removeItem('sevenco_currentUser');
            window.location.href = 'index.html';
        });
    }

    // ——————————————————————————————————————————
    // Dashboard — Change Password
    // ——————————————————————————————————————————

    const changePassBtn = document.getElementById('change-pass-btn');
    const changePassModal = document.getElementById('changePassModal');
    const cancelPassBtn = document.getElementById('cancel-pass-btn');
    const savePassBtn = document.getElementById('save-pass-btn');
    const passMsg = document.getElementById('pass-msg');

    if (changePassBtn && changePassModal) {
        changePassBtn.addEventListener('click', () => {
            changePassModal.style.display = 'flex';
            document.getElementById('old-pass').value = '';
            document.getElementById('new-pass').value = '';
            document.getElementById('confirm-pass').value = '';
            passMsg.style.display = 'none';
        });

        cancelPassBtn.addEventListener('click', () => {
            changePassModal.style.display = 'none';
        });

        savePassBtn.addEventListener('click', () => {
            const oldPass = document.getElementById('old-pass').value;
            const newPass = document.getElementById('new-pass').value;
            const confirmPass = document.getElementById('confirm-pass').value;
            
            const currentUserStr = localStorage.getItem('sevenco_currentUser');
            if (!currentUserStr) {
                alert('Sesi Anda tidak lengkap. Mohon Log Out dan Log In kembali untuk menggunakan fitur ini.');
                return;
            }
            const currentUser = JSON.parse(currentUserStr);

            if (!oldPass || !newPass || !confirmPass) {
                passMsg.style.display = 'block';
                passMsg.style.color = '#ef4444';
                passMsg.textContent = 'Semua kolom harus diisi!';
                return;
            }

            if (oldPass !== currentUser.password) {
                passMsg.style.display = 'block';
                passMsg.style.color = '#ef4444';
                passMsg.textContent = 'Password lama salah!';
                return;
            }

            if (newPass !== confirmPass) {
                passMsg.style.display = 'block';
                passMsg.style.color = '#ef4444';
                passMsg.textContent = 'Konfirmasi password tidak cocok!';
                return;
            }

            // Save to localStorage map
            let customPasswords = JSON.parse(localStorage.getItem('sevenco_custom_passwords') || '{}');
            customPasswords[currentUser.email] = newPass;
            localStorage.setItem('sevenco_custom_passwords', JSON.stringify(customPasswords));

            // Update current user session
            currentUser.password = newPass;
            localStorage.setItem('sevenco_currentUser', JSON.stringify(currentUser));

            passMsg.style.display = 'block';
            passMsg.style.color = '#10b981'; // green
            passMsg.textContent = 'Password berhasil diubah!';

            setTimeout(() => {
                changePassModal.style.display = 'none';
            }, 1500);
        });
    }

    // ——————————————————————————————————————————
    // Dashboard — Role Restrictions
    // ——————————————————————————————————————————
    if (isDashboard) {
        const currentUserStr = localStorage.getItem('sevenco_currentUser');
        if (currentUserStr) {
            try {
                const currentUser = JSON.parse(currentUserStr);
                const mgmtCard = document.getElementById('card-usermgmt');
                const reportCard = document.getElementById('card-report');
                const creatorKpiCard = document.getElementById('card-creator-kpi');

                if (currentUser.role === 'management') {
                    // Management: semua laporan & KPI Konten & ROI terpusat di kinerja-sevenco/
                    if (creatorKpiCard) creatorKpiCard.style.display = 'none';
                    if (reportCard) {
                        const titleEl = reportCard.querySelector('.card-title');
                        if (titleEl) titleEl.textContent = 'Dashboard Management & KPI';
                    }
                } else {
                    // Karyawan / Crew: 1 platform simpel di creator-kpi/ (KPI Konten + Laporan Harian)
                    if (mgmtCard) mgmtCard.style.display = 'none';
                    if (reportCard) reportCard.style.display = 'none';
                }
            } catch (e) {
                console.error("Gagal parse sevenco_currentUser", e);
            }
        }
    }

    // ——————————————————————————————————————————
    // Dashboard — Welcome toast
    // ——————————————————————————————————————————

    if (isDashboard && user) {
        setTimeout(() => {
            showToast('👋 Selamat datang, ' + user + '!', 'success');
        }, 400);
    }

    // ——————————————————————————————————————————
    // Dashboard — User Management
    // ——————————————————————————————————————————
    
    window.openUserMgmtModal = function() {
        const modal = document.getElementById('userMgmtModal');
        if (!modal) return;
        modal.style.display = 'flex';
        
        // Populate user list
        const listEl = document.getElementById('user-list');
        if (listEl) {
            listEl.innerHTML = '<div style="padding:10px;text-align:center;">Memuat data...</div>';
            
            if (!supabase) {
                listEl.innerHTML = '<div style="color:red;padding:10px;text-align:center;">Supabase client gagal dimuat.</div>';
                return;
            }

            supabase.from('sevenco_users').select('*').order('name', { ascending: true })
                .then(({ data: users, error }) => {
                    if (error) throw error;
                    listEl.innerHTML = '';
                    if (!users || users.length === 0) {
                        listEl.innerHTML = '<div style="padding:10px;text-align:center;">Belum ada user.</div>';
                        return;
                    }
                    users.forEach(u => {
                        const div = document.createElement('div');
                        div.style.padding = '8px';
                        div.style.borderBottom = '1px solid #e5e7eb';
                        div.style.fontSize = '0.9rem';
                        div.style.display = 'flex';
                        div.style.justifyContent = 'space-between';
                        div.style.alignItems = 'center';
                        
                        const infoDiv = document.createElement('div');
                        infoDiv.innerHTML = `<strong>${u.name}</strong> (${u.role}) - ${u.divisi}<br><span style="color:#6b7280">${u.email}</span>`;
                        
                        const delBtn = document.createElement('button');
                        delBtn.textContent = 'Hapus';
                        delBtn.style.padding = '4px 8px';
                        delBtn.style.background = '#ef4444';
                        delBtn.style.color = 'white';
                        delBtn.style.border = 'none';
                        delBtn.style.borderRadius = '4px';
                        delBtn.style.cursor = 'pointer';
                        delBtn.style.fontSize = '0.8rem';
                        delBtn.onclick = function() { window.deleteUser(u.email); };
                        
                        div.appendChild(infoDiv);
                        div.appendChild(delBtn);
                        listEl.appendChild(div);
                    });
                })
                .catch(err => {
                    console.error("Gagal load user:", err);
                    listEl.innerHTML = '<div style="color:red;padding:10px;text-align:center;">Gagal memuat data user.</div>';
                });
        }
    };

    window.deleteUser = function(email) {
        if (!confirm('Yakin ingin menghapus user ' + email + '?')) return;
        
        const msgEl = document.getElementById('add-user-msg');
        
        if (!supabase) {
            msgEl.textContent = 'Supabase gagal dimuat.';
            msgEl.style.color = '#ef4444';
            return;
        }

        supabase.from('sevenco_users').delete().eq('email', email)
        .then(({ error }) => {
            if (error) throw error;
            msgEl.textContent = 'User berhasil dihapus!';
            msgEl.style.color = '#10b981';
            openUserMgmtModal(); // re-render list
        })
        .catch(err => {
            console.error(err);
            msgEl.textContent = 'Terjadi kesalahan saat menghapus.';
            msgEl.style.color = '#ef4444';
        });
    };

    window.addNewUser = function() {
        const name = document.getElementById('new-user-name').value.trim();
        const email = document.getElementById('new-user-email').value.trim();
        const password = document.getElementById('new-user-password').value.trim();
        let divisi = document.getElementById('new-user-divisi').value.trim();
        if (divisi === 'Lainnya') {
            divisi = document.getElementById('new-user-divisi-lain').value.trim();
        }
        const role = document.getElementById('new-user-role').value;
        const msgEl = document.getElementById('add-user-msg');
        
        if (!name || !email || !password || !divisi) {
            msgEl.textContent = 'Semua kolom harus diisi!';
            msgEl.style.color = '#ef4444';
            return;
        }

        const newUser = { email, password, name, divisi, role };
        
        const btn = document.getElementById('add-user-btn');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
        
        if (!supabase) {
            msgEl.textContent = 'Supabase gagal dimuat.';
            msgEl.style.color = '#ef4444';
            btn.disabled = false;
            btn.textContent = 'Tambah User';
            return;
        }

        // Cek email eksis
        supabase.from('sevenco_users').select('email').eq('email', email).then(({data: existing}) => {
            if (existing && existing.length > 0) {
                msgEl.textContent = 'Email sudah terdaftar.';
                msgEl.style.color = '#ef4444';
                btn.disabled = false;
                btn.textContent = 'Tambah User';
            } else {
                return supabase.from('sevenco_users').insert([newUser]).then(({error}) => {
                    if (error) throw error;
                    msgEl.textContent = 'User berhasil ditambahkan!';
                    msgEl.style.color = '#10b981';
                    
                    openUserMgmtModal(); // re-render list
                    
                    // Clear form
                    document.getElementById('new-user-name').value = '';
                    document.getElementById('new-user-email').value = '';
                    document.getElementById('new-user-password').value = '';
                    document.getElementById('new-user-divisi').value = 'Manajemen';
                    document.getElementById('new-user-divisi-lain').value = '';
                    document.getElementById('new-user-divisi-lain').style.display = 'none';
                    
                    btn.disabled = false;
                    btn.textContent = 'Tambah User';
                });
            }
        }).catch(err => {
            console.error(err);
            msgEl.textContent = 'Terjadi kesalahan sistem.';
            msgEl.style.color = '#ef4444';
            btn.disabled = false;
            btn.textContent = 'Tambah User';
        });
    };

})();
