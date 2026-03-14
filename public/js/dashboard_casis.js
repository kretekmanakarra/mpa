document.addEventListener('DOMContentLoaded', () => {
    initializeDashboard();
    setupEventListeners();
});

// --- State Management ---
let userData = {};
let dashboardStats = {};
let historyCache = {
    psikologi: null,
    akademik: null,
    kecermatan: null
};

// --- Initialization ---
async function initializeDashboard() {
    try {
        // Fetch initial core data in parallel
        const [userRes, statsRes] = await Promise.all([
            fetch('../../api/user/profile.php'),
            fetch('../../api/dashboard/stats.php')
        ]);

        if (!userRes.ok || !statsRes.ok) {
            if (userRes.status === 401 || statsRes.status === 401) {
                window.location.href = 'login_user.php?pesan=sesi_berakhir';
            }
            throw new Error(`Initial data fetch failed`);
        }

        userData = await userRes.json();
        dashboardStats = await statsRes.json();

        // Render initial view
        renderHeader(userData, dashboardStats);
        renderMainDashboard(userData, dashboardStats.referral);
        renderProfileSection(userData, dashboardStats.rank_tiers);
        
        // Activate the default section
        switchSection('dashboard');

    } catch (error) {
        console.error("Dashboard initialization failed:", error);
        document.getElementById('content-root').innerHTML = 
            '<div class="text-center p-20">Gagal memuat data penting. Silakan refresh halaman.</div>';
    }
}

// --- Event Listeners ---
function setupEventListeners() {
    // Main navigation
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const section = e.currentTarget.getAttribute('data-section');
            if (section) switchSection(section);
        });
    });

    // History tabs navigation
    document.querySelectorAll('.history-tab-button').forEach(button => {
        button.addEventListener('click', async (e) => {
            const type = e.currentTarget.getAttribute('data-history-type');
            await switchHistoryTab(type);
        });
    });

    // Profile edit form
    const profileForm = document.getElementById('profile-edit-form');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }
    document.getElementById('edit-profile-btn')?.addEventListener('click', () => toggleEditMode(true));
    document.getElementById('cancel-edit-btn')?.addEventListener('click', () => toggleEditMode(false));

    // Theme toggle
    const themeToggle = document.getElementById('theme-toggle-btn');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
        // Set initial theme icon
        updateThemeIcon(localStorage.getItem('theme') || 'light');
    }
}

// --- Rendering Functions ---
function renderHeader(user, stats) {
    const rank = stats.current_rank;
    document.getElementById('header-username').textContent = user.username;
    document.getElementById('header-rank-name').textContent = `PANGKAT: ${rank.nama}`;
    document.getElementById('header-rank-image').src = rank.img;
    
    const notifBadge = document.getElementById('notification-badge');
    if (stats.new_notifications > 0) {
        notifBadge.textContent = stats.new_notifications;
        notifBadge.classList.remove('hidden');
    } else {
        notifBadge.classList.add('hidden');
    }
}

