document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const view = urlParams.get('view');
    const mainContent = document.getElementById('main-content');
    const backButton = document.getElementById('back-button');
    const backButtonText = document.getElementById('back-button-text');

    if (backButton && backButtonText) {
        backButton.href = view ? 'kategori_kepribadian.php' : 'pilihan_modul.php';
        backButtonText.textContent = view ? ' KEMBALI KE KATEGORI' : ' KEMBALI KE DASHBOARD';
    }

    if (view) {
        fetch(`../../api/get_paket_kepribadian.php?view=${view}`)
            .then(response => response.json())
            .then(packages => {
                let packageHTML = '';
                if (packages.length > 0) {
                    packageHTML = packages.map(pkg => `
                        <div class="premium-card flex flex-col h-full group">
                            <div class="icon-box bg-slate-50 text-slate-400 mb-8 transition-colors group-hover:bg-orange-50 group-hover:text-orange-600">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-3 tracking-tight">${pkg.nama_paket}</h2>
                            <p class="text-slate-500 text-sm flex-grow mb-8 leading-relaxed">${pkg.deskripsi}</p>
                            <div class="pt-6 border-t border-slate-50">
                                <a href="${pkg.link}" class="btn-start w-full py-4 flex items-center justify-center gap-3 shadow-lg shadow-slate-100 uppercase tracking-tighter text-xs">
                                    KERJAKAN PAKET <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    `).join('');
                } else {
                    packageHTML = `
                        <div class="col-span-full py-32 text-center border-2 border-dashed border-slate-200 rounded-[3rem] bg-white">
                            <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-user-lock text-orange-200 text-4xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 tracking-tight">Akses Paket Terkunci</h3>
                            <p class="text-slate-400 mt-2 max-w-xs mx-auto text-sm font-medium">Modul kepribadian belum diaktifkan oleh Admin. Silakan hubungi pusat bantuan untuk aktivasi.</p>
                        </div>
                    `;
                }
                mainContent.innerHTML = `
                    <header class="mb-12">
                        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Modul <span class="text-orange-500">Kepribadian</span> ${view.charAt(0).toUpperCase() + view.slice(1)}</h1>
                        <p class="text-slate-500 mt-2 font-medium">Daftar paket simulasi yang diizinkan untuk akun Anda.</p>
                    </header>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">${packageHTML}</div>
                `;
            });
    } else {
        fetch('../../api/get_jenjang_kepribadian.php')
            .then(response => response.json())
            .then(cards => {
                mainContent.innerHTML = `
                    <header class="mb-12 border-l-4 border-orange-500 pl-6">
                        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight uppercase">Tes <span class="text-orange-500">Kepribadian</span></h1>
                        <p class="text-slate-500 text-sm mt-1 font-medium">Evaluasi Profil Karakter dan Kesiapan Mental Seleksi</p>
                    </header>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="premium-card ${cards.akpol2 !== 'aktif' ? 'disabled-state' : 'cursor-pointer'}" 
                             onclick="${cards.akpol2 === 'aktif' ? `location.href='#'` : ''}">
                            <div class="flex justify-between items-start mb-6">
                                <div class="icon-box bg-orange-50 text-orange-600"><i class="fas fa-user-tie"></i></div>
                                <span class="text-[10px] font-black px-4 py-1.5 rounded-full ${cards.akpol2 === 'aktif' ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-400'}">
                                    ${cards.akpol2 === 'aktif' ? 'READY' : 'LOCKED'}
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">AKPOL</h2>
                            <p class="text-sm text-slate-500 leading-relaxed">Profil kepemimpinan dan integritas calon Perwira Polri.</p>
                        </div>
                        <div class="premium-card ${cards.bintara2 !== 'aktif' ? 'disabled-state' : 'cursor-pointer'}" 
                             onclick="${cards.bintara2 === 'aktif' ? `location.href='?view=bintara'` : ''}">
                            <div class="flex justify-between items-start mb-6">
                                <div class="icon-box bg-amber-50 text-amber-600"><i class="fas fa-heart-pulse"></i></div>
                                <span class="text-[10px] font-black px-4 py-1.5 rounded-full ${cards.bintara2 === 'aktif' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-400'}">
                                    ${cards.bintara2 === 'aktif' ? 'READY' : 'LOCKED'}
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">BINTARA</h2>
                            <p class="text-sm text-slate-500 leading-relaxed">Stabilitas emosi dan penyesuaian diri Bintara PTU & Brimob.</p>
                        </div>
                        <div class="premium-card ${cards.tamtama2 !== 'aktif' ? 'disabled-state' : 'cursor-pointer'}" 
                             onclick="${cards.tamtama2 === 'aktif' ? `location.href='#'` : ''}">
                            <div class="flex justify-between items-start mb-6">
                                <div class="icon-box bg-yellow-50 text-yellow-600"><i class="fas fa-fingerprint"></i></div>
                                <span class="text-[10px] font-black px-4 py-1.5 rounded-full ${cards.tamtama2 === 'aktif' ? 'bg-yellow-100 text-yellow-600' : 'bg-slate-100 text-slate-400'}">
                                    ${cards.tamtama2 === 'aktif' ? 'READY' : 'LOCKED'}
                                </span>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">TAMTAMA</h2>
                            <p class="text-sm text-slate-500 leading-relaxed">Penilaian karakter dasar dan loyalitas jenjang Tamtama.</p>
                        </div>
                    </div>
                `;
            });
    }
});
