document.addEventListener('DOMContentLoaded', () => {
    fetchHistoryData('tryout'); // Load initial tab
    setupTabSwitching();
});

let chartInstance = null;

async function fetchHistoryData(type) {
    const container = document.getElementById(`tab-${type}-content`);
    container.innerHTML = '<div class="p-10 text-center">Memuat data...</div>'; // Loading state

    try {
        const response = await fetch(`../../api/history.php?type=${type}`);
        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }
        const data = await response.json();

        // Render header only on the first load (or if it hasn't been rendered)
        if (!document.getElementById('user-package').textContent) {
            renderHeader(data.user_info);
        }

        if (type === 'tryout') {
            renderTryoutHistory(data.history_data);
        } else if (type === 'kecermatan') {
            renderKecermatanHistory(data.history_data);
        }

    } catch (error) {
        console.error('Failed to fetch history data:', error);
        container.innerHTML = '<div class="p-10 text-center text-red-500">Gagal memuat data.</div>';
    }
}

function renderHeader(userInfo) {
    document.getElementById('user-package').textContent = userInfo.package;
    document.getElementById('user-expiry').textContent = `S/D: ${userInfo.expiry_date}`;
    document.getElementById('user-initial').textContent = userInfo.initial;
    const notifBadge = document.getElementById('notification-badge');
    if (userInfo.notification_count > 0) {
        notifBadge.textContent = userInfo.notification_count;
        notifBadge.classList.remove('hidden');
    }
}

function renderTryoutHistory(data) {
    const container = document.getElementById('tab-to-content');
    if (!data || data.length === 0) {
        container.innerHTML = '<div class="py-20 text-center border-2 border-dashed rounded-3xl bg-white"><p>Tidak ada riwayat Try Out ditemukan.</p></div>';
        return;
    }

    container.innerHTML = data.map(item => {
        const isLulus = item.lulus;
        const color = isLulus ? 'emerald' : 'rose';
        return `
            <div class="bg-white border p-5 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <h4 class="font-bold text-slate-700 uppercase italic">${item.kategori}</h4>
                    <p class="text-xs text-slate-400">${new Date(item.waktu).toLocaleString('id-ID')}</p>
                </div>
                <div class="flex gap-6 items-center">
                    <span class="px-3 py-1 rounded-full text-xs font-black bg-${color}-50 text-${color}-600">${isLulus ? 'Lulus' : 'Gagal'}</span>
                    <div class="bg-slate-50 px-4 py-2 rounded-xl text-right">
                        <p class="text-xs font-black text-slate-400">Skor</p>
                        <p class="text-xl font-black text-indigo-600">${item.skor}</p>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function renderKecermatanHistory(data) {
    const container = document.getElementById('tab-kecermatan-content');
     if (!data || data.length === 0) {
        container.innerHTML = '<div class="py-20 text-center border-2 border-dashed rounded-3xl bg-white"><p>Tidak ada riwayat Kecermatan ditemukan.</p></div>';
        return;
    }
    
    container.innerHTML = `
        <div class="bg-white rounded-[2rem] border shadow-sm overflow-hidden">
            <table class="w-full text-left"><thead>...</thead><tbody>
                ${data.map((row, index) => `
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-6 py-5">${index + 1}</td>
                        <td class="px-6 py-5 font-bold">${row.paket_soal}</td>
                        <td class="px-6 py-5 text-center font-black text-indigo-600">${row.skor_akhir}</td>
                        <td class="px-6 py-5 text-center">
                            <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-xs">SPD: ${row.kecepatan}</span>
                            <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded text-xs">ACC: ${row.ketelitian}%</span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <button onclick='openKecermatanModal(${JSON.stringify(row)})' class="bg-slate-900 text-white px-5 py-2 rounded-xl text-xs font-bold">Detail</button>
                        </td>
                    </tr>
                `).join('')}
            </tbody></table>
        </div>
    `;
}

function setupTabSwitching() {
    const tabs = { to: document.getElementById('btn-to'), kecermatan: document.getElementById('btn-kecermatan') };
    Object.keys(tabs).forEach(key => {
        tabs[key].addEventListener('click', () => {
            // Update active button style
            Object.values(tabs).forEach(btn => btn.classList.remove('tab-active', 'text-indigo-600'));
            tabs[key].classList.add('tab-active', 'text-indigo-600');

            // Show/hide content
            document.getElementById('tab-to').classList.toggle('hidden', key !== 'to');
            document.getElementById('tab-kecermatan').classList.toggle('hidden', key !== 'kecermatan');
            
            fetchHistoryData(key);
        });
    });
}

function openKecermatanModal(data) {
    document.getElementById('modalDetail').classList.remove('hidden');
    // Populate modal fields
    document.getElementById('m-paket').innerText = data.paket_soal;
    document.getElementById('m-final-score').innerText = `${data.skor_akhir}%`; // Assuming the score is a percentage
    
    renderKecermatanChart(data); 
}

function closeKecermatanModal() {
    document.getElementById('modalDetail').classList.add('hidden');
    if(chartInstance) chartInstance.destroy();
}

function renderKecermatanChart(data) {
    const ctx = document.getElementById('detailChart').getContext('2d');
    if (chartInstance) chartInstance.destroy();

    const detailLajur = JSON.parse(data.detail_lajur || '[]');
    const labels = detailLajur.map((_, i) => `Lajur ${i + 1}`);
    const benarData = detailLajur.map(l => l.benar);
    const salahData = detailLajur.map(l => l.terjawab - l.benar);

    chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Benar', data: benarData, borderColor: '#10b981', tension: 0.3 },
                { label: 'Salah', data: salahData, borderColor: '#f43f5e', tension: 0.3 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
}
