document.addEventListener('DOMContentLoaded', () => {
    fetchModuleStatus();
    setupTabNavigation();
});

async function fetchModuleStatus() {
    try {
        const response = await fetch('../../api/module_options.php');
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const cardStatuses = await response.json();
        renderLainnyaTab(cardStatuses);
    } catch (error) {
        console.error("Failed to fetch module statuses:", error);
        // Optionally, disable all cards as a fallback
        renderLainnyaTab({}); 
    }
}

function renderLainnyaTab(statuses) {
    const cardsData = [
        {
            id: 'passhand-card',
            key: 'tryout_kecerdasan',
            href: 'halaman_passhand.php',
            icon: 'PS',
            iconBg: 'bg-blue-600',
            title: 'PassHand',
            description: 'Uji pengetahuan dengan passhand yang menantang!'
        },
        {
            id: 'ideologi-card',
            key: 'mental_ideologi',
            href: 'paket_wawasan_kebangsaan.php',
            icon: 'MI',
            iconBg: 'bg-green-500',
            title: 'Mental Ideologi',
            description: 'Tantang dirimu dengan materi ideologi!'
        },
        {
            id: 'pmk-card',
            key: 'pmk',
            href: 'paket_mtk.php',
            icon: 'PMK',
            iconBg: 'bg-yellow-500',
            title: 'PMK',
            description: 'Tantang dirimu dengan materi psikologi!' // Note: Description seems mismatched in original code
        },
        {
            id: 'mb-card',
            key: 'mb',
            href: 'pilih_mode_belajar.php',
            icon: 'MB',
            iconBg: 'bg-purple-500',
            title: 'Mode Belajar',
            description: 'Pilih metode belajar yang sesuai!'
        }
    ];

    const container = document.getElementById('lainnya-card-container');
    container.innerHTML = ''; // Clear existing

    cardsData.forEach(card => {
        const isEnabled = statuses[card.key] == 1;
        const cardElement = document.createElement('div');
        cardElement.className = `premium-card ${isEnabled ? 'cursor-pointer' : 'disabled'}`;
        
        if (isEnabled) {
            cardElement.onclick = () => location.href = card.href;
        }

        cardElement.innerHTML = `
            <div class="w-14 h-14 ${card.iconBg} text-white flex items-center justify-center rounded-2xl mb-6 text-xl font-bold">${card.icon}</div>
            <h3 class="text-xl font-bold text-slate-900">${card.title}</h3>
            <p class="text-slate-500 text-xs mt-2">${card.description}</p>
        `;
        container.appendChild(cardElement);
    });
}

function setupTabNavigation() {
    const tabs = {
        utama: document.getElementById('utama'),
        psikologi: document.getElementById('psikologi'),
        lainnya: document.getElementById('lainnya')
    };
    const buttons = {
        utama: document.getElementById('btn-utama'),
        psikologi: document.getElementById('btn-psikologi'),
        lainnya: document.getElementById('btn-lainnya')
    };

    Object.keys(buttons).forEach(key => {
        // Skip the 'akademik' button as it navigates away
        if (buttons[key]) {
            buttons[key].addEventListener('click', (e) => {
                // Prevent default for tab-switching buttons
                e.preventDefault();
                openTab(key, tabs, buttons);
            });
        }
    });
    
    // Set initial state
    openTab('utama', tabs, buttons);
}

function openTab(tabId, tabs, buttons) {
    // Hide all content sections
    Object.values(tabs).forEach(section => section.classList.remove('active'));
    // Show the target section
    if (tabs[tabId]) {
        tabs[tabId].classList.add('active');
    }

    // Reset all button styles
    Object.values(buttons).forEach(btn => {
        if (btn) {
            btn.classList.remove('nav-active');
            btn.classList.add('bg-transparent', 'text-slate-500');
        }
    });

    // Apply active style to the clicked button
    const activeButton = buttons[tabId];
    if (activeButton) {
        activeButton.classList.add('nav-active');
        activeButton.classList.remove('bg-transparent', 'text-slate-500');
    }
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
