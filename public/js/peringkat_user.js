document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category') || 'akademik';
    
    fetchLeaderboardData(category);
    setActiveSidebar(category);
});

async function fetchLeaderboardData(category) {
    try {
        const response = await fetch(`../../api/leaderboard.php?category=${category}`);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const data = await response.json();
        renderLeaderboard(data, category);
    } catch (error) {
        console.error("Failed to fetch leaderboard data:", error);
        const tableBody = document.getElementById('leaderboard-body');
        tableBody.innerHTML = '<tr><td colspan="3" class="text-center p-10">Gagal memuat data peringkat.</td></tr>';
    }
}

function renderLeaderboard(data, category) {
    const tableBody = document.getElementById('leaderboard-body');
    tableBody.innerHTML = ''; // Clear existing rows

    if (data.leaderboard && data.leaderboard.length > 0) {
        data.leaderboard.forEach(user => {
            const row = document.createElement('tr');
            row.className = `hover:bg-slate-50/80 transition-all group ${user.is_me ? 'bg-indigo-50/40' : ''}`;
            
            let detailCells = '';
            if (category === 'akademik') {
                detailCells = `
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>PU: <strong>${(user.score_details.pu * 0.3).toFixed(2)}</strong></span></div>
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>WK: <strong>${(user.score_details.wk * 0.4).toFixed(2)}</strong></span></div>
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>MAT: <strong>${(user.score_details.num * 0.15).toFixed(2)}</strong></span></div>
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>ING: <strong>${(user.score_details.ing * 0.15).toFixed(2)}</strong></span></div>
                `;
            } else if (category === 'psikologi') {
                 detailCells = `
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>Kecerdasan: <strong>${(user.score_details.kecerdasan / 3).toFixed(2)}</strong></span></div>
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>Kepribadian: <strong>${(user.score_details.kepribadian / 3).toFixed(2)}</strong></span></div>
                    <div class="bg-white px-4 py-2 rounded-xl border"><span>Kecermatan: <strong>${(user.score_details.kecermatan / 3).toFixed(2)}</strong></span></div>
                `;
            }

            row.innerHTML = `
                <td class="px-10 py-10"><span class="rank-number font-black italic">#${user.rank}</span></td>
                <td class="px-6 py-10">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="font-extrabold text-slate-900 text-2xl capitalize">${user.username}</span>
                        ${user.is_me ? '<span class="bg-indigo-600 text-white text-xs px-3 py-1 rounded-full font-bold">SAYA</span>' : ''}
                    </div>
                    <div class="flex flex-wrap gap-3 text-sm">${detailCells}</div>
                </td>
                <td class="px-10 py-10 text-right text-5xl font-black text-slate-900 italic group-hover:text-indigo-600">${user.total_score.toFixed(2)}</td>
            `;
            tableBody.appendChild(row);
        });
    } else {
        tableBody.innerHTML = '<tr><td colspan="3" class="text-center p-10">Belum ada data peringkat untuk kategori ini.</td></tr>';
    }

    // Render user's own rank if available
    const userRankInfo = document.getElementById('user-rank-info');
    if (data.user_rank) {
        userRankInfo.innerHTML = `
            <div class="h-16 w-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-3xl font-black text-white">${data.user_rank.rank}</div>
            <div>
                <div class="text-xs font-black text-indigo-600 uppercase mb-1">Peringkat Anda</div>
                <div class="text-3xl font-black text-slate-900 italic">${data.user_rank.total_score.toFixed(2)} <span class="text-sm font-bold text-slate-400 not-italic">POIN</span></div>
            </div>
        `;
        userRankInfo.classList.remove('hidden');
    }
}

function setActiveSidebar(category) {
    document.querySelectorAll('.nav-link-premium').forEach(link => {
        link.classList.remove('active');
        if (link.href.includes(`category=${category}`)) {
            link.classList.add('active');
        }
    });
    
    //Also update the header title
    const title = document.getElementById('leaderboard-title');
    if(category === 'akademik'){
        title.innerHTML = 'Ranking Global <span class="text-indigo-600">Akademik</span>';
    } else {
        title.innerHTML = 'Ranking Global <span class="text-indigo-600">Psikologi</span>';
    }
}

function toggleSidebar() {
    document.getElementById('sidebar-main').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('hidden');
}
