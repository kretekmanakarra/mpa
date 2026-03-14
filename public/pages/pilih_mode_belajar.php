<!DOCTYPE html>
<html lang="id" ng-app="LearningApp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Mode Belajar - Professional Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .small-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 1.25rem;
            transition: all 0.4s ease;
            position: relative;
            z-index: 1;
        }

        .icon-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background: currentColor;
            opacity: 0.1;
            border-radius: 12px;
            z-index: -1;
        }

        .small-card:hover {
            transform: translateY(-5px);
            border-color: #3b82f6;
            box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.08);
        }

        .small-card:hover .icon-wrapper {
            background: #2563eb;
            color: #ffffff !important;
        }

        .header-accent {
            background: linear-gradient(to right, #3b82f6, #6366f1);
            height: 4px;
            width: 40px;
            border-radius: 2px;
        }

        /* Cloak untuk mencegah tampilan mentah {{ }} sebelum angular load */
        [ng-cloak] { display: none; }
    </style>
</head>

<body class="p-6 md:p-12 bg-slate-50 min-h-screen" ng-controller="ModeController" ng-cloak>

    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-16">
            <button ng-click="navigate('kategori_polri_integrated.php')" class="group flex items-center gap-3 text-xs font-bold text-slate-500 hover:text-blue-600 transition-all">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> KEMBALI
            </button>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 tracking-[0.3em] uppercase">Learning Module</p>
                <p class="text-[9px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded mt-1">PRO MODE</p>
            </div>
        </div>

        <header class="mb-12">
            <div class="header-accent mb-4"></div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight uppercase">Mode Belajar</h1>
            <p class="text-slate-500 text-sm mt-1 font-medium">Pilih fokus materi untuk mengoptimalkan persiapan Anda.</p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="small-card" 
                 ng-repeat="module in modules" 
                 ng-click="navigate(module.link)">
                
                <div class="icon-wrapper" ng-class="module.colorClass">
                    <i class="fas" ng-class="module.icon"></i>
                </div>
                
                <h2 class="text-lg font-bold text-slate-900 mb-2">{{ module.title }}</h2>
                <p class="text-[11px] text-slate-500 leading-relaxed mb-6">{{ module.description }}</p>
                
                <div class="mt-auto pt-4 border-t border-slate-50 flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        {{ module.category }} • {{ module.id }}
                    </span>
                    <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
                </div>
            </div>

        </div>

        <footer class="mt-20 text-center pb-10">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">&copy; 2026 Manakarra Assessment System</p>
        </footer>
    </div>

    <script>
        var app = angular.module('LearningApp', []);

        app.controller('ModeController', function($scope, $window) {
            // Data modul dipindahkan ke array of objects
            $scope.modules = [
                {
                    id: 'Modul 01',
                    title: 'Pengetahuan Kepolisian',
                    description: 'Pendalaman wawasan mengenai struktur, tugas, dan fungsi kepolisian di Indonesia.',
                    category: 'Wawasan',
                    icon: 'fa-building-shield',
                    colorClass: 'text-blue-600',
                    link: 'mode_belajar_pengetahuan_kepolisian.php'
                },
                {
                    id: 'Modul 02',
                    title: 'Kemampuan Analitik',
                    description: 'Latihan pemecahan masalah kompleks, logika deduktif, dan analisis pola data.',
                    category: 'Logika',
                    icon: 'fa-magnifying-glass-chart',
                    colorClass: 'text-indigo-600',
                    link: 'mode_belajar_kemampuan_analitik.php'
                },
                {
                    id: 'Modul 03',
                    title: 'TKA (Pancasila)',
                    description: 'Uji pemahaman ideologi negara, sejarah perjuangan, dan nilai-nilai luhur Pancasila.',
                    category: 'Ideologi',
                    icon: 'fa-landmark',
                    colorClass: 'text-emerald-600',
                    link: 'mode_belajar_tka.php'
                }
            ];

            // Fungsi navigasi
            $scope.navigate = function(url) {
                $window.location.href = url;
            };
        });
    </script>
</body>
</html>