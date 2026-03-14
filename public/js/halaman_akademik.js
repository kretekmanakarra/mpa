document.addEventListener('DOMContentLoaded', function() {
    fetch('../../api/get_akademik_categories.php')
        .then(response => response.json())
        .then(categories => {
            const container = document.getElementById('category-container');
            if (container) {
                container.innerHTML = categories.map((cat, index) => {
                    const delay = index * 100;
                    const disabled_class = (cat.link === '#') ? 'opacity-50 cursor-not-allowed' : '';
                    const link_href = (cat.link === '#') ? '#' : cat.link;

                    return `
                        <div class="pro-card p-8 flex flex-col items-start stagger-load ${disabled_class}" style="animation-delay: ${delay}ms">
                            <div class="w-14 h-14 mb-6 rounded-2xl flex items-center justify-center ${cat.color} text-2xl">
                                ${cat.icon}
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">${cat.title}</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-8">${cat.desc}</p>
                            <a href="${link_href}" class="mt-auto inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                                Mulai Latihan
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    `;
                }).join('');
            }
        })
        .catch(error => console.error('Error fetching categories:', error));
});
