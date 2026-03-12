<?php
session_start();
// Mengambil username asli dari session login
$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'Guest');

if ($nama_user == "Guest" || $nama_user == "") {
    header("Location: login_user.php");
    exit();
}

$inisial = strtoupper(substr($nama_user, 0, 1));
$elo_rating = isset($_SESSION['elo_rating']) ? (int)$_SESSION['elo_rating'] : 1000;
$level_casis = isset($_SESSION['level_casis']) ? $_SESSION['level_casis'] : 'Sentinel';

// Logika warna pangkat untuk header profil (Tema Neon Taktikal)
$rank_color_class = "text-slate-400 border-slate-400/50 shadow-[0_0_15px_rgba(148,163,184,0.3)]"; // Sentinel
$accent_color = "slate";
if ($elo_rating >= 1200 && $elo_rating < 1500) { $rank_color_class = "text-emerald-400 border-emerald-400/50 shadow-[0_0_15px_rgba(52,211,153,0.3)]"; $accent_color = "emerald"; } // Striker
elseif ($elo_rating >= 1500 && $elo_rating < 1800) { $rank_color_class = "text-blue-400 border-blue-400/50 shadow-[0_0_15px_rgba(96,165,250,0.3)]"; $accent_color = "blue"; } // Vanguard
elseif ($elo_rating >= 1800 && $elo_rating < 2100) { $rank_color_class = "text-purple-400 border-purple-400/50 shadow-[0_0_15px_rgba(192,132,252,0.3)]"; $accent_color = "purple"; } // Phantom
elseif ($elo_rating >= 2100) { $rank_color_class = "text-rose-400 border-rose-400/50 shadow-[0_0_15px_rgba(251,113,133,0.3)]"; $accent_color = "rose"; } // Apex Commander
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Battle Arena | Casis Royal Smart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oxanium:wght@300;400;600;700;800&family=JetBrains+Mono:wght@400;700;800&display=swap');
        
        body { 
            font-family: 'Oxanium', sans-serif; 
            background-color: #05070a; 
            color: #e2e8f0; 
            overflow-x: hidden; 
            zoom: 0.8; 
            -moz-transform: scale(0.8); 
            -moz-transform-origin: top center;
            background-image: radial-gradient(circle at 50% 0%, #111827 0%, transparent 70%), 
                              linear-gradient(0deg, rgba(0,0,0,0.8) 0%, transparent 100%);
        }

        .font-test { font-family: 'JetBrains Mono', monospace; }
        
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #05070a; border-left: 1px solid rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 0px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.5); }
        
        /* Tactical Panel Styling */
        .tactical-panel { 
            background: linear-gradient(145deg, rgba(15, 20, 30, 0.8) 0%, rgba(10, 14, 20, 0.95) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }
        
        /* Decorative corner cuts (FPS Style) */
        .cut-corner {
            clip-path: polygon(15px 0, 100% 0, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0 100%, 0 15px);
        }
        .cut-corner-reverse {
            clip-path: polygon(0 0, calc(100% - 15px) 0, 100% 15px, 100% 100%, 15px 100%, 0 calc(100% - 15px));
        }

        .grid-bg {
            background-size: 30px 30px;
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
        }

        .scanline {
            width: 100%;
            height: 100px;
            background: linear-gradient(0deg, rgba(0,0,0,0) 0%, rgba(255,255,255,0.05) 50%, rgba(0,0,0,0) 100%);
            opacity: 0.1;
            position: absolute;
            bottom: 100%;
            animation: scanline 8s linear infinite;
            pointer-events: none;
            z-index: 50;
        }
        @keyframes scanline { 0% { bottom: 100%; } 100% { bottom: -100px; } }
    </style>
</head>
<body class="min-h-screen relative flex flex-col items-center py-6 px-4">
    <div class="grid-bg"></div>
    <div class="scanline"></div>

    <header class="w-full max-w-[1500px] flex justify-between items-center relative z-10 mb-8 px-2">
        <div class="flex items-center gap-6">
            <div class="cut-corner bg-[#0a0e17] border-l-4 <?php echo str_replace('text-', 'border-', $rank_color_class); ?> p-3 px-6 flex items-center gap-4 shadow-lg">
                <div class="relative">
                    <div class="h-10 w-10 bg-[#121826] border border-white/10 flex items-center justify-center text-white font-black text-lg">
                        <?php echo $inisial; ?>
                    </div>
                    <div class="absolute -bottom-1 -right-1 h-3 w-3 bg-emerald-500 rounded-full border-2 border-[#0a0e17]"></div>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-0.5">Operator</p>
                    <p class="text-lg font-black text-white tracking-widest uppercase leading-none"><?php echo htmlspecialchars($nama_user); ?></p>
                </div>
            </div>

            <div class="cut-corner bg-[#0a0e17] border border-white/5 p-3 px-6 flex items-center gap-4">
                <div>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-0.5 text-right">Combat Rating</p>
                    <p class="text-xl font-test font-black <?php echo explode(' ', $rank_color_class)[0]; ?> tracking-wider leading-none">
                        <?php echo $elo_rating; ?> <span class="text-xs text-slate-600 ml-1">ELO</span>
                    </p>
                </div>
                <div class="h-8 w-[1px] bg-white/10"></div>
                <div>
                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-0.5">Class</p>
                    <p class="text-sm font-bold text-white uppercase tracking-widest leading-none"><?php echo $level_casis; ?></p>
                </div>
            </div>
        </div>
        
        <a href="dashboard_casis.php" class="cut-corner-reverse bg-rose-600/10 hover:bg-rose-600 text-rose-500 hover:text-white border border-rose-500/50 hover:border-rose-500 px-8 py-4 text-[11px] font-black uppercase tracking-[0.3em] transition-all duration-300 shadow-[0_0_15px_rgba(225,29,72,0.2)] hover:shadow-[0_0_25px_rgba(225,29,72,0.6)] flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            Abort Mission
        </a>
    </header>

    <div class="w-full max-w-[1500px] grid grid-cols-1 lg:grid-cols-12 gap-6 relative z-10 flex-1 h-[80vh]">
        
        <div class="lg:col-span-3 flex flex-col gap-4 h-full">
            <div class="mb-2 px-2 border-l-2 border-indigo-500 pl-3">
                <h2 class="text-xs font-black text-slate-500 uppercase tracking-[0.4em]">Select Deployment</h2>
                <h3 class="text-2xl font-black text-white uppercase tracking-tighter">Operations</h3>
            </div>
            
            <div onclick="openCreateRoomModal()" class="cut-corner tactical-panel p-6 cursor-pointer group hover:border-indigo-500/50 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="h-12 w-12 bg-[#121826] border border-white/5 flex items-center justify-center text-2xl group-hover:scale-110 group-hover:border-indigo-500/50 group-hover:text-indigo-400 transition-all shadow-lg">⚔️</div>
                    <span class="text-[10px] font-test font-bold text-slate-600 border border-slate-700/50 px-2 py-1 bg-[#0a0e17]">M-01</span>
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-widest group-hover:text-indigo-400 transition">Private Duel</h3>
                <p class="text-[11px] font-test text-slate-500 mt-2 leading-relaxed">Engage in direct 1v1 combat simulation. Setup custom parameters.</p>
                <div class="h-0.5 w-0 bg-indigo-500 mt-4 group-hover:w-full transition-all duration-500"></div>
            </div>
            
            <div onclick="openMassalModal()" class="cut-corner tactical-panel p-6 cursor-pointer group hover:border-amber-500/50 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="h-12 w-12 bg-[#121826] border border-white/5 flex items-center justify-center text-2xl group-hover:scale-110 group-hover:border-amber-500/50 group-hover:text-amber-400 transition-all shadow-lg">🔥</div>
                    <span class="text-[10px] font-test font-bold text-slate-600 border border-slate-700/50 px-2 py-1 bg-[#0a0e17]">M-02</span>
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-widest group-hover:text-amber-400 transition">Battle Royale</h3>
                <p class="text-[11px] font-test text-slate-500 mt-2 leading-relaxed">Mass operator deployment. Survive the tournament bracket.</p>
                <div class="h-0.5 w-0 bg-amber-500 mt-4 group-hover:w-full transition-all duration-500"></div>
            </div>

            <div onclick="openLeaderboardModal()" class="cut-corner tactical-panel p-6 cursor-pointer group hover:border-emerald-500/50 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="h-12 w-12 bg-[#121826] border border-white/5 flex items-center justify-center text-2xl group-hover:scale-110 group-hover:border-emerald-500/50 group-hover:text-emerald-400 transition-all shadow-lg">🏆</div>
                    <span class="text-[10px] font-test font-bold text-slate-600 border border-slate-700/50 px-2 py-1 bg-[#0a0e17]">STAT</span>
                </div>
                <h3 class="text-lg font-black text-white uppercase tracking-widest group-hover:text-emerald-400 transition">Hall of Fame</h3>
                <p class="text-[11px] font-test text-slate-500 mt-2 leading-relaxed">Global ELO ranking satellite data. View top operators.</p>
                <div class="h-0.5 w-0 bg-emerald-500 mt-4 group-hover:w-full transition-all duration-500"></div>
            </div>

            <div class="mt-auto tactical-panel p-5 border-t-2 border-t-slate-700">
                <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-3">Direct Access Override</h3>
                <input type="text" id="roomCodeInput" placeholder="INPUT ACCESS CODE" class="w-full bg-[#05070a] border border-white/10 text-white px-4 py-3 text-xs font-test uppercase mb-3 focus:border-indigo-500 focus:outline-none transition placeholder:text-slate-700">
                <button onclick="joinRoom()" class="w-full bg-slate-800 text-slate-300 py-3 font-black uppercase text-[10px] tracking-[0.3em] hover:bg-slate-700 hover:text-white transition border border-white/5">Execute Join</button>
            </div>
        </div>

        <div class="lg:col-span-6 flex flex-col gap-6 h-full">
            
            <div class="tactical-panel flex-1 flex flex-col overflow-hidden cut-corner">
                <div class="bg-[#0a0e17]/80 p-4 border-b border-white/5 flex justify-between items-center backdrop-blur-md">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 bg-amber-500 rounded-none animate-ping shadow-[0_0_10px_rgba(245,158,11,1)]"></span>
                        <h3 class="text-xs font-black text-amber-500 uppercase tracking-[0.3em]">Active Tournaments</h3>
                    </div>
                    <span class="text-[9px] font-test bg-[#121826] border border-white/10 px-2 py-1 text-slate-400">SERVER: GLOBAL_01</span>
                </div>
                <div id="open-mass-container" class="flex-1 overflow-y-auto p-5 custom-scroll space-y-3">
                    <p class="text-[11px] text-slate-600 font-test uppercase tracking-widest text-center mt-10">Scanning satellite feed...</p>
                </div>
            </div>

            <div class="tactical-panel h-[35%] flex flex-col overflow-hidden cut-corner-reverse border-t-2 border-t-emerald-500/30">
                <div class="bg-[#0a0e17]/80 p-4 border-b border-white/5 flex justify-between items-center backdrop-blur-md">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 bg-emerald-500 rounded-none shadow-[0_0_10px_rgba(16,185,129,0.8)]"></span>
                        <h3 class="text-xs font-black text-emerald-500 uppercase tracking-[0.3em]">Proximity Radar</h3>
                    </div>
                    <span id="online-count" class="text-[10px] font-test font-bold text-emerald-400 bg-emerald-500/10 px-3 py-1 border border-emerald-500/20">0 DETECTED</span>
                </div>
                <div id="online-users-container" class="flex-1 overflow-y-auto p-4 custom-scroll grid grid-cols-1 md:grid-cols-2 gap-3 content-start bg-[#05070a]/50">
                    <p class="text-[11px] text-slate-600 font-test uppercase tracking-widest text-center mt-6 col-span-2">Radar clear. No targets.</p>
                </div>
            </div>
            
        </div>

        <div class="lg:col-span-3 tactical-panel flex flex-col h-full border-t-4 border-t-slate-800 relative">
            <div class="bg-[#0a0e17] p-4 border-b border-white/5 text-center shrink-0">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] flex justify-center items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                    Encrypted Comms
                </h3>
            </div>
            
            <div id="chat-box" class="flex-1 p-4 overflow-y-auto space-y-4 flex flex-col text-[11px] font-test custom-scroll bg-[#05070a]/80">
            </div>

            <div class="p-4 bg-[#0a0e17] border-t border-white/5 shrink-0">
                <form onsubmit="event.preventDefault(); sendChat(); return false;" class="relative">
                    <input type="text" id="chat-input" placeholder="TRANSMIT MESSAGE..." class="w-full bg-[#121826] text-white font-test px-4 py-3 border border-white/10 focus:outline-none focus:border-indigo-500 transition placeholder:text-slate-600 uppercase text-xs">
                    <button type="button" onclick="sendChat()" class="absolute right-1 top-1 bottom-1 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-black text-[10px] uppercase tracking-widest transition">SEND</button>
                </form>
            </div>
        </div>

    </div>

    <div id="createRoomModal" class="hidden fixed inset-0 bg-[#030508]/95 backdrop-blur-md z-[200] flex items-center justify-center p-4">
        <div class="cut-corner tactical-panel w-full max-w-md border-t-4 border-t-indigo-500 shadow-[0_0_50px_rgba(79,70,229,0.2)]">
            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-[#0a0e17]">
                <h3 class="text-xl font-black text-white uppercase tracking-widest">Setup Duel</h3>
                <button onclick="document.getElementById('createRoomModal').classList.add('hidden')" class="text-slate-500 hover:text-white font-test text-xl">✕</button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2">Select Parameters:</p>
                <label class="flex items-center gap-4 cursor-pointer p-4 bg-[#121826] border border-white/5 hover:border-indigo-500 transition group">
                    <input type="radio" name="modul_pilihan" value="1" checked class="w-4 h-4 accent-indigo-600 bg-transparent">
                    <div><p class="text-xs font-black text-white uppercase tracking-widest group-hover:text-indigo-400">Module 01: Standard</p><p class="text-[10px] font-test text-slate-500 mt-1">High Contrast Matrix</p></div>
                </label>
                <label class="flex items-center gap-4 cursor-pointer p-4 bg-[#121826] border border-white/5 hover:border-indigo-500 transition group">
                    <input type="radio" name="modul_pilihan" value="2" class="w-4 h-4 accent-indigo-600 bg-transparent">
                    <div><p class="text-xs font-black text-white uppercase tracking-widest group-hover:text-indigo-400">Module 02: Medium</p><p class="text-[10px] font-test text-slate-500 mt-1">Randomized Matrix</p></div>
                </label>
            </div>
            <div class="p-6 bg-[#0a0e17] border-t border-white/5">
                <button onclick="generateRoomAndGo()" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white py-4 font-black uppercase text-[11px] tracking-[0.3em] transition shadow-[0_0_15px_rgba(79,70,229,0.4)]">Initialize Arena</button>
            </div>
        </div>
    </div>

    <div id="createMassalModal" class="hidden fixed inset-0 bg-[#030508]/95 backdrop-blur-md z-[250] flex items-center justify-center p-4">
        <div class="cut-corner tactical-panel w-full max-w-md border-t-4 border-t-amber-500 shadow-[0_0_50px_rgba(245,158,11,0.2)]">
            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-[#0a0e17]">
                <h3 class="text-xl font-black text-amber-500 uppercase tracking-widest">Deploy Tournament</h3>
                <button onclick="document.getElementById('createMassalModal').classList.add('hidden')" class="text-slate-500 hover:text-white font-test text-xl">✕</button>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2">Operation Name:</p>
                    <input type="text" id="massalName" placeholder="e.g. ALPHA SQUAD TRYOUT" class="w-full bg-[#05070a] text-white font-test px-4 py-3 border border-white/10 focus:border-amber-500 outline-none transition text-xs uppercase">
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-2">Capacity Limit:</p>
                    <select id="massalLimit" class="w-full bg-[#05070a] text-amber-400 font-test px-4 py-3 border border-white/10 focus:border-amber-500 outline-none transition text-xs uppercase cursor-pointer">
                        <option value="10">10 Operators (Squad)</option>
                        <option value="20">20 Operators (Platoon)</option>
                        <option value="50">50 Operators (Company)</option>
                        <option value="0" selected>Unlimited (Global War)</option>
                    </select>
                </div>
                <p class="text-[9px] font-test text-amber-500/70 border-l-2 border-amber-500 pl-2 uppercase">Target will be visible on global radar.</p>
            </div>
            <div class="p-6 bg-[#0a0e17] border-t border-white/5">
                <button onclick="executeCreateMassal()" class="w-full bg-amber-500 hover:bg-amber-400 text-black py-4 font-black uppercase text-[11px] tracking-[0.3em] transition shadow-[0_0_15px_rgba(245,158,11,0.4)]">Launch Deployment</button>
            </div>
        </div>
    </div>

    <div id="leaderboardModal" class="hidden fixed inset-0 bg-[#030508]/95 backdrop-blur-md z-[400] flex items-center justify-center p-4">
        <div class="tactical-panel w-full max-w-3xl border-t-4 border-t-emerald-500 shadow-[0_0_50px_rgba(16,185,129,0.2)] max-h-[90vh] flex flex-col cut-corner">
            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-[#0a0e17] shrink-0">
                <h3 class="text-xl font-black text-emerald-400 uppercase tracking-widest flex items-center gap-3">
                    Hall of Fame <span class="text-[9px] text-slate-500 font-test bg-[#121826] px-2 py-1">LIVE DATA</span>
                </h3>
                <button onclick="document.getElementById('leaderboardModal').classList.add('hidden')" class="text-slate-500 hover:text-white font-test text-xl">✕</button>
            </div>

            <div class="p-4 bg-[#0a0e17] border-b border-white/5 shrink-0">
                <div class="grid grid-cols-5 gap-2 text-center border border-white/5 bg-[#05070a] p-3">
                    <div class="flex flex-col items-center border-r border-white/5">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sentinel</span>
                        <span class="text-[9px] font-test text-slate-600 mt-1">&lt; 1200 ELO</span>
                    </div>
                    <div class="flex flex-col items-center border-r border-white/5">
                        <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Striker</span>
                        <span class="text-[9px] font-test text-emerald-600 mt-1">1200+ ELO</span>
                    </div>
                    <div class="flex flex-col items-center border-r border-white/5">
                        <span class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Vanguard</span>
                        <span class="text-[9px] font-test text-blue-600 mt-1">1500+ ELO</span>
                    </div>
                    <div class="flex flex-col items-center border-r border-white/5">
                        <span class="text-[10px] font-black text-purple-400 uppercase tracking-widest">Phantom</span>
                        <span class="text-[9px] font-test text-purple-600 mt-1">1800+ ELO</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-[10px] font-black text-rose-400 uppercase tracking-widest">Apex</span>
                        <span class="text-[9px] font-test text-rose-600 mt-1">2100+ ELO</span>
                    </div>
                </div>
            </div>

            <div class="p-6 overflow-y-auto custom-scroll flex-1 bg-[#05070a]" id="leaderboard-container">
                <div class="flex justify-center items-center h-full">
                    <p class="text-xs text-emerald-500/70 font-test uppercase tracking-widest animate-pulse">Pulling satellite records...</p>
                </div>
            </div>
        </div>
    </div>

    <div id="challengeModal" class="hidden fixed inset-0 bg-[#030508]/95 backdrop-blur-md z-[500] flex items-center justify-center p-4">
        <div class="tactical-panel w-full max-w-sm border-t-4 border-t-rose-500 p-8 text-center shadow-[0_0_50px_rgba(225,29,72,0.3)] cut-corner">
            <div class="text-5xl mb-4 animate-pulse">⚠️</div>
            <h2 class="text-2xl font-black text-white uppercase tracking-widest mb-2">Inbound Challenge</h2>
            <p class="text-slate-400 text-[11px] font-test uppercase mb-6 bg-[#0a0e17] border border-white/5 py-2">Operator <strong id="challenger-name" class="text-rose-500">NAME</strong> requested a duel.</p>
            <div class="flex flex-col gap-3">
                <button onclick="respondChallenge('accepted')" class="w-full bg-rose-600 hover:bg-rose-500 text-white py-3 font-black uppercase tracking-[0.2em] text-[11px] transition shadow-[0_0_15px_rgba(225,29,72,0.4)]">Accept Engagement</button>
                <button onclick="respondChallenge('declined')" class="w-full bg-[#121826] text-slate-500 py-3 font-bold uppercase text-[10px] tracking-[0.2em] hover:bg-white/5 hover:text-white transition border border-white/10">Deny</button>
            </div>
        </div>
    </div>

    <script>
        const myUsername = "<?php echo htmlspecialchars($nama_user); ?>";
        let activeChallengeId = null;
        let activeChallengeRoom = null;

        function getRankName(elo) {
            if (elo < 1200) return "Sentinel";
            if (elo < 1500) return "Striker";
            if (elo < 1800) return "Vanguard";
            if (elo < 2100) return "Phantom";
            return "Apex Commander";
        }

        function getRankColor(elo) {
            if (elo < 1200) return "text-slate-400";
            if (elo < 1500) return "text-emerald-400";
            if (elo < 1800) return "text-blue-400";
            if (elo < 2100) return "text-purple-400";
            return "text-rose-400";
        }

        function getRankIcon(elo) {
            if (!elo || elo < 1200) return "uploads/ranks/sentinel.png";
            if (elo < 1500) return "uploads/ranks/striker.png";
            if (elo < 1800) return "uploads/ranks/vanguard.png";
            if (elo < 2100) return "uploads/ranks/phantom.png";
            return "uploads/ranks/apex.png";
        }

        function openCreateRoomModal() { document.getElementById('createRoomModal').classList.remove('hidden'); }
        function generateRoomAndGo() {
            const rc = "MPA-" + Math.random().toString(36).substring(2, 5).toUpperCase();
            const mod = document.querySelector('input[name="modul_pilihan"]:checked').value;
            window.location.href = `battle_kecermatan.php?room=${rc}&modul=${mod}&host=true`;
        }

        function openMassalModal() { document.getElementById('createMassalModal').classList.remove('hidden'); }
        function executeCreateMassal() {
            const limit = document.getElementById('massalLimit').value;
            let rname = document.getElementById('massalName').value.trim();
            if(!rname) rname = "OP " + myUsername; 
            const rc = "BR-" + Math.random().toString(36).substring(2, 6).toUpperCase();
            window.location.href = `battle_massal.php?room=${rc}&host=true&limit=${limit}&name=${encodeURIComponent(rname)}`;
        }

        function joinRoom() {
            const code = document.getElementById('roomCodeInput').value.trim().toUpperCase();
            if(!code) return;
            if(code.startsWith('BR-')) window.location.href = `battle_massal.php?room=${code}&host=false`;
            else window.location.href = `battle_kecermatan.php?room=${code}&host=false`;
        }
        function joinMassalInstant(roomCode) { window.location.href = `battle_massal.php?room=${roomCode}&host=false`; }

        function challengeUser(targetUser) {
            let fd = new FormData(); fd.append('action', 'send_challenge'); fd.append('target', targetUser);
            fetch('api_lobby.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                if(d.success) {
                    alert(`Challenge sent to ${targetUser}! Awaiting in arena...`);
                    window.location.href = `battle_kecermatan.php?room=${d.room}&modul=1&host=true`;
                }
            });
        }

        function respondChallenge(responseStr) {
            if(!activeChallengeId) return;
            let fd = new FormData(); 
            fd.append('action', 'respond_challenge'); 
            fd.append('challenge_id', activeChallengeId); 
            fd.append('response', responseStr);
            
            fetch('api_lobby.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                document.getElementById('challengeModal').classList.add('hidden');
                
                if(responseStr === 'accepted') {
                    if(activeChallengeRoom.startsWith('BR-')) {
                        window.location.href = `battle_massal.php?room=${activeChallengeRoom}&host=false`;
                    } else {
                        window.location.href = `battle_kecermatan.php?room=${activeChallengeRoom}&host=false`;
                    }
                } else {
                    activeChallengeId = null;
                }
            });
        }

        function sendChat() {
            const input = document.getElementById('chat-input');
            const msg = input.value.trim();
            if(!msg) return false;
            
            let fd = new FormData(); 
            fd.append('action', 'send_chat'); 
            fd.append('message', msg);
            
            fetch('api_lobby.php', { method: 'POST', body: fd })
            .then(r => r.text())
            .then(() => { 
                input.value = ''; 
                fetchLobbyData(); 
                setTimeout(() => {
                    const chatBox = document.getElementById('chat-box');
                    if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
                }, 300);
            })
            .catch(err => console.error("Comms failure:", err));

            return false;
        }

        function openLeaderboardModal() {
            document.getElementById('leaderboardModal').classList.remove('hidden');
            
            let fd = new FormData(); 
            fd.append('action', 'get_leaderboard');
            
            fetch('api_lobby.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                let html = '';
                if(data.leaderboard && data.leaderboard.length > 0) {
                    data.leaderboard.forEach((u, index) => {
                        let rankNumber = index + 1;
                        let rankName = getRankName(u.elo_rating);
                        let rankColor = getRankColor(u.elo_rating);
                        
                        let bgStyle = "bg-[#0a0e17] border-white/5";
                        let isMeIndicator = u.username === myUsername ? '<span class="ml-2 text-[8px] bg-indigo-600 text-white px-2 py-0.5 font-test uppercase">YOU</span>' : '';

                        if (rankNumber === 1) bgStyle = "bg-amber-500/10 border-amber-500/30";
                        else if (rankNumber === 2) bgStyle = "bg-slate-400/10 border-slate-400/30";
                        else if (rankNumber === 3) bgStyle = "bg-orange-700/10 border-orange-700/30";

                        html += `
                        <div class="p-3 flex items-center justify-between border ${bgStyle} mb-2 hover:bg-white/5 transition">
                            <div class="flex items-center gap-4">
                                <div class="w-8 font-test font-black text-slate-500 text-sm">#${rankNumber}</div>
                                <div>
                                    <p class="text-sm font-black text-white uppercase tracking-widest flex items-center">${u.username} ${isMeIndicator}</p>
                                    <p class="text-[10px] ${rankColor} font-test mt-0.5 tracking-widest uppercase">${rankName}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-test font-black text-white leading-none">${u.elo_rating}</p>
                                <p class="text-[8px] text-slate-500 uppercase tracking-widest mt-1">Rating</p>
                            </div>
                        </div>`;
                    });
                } else {
                    html = '<p class="text-center text-slate-500 text-xs font-test uppercase py-10">No records found.</p>';
                }
                document.getElementById('leaderboard-container').innerHTML = html;
            })
            .catch(err => {
                document.getElementById('leaderboard-container').innerHTML = '<p class="text-center text-rose-500 text-xs font-test uppercase py-10">Satellite connection failed.</p>';
            });
        }

        function fetchLobbyData() {
            fetch('api_lobby.php').then(r => r.json()).then(data => {
                
                // 1. OPEN MASSAL (TOURNAMENTS)
                let htmlMass = '';
                if(data.waiting_mass && data.waiting_mass.length > 0) {
                    data.waiting_mass.forEach(m => {
                        let limitText = m.max_players == 0 ? '∞' : m.max_players;
                        let isFull = m.max_players > 0 && m.player_count >= m.max_players;
                        
                        let btnHtml = isFull 
                            ? `<button disabled class="bg-[#05070a] text-slate-600 px-4 py-2 text-[9px] font-test uppercase border border-white/5 cursor-not-allowed">FULL</button>`
                            : `<button onclick="joinMassalInstant('${m.room_code}')" class="bg-amber-500 hover:bg-amber-400 text-black px-4 py-2 text-[9px] font-black uppercase tracking-widest transition shadow-[0_0_10px_rgba(245,158,11,0.3)]">DEPLOY</button>`;

                        htmlMass += `
                        <div class="bg-[#0a0e17] border-l-2 border-amber-500 p-3 flex justify-between items-center group hover:bg-[#121826] transition shadow-md mb-2">
                            <div class="flex items-center gap-4 w-full pr-4">
                                <div class="text-amber-500 font-test text-[10px] font-bold tracking-widest border border-amber-500/30 px-2 py-1 bg-amber-500/10">OP</div>
                                <div class="w-full overflow-hidden">
                                    <p class="text-xs text-white font-black uppercase tracking-widest truncate group-hover:text-amber-400 transition">${m.room_name}</p>
                                    <div class="flex items-center gap-3 mt-1">
                                        <p class="text-[9px] font-test text-slate-500">HOST: ${m.host_name}</p>
                                        <span class="text-[9px] font-test text-amber-500 bg-amber-500/10 px-1.5 border border-amber-500/20">${m.player_count}/${limitText}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="shrink-0">${btnHtml}</div>
                        </div>`;
                    });
                }
                document.getElementById('open-mass-container').innerHTML = htmlMass || '<p class="text-[10px] text-slate-600 font-test uppercase text-center w-full my-10">No active operations.</p>';

                // 2. ONLINE USERS
                document.getElementById('online-count').innerText = (data.online_users ? data.online_users.length : 0) + " DETECTED";
                let htmlOnline = '';
                if(data.online_users && data.online_users.length > 0) {
                    data.online_users.forEach(u => {
                        let isBusy = u.current_activity && u.current_activity.toLowerCase().includes('battle');
                        let btnChallenge = isBusy ? 
                            `<span class="text-[8px] font-test text-slate-600 border border-slate-700 px-2 py-1">IN COMBAT</span>` : 
                            `<button onclick="challengeUser('${u.username}')" class="text-[9px] font-black uppercase tracking-widest text-rose-500 border border-rose-500/50 hover:bg-rose-600 hover:text-white px-3 py-1.5 transition">ENGAGE</button>`;
                        
                        let rankName = getRankName(u.elo_rating);
                        let rankColor = getRankColor(u.elo_rating);
                        
                        htmlOnline += `
                        <div class="bg-[#0a0e17] p-3 flex flex-col justify-between border border-white/5 hover:border-emerald-500/30 transition">
                            <div class="mb-3">
                                <p class="text-[11px] font-black text-white uppercase tracking-widest truncate">${u.username}</p>
                                <p class="text-[9px] font-test ${rankColor} mt-1 uppercase">${rankName} [${u.elo_rating}]</p>
                            </div>
                            <div class="text-right mt-auto">${btnChallenge}</div>
                        </div>`;
                    });
                }
                document.getElementById('online-users-container').innerHTML = htmlOnline || '<p class="text-[10px] text-slate-600 font-test uppercase text-center mt-6 col-span-2">Radar clear.</p>';

                // 3. CHAT
                let htmlChat = '';
                if(data.chats && data.chats.length > 0) {
                    let recentChats = data.chats.slice(-25);
                    recentChats.forEach(c => {
                        let isMe = c.username === myUsername;
                        htmlChat += `
                        <div class="flex flex-col ${isMe ? 'items-end' : 'items-start'}">
                            <span class="text-[9px] text-slate-500 font-test mb-0.5 uppercase">${c.username} <span class="opacity-50 ml-1">[${c.waktu}]</span></span>
                            <div class="${isMe ? 'text-indigo-400 border-r-2 border-indigo-500 pr-2' : 'text-slate-300 border-l-2 border-white/20 pl-2'} max-w-[90%] leading-relaxed break-words">
                                ${c.message}
                            </div>
                        </div>`;
                    });
                }
                const chatBox = document.getElementById('chat-box');
                const wasAtBottom = chatBox.scrollHeight - chatBox.clientHeight <= chatBox.scrollTop + 50;
                chatBox.innerHTML = htmlChat;
                if(wasAtBottom) chatBox.scrollTop = chatBox.scrollHeight;

                // 4. CHALLENGE POPUP
                if (data.my_challenges && data.my_challenges.length > 0) {
                    let chal = data.my_challenges[0];
                    if (activeChallengeId !== chal.id) {
                        activeChallengeId = chal.id;
                        activeChallengeRoom = chal.room_code;
                        document.getElementById('challenger-name').innerText = chal.sender;
                        document.getElementById('challengeModal').classList.remove('hidden');
                    }
                }
            }).catch(err => console.log("Radar interference..."));
        }

        fetchLobbyData(); 
        setInterval(fetchLobbyData, 2000);
    </script>
</body>
</html>