function renderMainDashboard(user, referral) {
    document.getElementById('balance').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(referral.balance)}`;
    document.getElementById('referral-code').textContent = user.referral_code;
    document.getElementById('referral-count').textContent = referral.count;
    document.getElementById('referral-progress').style.width = `${(referral.progress / 10) * 100}%`;
    document.getElementById('referral-progress-text').textContent = `PROGRES: ${referral.progress}/10`;

    document.getElementById('account-package').textContent = user.package;
    document.getElementById('account-expiry').textContent = user.expiry_date;
    document.getElementById('casis-id').textContent = `ID_CASIS: ${String(user.id).padStart(6, '0')}`;
}

function renderProfileSection(user, ranks) {
    const userRank = ranks.find(r => user.elo_rating >= r.min && user.elo_rating <= r.max) || ranks[0];
    const eloTier = { min: userRank.min, max: userRank.max === 9999 ? userRank.min + 500 : userRank.max + 1 };
    const eloProgress = eloTier.max > eloTier.min ? Math.min(100, ((user.elo_rating - eloTier.min) / (eloTier.max - eloTier.min)) * 100) : 100;

    // View mode
    document.getElementById('profile-username').textContent = user.username;
    document.getElementById('profile-rank-badge').className = `px-5 py-1.5 ${userRank.color} text-white text-[10px] font-black uppercase skew-x-[-20deg] shadow-lg`;
    document.getElementById('profile-rank-badge').textContent = userRank.nama;
    document.getElementById('profile-elo-rating').textContent = user.elo_rating;
    document.getElementById('profile-rank-image').src = userRank.img;
    document.getElementById('elo-progress-bar').style.width = `${eloProgress}%`;
    document.getElementById('elo-progress-bar').className = `h-full ${userRank.color} rounded-full`;
    document.getElementById('elo-tier-max-label').textContent = `${user.elo_rating} / ${eloTier.max} ELO`;
    document.getElementById('profile-email').textContent = user.email;
    document.getElementById('profile-phone').textContent = user.phone || '-';
    document.getElementById('profile-polda').textContent = user.polda || 'BELUM DITETAPKAN';
    document.getElementById('verification-date').textContent = `TERVERIFIKASI: ${user.join_date}`;

    // Edit mode prepopulation
    document.querySelector('#profile-edit-form [name="username"]').value = user.username;
    document.querySelector('#profile-edit-form [name="email"]').value = user.email;
    document.querySelector('#profile-edit-form [name="polda"]').value = user.polda;
}

function renderHistory(type, data) {
    if (type === 'psikologi') {
         // ... (render logic as before)
    } else if (type === 'akademik') {
         // ... (render logic as before)
    } else if (type === 'kecermatan') {
         // ... (render logic as before)
    }
}

// --- API & State Update Functions ---
async function handleProfileUpdate(e) {
    e.preventDefault();
    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData.entries());
    const notifElement = document.getElementById('update-notification');

    try {
        const response = await fetch('../../api/user/profile.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.messages?.join(', ') || 'Update gagal.');

        notifElement.textContent = result.message;
        notifElement.className = 'mb-8 px-8 py-4 rounded-xl text-[10px] font-black bg-emerald-50 text-emerald-700';
        
        // Refetch user data and re-render affected components
        userData = await (await fetch('../../api/user/profile.php')).json();
        renderHeader(userData, dashboardStats);
        renderProfileSection(userData, dashboardStats.rank_tiers);
        toggleEditMode(false);

    } catch (error) {
        notifElement.textContent = error.message;
        notifElement.className = 'mb-8 px-8 py-4 rounded-xl text-[10px] font-black bg-rose-50 text-rose-700';
    } finally {
        notifElement.style.display = 'block';
        setTimeout(() => notifElement.style.display = 'none', 5000);
    }
}

async function fetchHistory(type) {
    if (historyCache[type]) return historyCache[type]; // Use cache if available

    const historyContainer = document.getElementById(`history-content-${type}`);
    historyContainer.innerHTML = '<div class="p-20 text-center">Memuat data...</div>';

    try {
        const response = await fetch(`../../api/history/${type}.php`);
        if (!response.ok) throw new Error('Gagal memuat riwayat');
        const data = await response.json();
        historyCache[type] = data; // Cache the fetched data
        return data;
    } catch (error) {
        console.error(`Failed to fetch ${type} history:`, error);
        historyContainer.innerHTML = '<div class="p-20 text-center text-rose-500">Gagal memuat data.</div>';
        return null;
    }
}

// --- UI Control Functions ---
function switchSection(sectionId) {
    document.querySelectorAll('.content-section').forEach(sec => sec.classList.add('hidden'));
    document.getElementById(`section-${sectionId}`).classList.remove('hidden');

    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
    document.querySelector(`.nav-link[data-section="${sectionId}"]`).classList.add('active');

    const titles = { dashboard: 'Pusat Komando', profil: 'Profil Pengguna', riwayat: 'Arsip Data' };
    document.getElementById('header-title').textContent = titles[sectionId] || 'Dashboard';

    // If switching to history, activate the first tab by default
    if (sectionId === 'riwayat' && !document.querySelector('.history-tab-button.active')) {
        switchHistoryTab('psikologi');
    }
}

async function switchHistoryTab(type) {
    // Deactivate all tabs and content
    document.querySelectorAll('.history-tab-button').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.history-content').forEach(cont => cont.classList.add('hidden'));

    // Activate selected tab and content
    document.querySelector(`.history-tab-button[data-history-type="${type}"]`).classList.add('active');
    document.getElementById(`history-content-${type}`).classList.remove('hidden');

    // Fetch and render data if not cached
    const data = await fetchHistory(type);
    if (data) {
        renderHistory(type, data);
    }
}

function toggleEditMode(isEditing) {
    document.getElementById('view-profile-data').style.display = isEditing ? 'none' : 'block';
    document.getElementById('edit-profile-area').style.display = isEditing ? 'block' : 'none';
}

function toggleTheme() {
    const html = document.documentElement;
    const newTheme = html.classList.contains('dark') ? 'light' : 'dark';
    html.className = newTheme;
    localStorage.setItem('theme', newTheme);
    updateThemeIcon(newTheme);
}

function updateThemeIcon(theme) {
    const icon = document.getElementById('theme-icon');
    if (icon) {
        icon.className = theme === 'dark' ? 'fas fa-moon text-indigo-400' : 'fas fa-sun text-amber-500';
    }
}
