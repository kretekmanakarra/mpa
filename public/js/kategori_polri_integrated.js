'''
document.addEventListener('DOMContentLoaded', async () => {
    const response = await fetch('../../api/integrated_dashboard.php');
    const data = await response.json();

    if (data.error) {
        window.location.href = 'login_user.php';
        return;
    }

    renderHeader(data.user);
    renderNavigation(data.user);
    renderMainContent(data);
});

function renderHeader(user) {
    const packagePill = document.getElementById('user-package-pill');
    if (packagePill) {
        packagePill.innerHTML = `
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-widest leading-none">
                Paket: <span class="text-slate-800">${user.package}</span>
            </p>
        `;
    }
}

function renderNavigation(user) {
    const navContainer = document.getElementById('main-navigation');
    navContainer.innerHTML = `
        <button onclick="openTab('utama')" id="btn-utama" class="tab-btn nav-active px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Overview</button>
        <button onclick="openTab('akademik')" id="btn-akademik" class="tab-btn ${!user.has_akademik ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800'} px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Akademik</button>
        <button onclick="openTab('psikologi')" id="btn-psikologi" class="tab-btn ${!user.has_psikologi ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800'} px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Psikologi</button>
        <button onclick="openTab('lainnya')" id="btn-lainnya" class="tab-btn ${!user.has_lainnya ? 'opacity-40 cursor-not-allowed' : 'bg-transparent text-slate-500 hover:bg-slate-100/50 hover:text-slate-800'} px-8 py-3.5 rounded-3xl font-bold text-xs md:text-sm uppercase tracking-wide transition-all duration-300">Lainnya</button>
    `;
}

function renderMainContent(data) {
    const mainContainer = document.getElementById('main-content-area');
    mainContainer.innerHTML = `
        ${renderOverviewTab(data.user)}
        ${renderAkademikTab(data)}
        ${renderPsikologiTab(data)}
        ${renderLainnyaTab(data)}
    `;
    openTab('utama');
}

function renderOverviewTab(user) {
    const renderCard = (id, title, icon, color, description, hasAccess) => `
        <div onclick="${hasAccess ? `openTab('${id}')` : ''}" class="relative bg-white/70 backdrop-blur-2xl p-10 rounded-[2.5rem] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(${color.shadow},0.15)] hover:-translate-y-2 transition-all duration-500 cursor-pointer group overflow-hidden ${!hasAccess ? 'locked-card' : ''}">
            ${!hasAccess ? `<div class="absolute top-8 right-8 bg-slate-900/5 backdrop-blur-md text-slate-500 text-[10px] font-bold px-4 py-2 rounded-full border border-slate-200/50 z-10 uppercase tracking-widest"><i class="fas fa-lock mr-1.5"></i> Locked</div>` : ''}
            <div class="w-20 h-20 bg-gradient-to-br from-${color.name}-50 to-${color.name}-100/50 text-${color.name}-600 rounded-[1.5rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 group-hover:bg-${color.name}-600 group-hover:text-white transition-all duration-500 shadow-inner">
                <i class="fas ${icon}"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 mb-4 group-hover:text-${color.name}-600 transition-colors duration-300 tracking-tight">${title}</h2>
            <p class="text-slate-500 text-sm mb-10 leading-relaxed">${description}</p>
            <div class="flex items-center text-sm font-bold text-${color.name}-600 opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                Akses Modul <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1.5 transition-transform duration-300"></i>
            </div>
        </div>
    `;

    return `
        <div id="utama" class="tab-content">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
                    Platform <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">Simulasi CAT</span>
                </h1>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto font-medium leading-relaxed">Persiapkan diri Anda dengan sistem evaluasi cerdas yang terintegrasi standar nasional.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                ${renderCard('akademik', 'Akademik', 'fa-book-open', {name: 'blue', shadow: '59,130,246'}, 'Materi komprehensif mencakup Pengetahuan Umum, Wawasan Kebangsaan, Matematika, dan Bahasa Inggris.', user.has_akademik)}
                ${renderCard('psikologi', 'Psikologi', 'fa-brain', {name: 'indigo', shadow: '99,102,241'}, 'Simulasi evaluasi psikometrik mendalam meliputi uji kecerdasan, kecermatan, dan kepribadian adaptif.', user.has_psikologi)}
                ${renderCard('lainnya', 'Menu Khusus', 'fa-layer-group', {name: 'amber', shadow: '245,158,11'}, 'Akses pendukung tambahan seperti Passhand interaktif, Mental Ideologi, PMK, dan Mode Belajar Mandiri.', user.has_lainnya)}
            </div>
        </div>
    `;
}

function renderAkademikTab(data) {
    if (!data.user.has_akademik) return '<div id="akademik" class="tab-content"></div>';
    
    const akademikConfig = {
        'pengetahuan_umum': { title: 'Pengetahuan Umum', icon: 'fa-globe', color: 'blue' },
        'wawasan_kebangsaan': { title: 'Wawasan Kebangsaan', icon: 'fa-shield-halved', color: 'emerald' },
        'matematika': { title: 'Matematika', icon: 'fa-calculator', color: 'indigo' },
        'bahasa_inggris': { title: 'Bahasa Inggris', icon: 'fa-language', color: 'rose' }
    };
    
    const paketConfig = {
        1: 'Dasar', 2: 'Menengah', 3: 'Premium', 4: 'Eksklusif', 5: 'Final Master'
    };

    let content = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">';
    for (const key in data.akademik) {
        const kat = akademikConfig[key];
        const is_off_card = data.cards[key.toUpperCase()] == 0;
        const title = data.menu_names[kat.title] || kat.title;

        let paketLinks = '';
        data.akademik[key].forEach(paket => {
            const is_locked = !paket.has_access || is_off_card;
            const link = is_locked ? 'javascript:void(0)' : `latihan.php?kategori=${key}&paket=${paket.id}`;
            const clickAction = is_locked ? `alert('Paket terkunci. Silakan hubungi admin untuk aktivasi modul ini.')` : '';
            
            paketLinks += `
                <a href="${link}" onclick="${clickAction}"
                   class="group relative flex items-center justify-between p-4 rounded-2xl border transition-all duration-300 overflow-hidden 
                   ${is_locked ? 'bg-slate-50 border-slate-100 cursor-not-allowed opacity-75' : `bg-white/50 border-white hover:border-${kat.color}-200 hover:bg-white hover:shadow-lg hover:shadow-${kat.color}-500/10`}">
                    
                    ${!is_locked ? `<div class="absolute inset-0 bg-gradient-to-r from-${kat.color}-50/0 via-${kat.color}-50/0 to-${kat.color}-50/40 opacity-0 group-hover:opacity-100 transition-opacity"></div>` : ''}

                    <div class="relative flex items-center gap-3 z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center transition-colors ${is_locked ? 'bg-slate-200 text-slate-400' : `bg-${kat.color}-50 text-${kat.color}-500 group-hover:bg-${kat.color}-500 group-hover:text-white`}">
                            ${is_locked ? '<i class="fas fa-lock text-[10px]"></i>' : `<span class="text-xs font-bold">${paket.id}</span>`}
                        </div>
                        <span class="text-[13px] font-bold transition-colors ${is_locked ? 'text-slate-400' : `text-slate-700 group-hover:text-${kat.color}-700`}">Paket: ${paketConfig[paket.id]}</span>
                    </div>
                    <i class="fas ${is_locked ? 'fa-lock text-slate-300' : `fa-chevron-right text-slate-300 group-hover:text-${kat.color}-500 group-hover:translate-x-1`} text-xs transition-all relative z-10"></i>
                </a>
            `;
        });
        
        content += `
            <div class="relative bg-white/70 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white shadow-sm hover:shadow-xl transition-all duration-500 ${is_off_card ? 'locked-card' : ''}">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-14 h-14 rounded-[1.2rem] bg-gradient-to-br from-${kat.color}-50 to-${kat.color}-100 flex items-center justify-center text-${kat.color}-600 shadow-inner">
                        <i class="fas ${kat.icon} text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-800 tracking-tight leading-tight">${title.replace(' ', '<br>')}</h3>
                </div>
                <div class="space-y-3">${paketLinks}</div>
            </div>
        `;
    }
    content += '</div>';

    return `
        <div id="akademik" class="tab-content">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 tracking-tight">Kategori <span class="text-blue-600">Akademik</span></h1>
                <p class="text-slate-500 font-medium max-w-xl mx-auto">Pilih mata pelajaran yang ingin Anda evaluasi hari ini.</p>
            </div>
            ${content}
        </div>
    `;
}

function renderPsikologiTab(data) {
    if (!data.user.has_psikologi) return '<div id="psikologi" class="tab-content"></div>';

    const renderPaket = (paket, color) => {
        const is_locked = !paket.has_access;
        return `
            <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group transition-all ${is_locked ? 'locked-item-old opacity-70' : `hover:border-${color}-300 hover:shadow-lg hover:shadow-${color}-500/10`}">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="font-bold text-slate-900 text-sm">${is_locked ? '<i class="fas fa-lock mr-2 text-slate-400"></i>' : ''}${paket.nama_paket}</h4>
                    ${!is_locked ? `<button onclick="location.href='${paket.link}'" class="bg-${color}-50 text-${color}-600 px-4 py-2 rounded-xl text-[10px] font-bold hover:bg-${color}-600 hover:text-white transition-all">MULAI</button>` : `<span class="text-[9px] font-black text-red-400 uppercase tracking-tighter bg-red-50 px-3 py-1.5 rounded-lg">Locked</span>`}
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">${paket.deskripsi}</p>
            </div>
        `;
    };

    const kecerdasanHtml = data.psikologi.kecerdasan.map(p => renderPaket(p, 'indigo')).join('');
    const kepribadianHtml = data.psikologi.kepribadian.map(p => renderPaket(p, 'amber')).join('');
    
    const tryoutData = {
        'MODUL TRYOUT TAMTAMA': { name: data.menu_names['TryOut Tamtama'] || 'TryOut Tamtama', link: 'tryout_kecerdasan_tamtama.php' },
        'MODUL TRYOUT BINTARA/AKPOL': { name: data.menu_names['TryOut Psikologi Bintara'] || 'TryOut Psikologi Bintara', link: 'tryout_psikologi.php' }
    };

    let tryoutHtml = '';
    for(const key in tryoutData){
        const is_off = data.cards[key] == 0;
        tryoutHtml += `
            <div class="premium-card-old p-8 ${is_off ? 'locked-card' : ''}" onclick="${is_off ? "alert('Modul Nonaktif')" : `location.href='${tryoutData[key].link}'`}">
                <h4 class="font-bold text-slate-900 mb-2">${tryoutData[key].name}</h4>
                <button class="w-full mt-auto py-3.5 ${is_off ? 'bg-slate-400' : 'bg-slate-900'} text-white rounded-xl text-[10px] font-bold uppercase tracking-wider">${is_off ? 'LOCKED' : 'MULAI UJIAN'}</button>
            </div>
        `;
    }

    return `
        <div id="psikologi" class="tab-content text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Eksplorasi <span class="text-indigo-600">Psikologi</span></h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-left mb-16">${tryoutHtml}</div>
            
            <div class="mb-16">
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 text-left mb-6">${data.menu_names['MODUL KECERMATAN'] || 'Modul Kecermatan'}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                     <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="font-bold text-slate-900 text-base">Angka Hilang</h4>
                            <button onclick="location.href='kecermatan_angka_pro.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">Uji fokus numerik instan untuk mengukur kecepatan reaksi angka.</p>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="font-bold text-slate-900 text-base">Huruf Hilang</h4>
                            <button onclick="location.href='kecermatan.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">Ketajaman mata terhadap alfabet dan pengenalan karakter cepat.</p>
                    </div>
                    <div class="bg-white p-6 rounded-[2rem] border shadow-sm flex flex-col group hover:border-rose-300 hover:shadow-lg hover:shadow-rose-500/10 transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="font-bold text-slate-900 text-base">Simbol Hilang</h4>
                            <button onclick="location.href='kecermatan_simbol_pro.php'" class="bg-rose-50 text-rose-600 px-5 py-2 rounded-xl text-[10px] font-bold hover:bg-rose-600 hover:text-white transition-all">MULAI</button>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">Fokus tinggi pada bentuk abstrak untuk menguji ketelitian visual.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 text-left">
                <div class="space-y-4">
                    <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 mb-6">${data.menu_names['MODUL KECERDASAN'] || 'Modul Kecerdasan'}</h2>
                    ${kecerdasanHtml}
                </div>
                <div class="space-y-4">
                    <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest px-4 mb-6">${data.menu_names['MODUL KEPRIBADIAN'] || 'Modul Kepribadian'}</h2>
                    ${kepribadianHtml}
                </div>
            </div>
        </div>
    `;
}

function renderLainnyaTab(data) {
    if (!data.user.has_lainnya) return '<div id="lainnya" class="tab-content"></div>';
    
    const passhandName = data.menu_names['PassHand'] || 'PassHand';
    const modeBelajarName = data.menu_names['Mode Belajar'] || 'Mode Belajar';

    return `
        <div id="lainnya" class="tab-content text-center">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Menu <span class="text-amber-500">Ekstra</span></h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="premium-card-old p-8 cursor-pointer rounded-[2.5rem]" onclick="location.href='halaman_passhand.php'">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-[1.2rem] flex items-center justify-center text-xl font-bold mb-6 shadow-lg shadow-blue-500/30">PS</div>
                    <h4 class="font-bold text-slate-900 text-lg mb-2">${passhandName}</h4>
                    <p class="text-sm text-slate-500 mb-6">Uji pengetahuan dengan sistem passhand interaktif.</p>
                </div>
                <div class="premium-card-old p-8 cursor-pointer rounded-[2.5rem]" onclick="location.href='pilih_mode_belajar.php'">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-[1.2rem] flex items-center justify-center text-xl font-bold mb-6 shadow-lg shadow-purple-500/30">MB</div>
                    <h4 class="font-bold text-slate-900 text-lg mb-2">${modeBelajarName}</h4>
                    <p class="text-sm text-slate-500 mb-6">Metode belajar mandiri yang adaptif dan terstruktur.</p>
                </div>
            </div>
        </div>
    `;
}

// Tab switching function
function openTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('nav-active');
        if (!b.classList.contains('opacity-40')) { // don't change style of disabled buttons
             b.classList.add('bg-transparent', 'text-slate-500');
        }
    });

    const targetContent = document.getElementById(tabId);
    if(targetContent) targetContent.classList.add('active');
    
    const targetButton = document.getElementById('btn-' + tabId);
    if(targetButton) {
        targetButton.classList.add('nav-active');
        targetButton.classList.remove('bg-transparent', 'text-slate-500');
    }

    if(tabId !== 'utama') {
        window.scrollTo({ top: 200, behavior: 'smooth' });
    }
}
''