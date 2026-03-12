<?php
session_start();
require_once __DIR__ . "/../koneksi.php";

$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'Casis');
if ($nama_user == "Guest" || $nama_user == "") { header("Location: login_user.php"); exit(); }
$inisial = strtoupper(substr($nama_user, 0, 1));
$my_elo = isset($_SESSION['elo_rating']) ? (int)$_SESSION['elo_rating'] : 1000;

// --- RESEPSIONIS ARENA DUEL ---
$room_code = isset($_GET['room']) ? mysqli_real_escape_string($koneksi, $_GET['room']) : '';
$is_host = (isset($_GET['host']) && $_GET['host'] == 'true') ? true : false;

// Perbaikan Database Registrasi Room
if ($room_code != '') {
    if ($is_host) {
        $cek_room = mysqli_query($koneksi, "SELECT id FROM battle_rooms WHERE room_code = '$room_code'");
        if ($cek_room && mysqli_num_rows($cek_room) == 0) {
            $query_create = "INSERT INTO battle_rooms (
                                room_code, status, host_name, host_score, host_answered, 
                                guest_score, guest_answered
                             ) VALUES (
                                '$room_code', 'waiting', '$nama_user', 0, 0, 0, 0
                             )";
            mysqli_query($koneksi, $query_create);
        }
    } else {
        $query_join = "UPDATE battle_rooms 
                       SET guest_name = '$nama_user', last_update = CURRENT_TIMESTAMP 
                       WHERE room_code = '$room_code' AND (guest_name IS NULL OR guest_name = '')";
        mysqli_query($koneksi, $query_join);
    }
    mysqli_query($koneksi, "UPDATE users SET current_activity = 'Duel di $room_code' WHERE username = '$nama_user'");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Duel 1v1 | Casis Royal Smart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@700;800;900&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #F4F7FB; 
            color: #1e293b; 
            overflow-x: hidden; 
            zoom: 0.75; 
            -moz-transform: scale(0.75); 
            -moz-transform-origin: top center;
        }

        .font-test { font-family: 'JetBrains Mono', monospace; }
        .fade-in { animation: fadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .correct-hit { animation: pulseGreen 0.2s ease; border-color: #10b981 !important; background-color: #ecfdf5; color: #10b981; }
        @keyframes pulseGreen { 50% { transform: scale(1.02); box-shadow: 0 0 20px rgba(16,185,129,0.2); } }
        .wrong-flash { animation: flashRed 0.3s ease-in-out; border-color: #ef4444 !important; background-color: #fee2e2; color: #ef4444; }
        @keyframes flashRed { 25% { transform: translateX(5px); } 50% { transform: translateX(-5px); box-shadow: 0 0 20px rgba(239,68,68,0.2); } 75% { transform: translateX(5px); } }
        
        .glass-panel { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(226, 232, 240, 0.9); 
            box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.05);
        }
        
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        .gold-text { background: linear-gradient(to right, #d97706, #b45309); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .emoji-pop { animation: popUp 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards; transform-origin: bottom left; }
        @keyframes popUp { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="min-h-screen relative flex flex-col items-center justify-center p-6 fade-in" id="main-body">

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-200/30 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-rose-200/30 rounded-full blur-[120px]"></div>
    </div>

    <button onclick="leaveRoom()" id="back-btn" class="fixed top-8 left-8 z-[9999] cursor-pointer flex items-center gap-3 bg-white border border-slate-300 text-slate-700 px-6 py-3.5 rounded-full font-black uppercase tracking-widest text-[10px] hover:bg-rose-600 hover:text-white hover:border-rose-500 transition-colors shadow-lg group">
        <span class="group-hover:-translate-x-1 transition-transform" id="back-icon">🔙</span> <span id="back-text">Batalkan Duel</span>
    </button>

    <div id="waiting-screen" class="w-full max-w-[1400px] relative z-10 flex flex-col mt-10">
        <div class="text-center mb-10">
            <h1 class="text-6xl font-black text-slate-900 italic uppercase tracking-tighter mb-2 drop-shadow-sm">PRIVATE <span class="gold-text">DUEL</span></h1>
            <p class="text-slate-500 font-bold uppercase tracking-[0.4em] text-xs">Tactical Waiting Room</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4 flex flex-col gap-6">
                <div class="glass-panel p-10 rounded-[3rem] flex flex-col items-center gap-6 relative overflow-hidden shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-b from-indigo-50 to-transparent opacity-80"></div>
                    <div class="flex justify-around items-center w-full relative z-10">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-24 h-24 rounded-full border-4 border-white bg-white p-1 shadow-[0_10px_20px_rgba(99,102,241,0.2)]">
                                <img id="host-avatar" src="https://ui-avatars.com/api/?name=Host&background=e0e7ff&color=4f46e5&bold=true" class="w-full h-full rounded-full">
                            </div>
                            <div class="text-center">
                                <p id="host-name-label" class="text-xs font-black text-slate-800 uppercase tracking-widest">Searching...</p>
                                <p id="host-rank-label" class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Waiting</p>
                            </div>
                        </div>
                        <div class="text-2xl font-black italic text-slate-300">VS</div>
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-24 h-24 rounded-full border-4 border-white bg-slate-50 p-1 shadow-md" id="guest-border">
                                <img id="guest-avatar" src="https://ui-avatars.com/api/?name=?&background=f1f5f9&color=94a3b8&bold=true" class="w-full h-full rounded-full opacity-50">
                            </div>
                            <div class="text-center">
                                <p id="guest-name-label" class="text-xs font-black text-slate-400 uppercase tracking-widest">Waiting...</p>
                                <p id="guest-rank-label" class="text-[9px] font-bold text-slate-300 uppercase tracking-widest mt-0.5">-</p>
                            </div>
                        </div>
                    </div>
                    <div id="host-controls" class="hidden w-full pt-6 border-t border-slate-100 relative z-10">
                        <button onclick="startDuelNow()" id="btn-start" disabled class="w-full bg-slate-100 text-slate-400 py-5 rounded-2xl font-black uppercase text-sm tracking-[0.2em] cursor-not-allowed transition-all">Waiting for Opponent...</button>
                    </div>
                </div>

                <div class="glass-panel p-6 rounded-[2.5rem] flex flex-col gap-4">
                    <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Room Code</span>
                        <span class="text-sm font-test font-black text-indigo-600 uppercase" id="display-room-code">MPA-XXXX</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 glass-panel rounded-[3rem] flex flex-col h-[520px] overflow-hidden shadow-sm">
                <div class="bg-white/80 p-5 border-b border-slate-100"><h3 class="text-[11px] font-black text-indigo-600 uppercase tracking-widest flex items-center gap-2">💬 Match Comms</h3></div>
                <div id="duel-chat-box" class="flex-1 p-5 overflow-y-auto space-y-4 flex flex-col text-sm custom-scroll bg-slate-50/50"></div>
                <div id="emoji-picker" class="hidden absolute bottom-[85px] left-5 bg-white border border-slate-200 rounded-2xl p-3 shadow-2xl z-50 w-64 grid grid-cols-6 gap-2 emoji-pop">
                    <script>
                        const emjs = ['😀','😂','😅','😎','😍','🙏','👍','🔥','🎉','💪','💯','👀','🥶','🥵','🤯','✨','🏆','🚀'];
                        emjs.forEach(e => document.write(`<button type="button" onclick="addEmoji('${e}')" class="text-xl hover:scale-125 hover:bg-slate-100 rounded transition-all p-1">${e}</button>`));
                    </script>
                </div>
                <div class="p-5 bg-white/80 border-t border-slate-100">
                    <form onsubmit="sendDuelChat(event)" class="flex gap-2">
                        <button type="button" onclick="toggleEmojiPicker()" class="bg-slate-100 border border-slate-200 text-slate-500 hover:text-indigo-600 px-3 py-3 rounded-xl transition-all shadow-inner">😀</button>
                        <input type="text" id="duel-chat-input" placeholder="Say something..." class="w-full bg-slate-50 text-slate-800 text-xs px-4 py-3.5 rounded-xl border border-slate-200 outline-none transition focus:border-indigo-400 focus:bg-white" autocomplete="off">
                        <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-xl font-bold active:scale-95 shadow-md hover:bg-indigo-500">➤</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-4 glass-panel rounded-[3rem] flex flex-col h-[520px] overflow-hidden shadow-sm">
                <div class="bg-white/80 p-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-[11px] font-black text-emerald-600 uppercase tracking-widest flex items-center gap-2">📡 Radar Online</h3>
                    <span id="online-count-badge" class="text-[9px] bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full border border-emerald-200 font-bold">0</span>
                </div>
                <div id="radar-online-box" class="flex-1 p-5 overflow-y-auto space-y-3 flex flex-col custom-scroll bg-slate-50/50">
                    <p class="text-[10px] text-slate-400 italic text-center mt-10 tracking-widest uppercase">Scanning Area...</p>
                </div>
            </div>
        </div>
    </div>

    <div id="transition-screen" class="hidden fixed inset-0 bg-white/95 backdrop-blur-md flex-col items-center justify-center z-[400]">
        <p id="countdown-text" class="text-[18rem] font-test font-black text-indigo-600 drop-shadow-xl">3</p>
    </div>

    <div id="app" class="max-w-[1000px] w-full hidden flex-col gap-8 relative z-10 py-4 mx-auto">
        <div class="bg-white rounded-[2.5rem] p-6 flex flex-col gap-6 relative shadow-[0_15px_40px_-10px_rgba(15,23,42,0.1)] border border-slate-200">
            <div class="flex justify-between items-center w-full z-10">
                <div class="flex flex-col bg-slate-50 px-6 py-2.5 rounded-2xl border border-slate-100">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">STAGE</span>
                    <span class="text-2xl font-black text-slate-800 leading-none"><span id="col-display">1</span><span class="text-base text-slate-400">/10</span></span>
                </div>
                
                <div id="timer-box" class="relative flex items-center justify-center w-36 h-16 bg-slate-50 rounded-2xl border border-slate-200 shadow-inner">
                    <span id="timer" class="text-5xl font-test font-black text-slate-800 tracking-widest">60</span>
                </div>

                <div class="flex flex-col items-end bg-slate-50 px-6 py-2.5 rounded-2xl border border-slate-100 text-right">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">T-SCORE</span>
                    <span id="my-score-display" class="text-2xl font-black text-amber-500 font-test leading-none">0.00</span>
                </div>
            </div>

            <div class="relative w-full h-[6.5rem] bg-slate-50 rounded-[1.5rem] border border-slate-200 shadow-inner flex flex-col justify-center px-6 overflow-hidden z-10">
                <div class="absolute right-6 top-3 bottom-3 w-4 bg-slate-200 flex flex-col justify-around p-[2px] rounded border border-slate-300">
                    <div class="w-full h-[2px] bg-slate-400"></div><div class="w-full h-[2px] bg-slate-400"></div><div class="w-full h-[2px] bg-slate-400"></div>
                </div>

                <div class="absolute w-[calc(100%-4rem)] left-6 top-[30%] transform -translate-y-1/2">
                    <div id="my-track-fill" class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.4)] transition-all duration-200 rounded-full" style="width: 0%"></div>
                    <div id="my-avatar" class="absolute top-1/2 -translate-y-1/2 transition-all duration-200 flex items-center z-20 -ml-5" style="left: 0%">
                        <img id="my-track-img" src="" class="w-10 h-10 rounded-full border-[3px] border-white shadow-md bg-white">
                    </div>
                </div>
                
                <div class="absolute left-6 right-6 h-[1px] top-1/2 border-b border-dashed border-slate-300"></div>

                <div class="absolute w-[calc(100%-4rem)] left-6 top-[70%] transform -translate-y-1/2">
                    <div id="enemy-track-fill" class="absolute left-0 top-1/2 -translate-y-1/2 h-1.5 bg-rose-500 shadow-[0_0_10px_rgba(244,63,94,0.4)] transition-all duration-200 rounded-full" style="width: 0%"></div>
                    <div id="enemy-avatar" class="absolute top-1/2 -translate-y-1/2 transition-all duration-200 flex items-center z-20 -ml-5" style="left: 0%">
                        <img id="enemy-track-img" src="" class="w-10 h-10 rounded-full border-[3px] border-white shadow-md bg-white">
                    </div>
                </div>
            </div>
        </div>

        <div id="single-player-mode" class="w-full flex flex-col glass-panel p-8 md:p-10 rounded-[3rem]">
            <div id="key-container" class="w-full grid grid-cols-5 gap-4 md:gap-5 mb-8"></div>
            
            <div class="w-full grid grid-cols-5 gap-4 md:gap-5 mb-5">
                <div class="col-span-3 sm:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm py-6 px-6 flex flex-col items-center justify-center transition-colors duration-200" id="soal-box">
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-3"> <span id="q-col-indicator"></span></span>
                    <h1 id="soal-display" class="text-5xl font-test font-black text-slate-800 tracking-[0.2em] uppercase">----</h1>
                </div>
            </div>
            
            <div id="input-container" class="w-full grid grid-cols-5 gap-4 md:gap-5"></div>
        </div>
    </div>

    <div id="result-screen" class="fixed inset-0 bg-[#F4F7FB] hidden overflow-y-auto z-[500] p-10 py-16">
        <div class="max-w-5xl mx-auto w-full flex flex-col items-center">
            <h1 id="res-title" class="text-7xl font-black text-slate-900 italic uppercase mb-12 drop-shadow-sm">MATCH <span class="gold-text">REPORT</span></h1>
            
            <div class="w-full glass-panel rounded-[3rem] border border-white flex flex-col md:flex-row items-center justify-between p-12 shadow-2xl relative overflow-hidden bg-white/90">
                <div class="absolute inset-0 bg-gradient-to-t from-indigo-50 to-rose-50 opacity-50"></div>
                
                <div class="flex-1 text-center flex flex-col items-center z-10 mt-4 md:mt-0">
                    <div class="w-32 h-32 bg-white rounded-full border-4 border-indigo-100 p-2 shadow-[0_10px_30px_rgba(99,102,241,0.2)]">
                        <img id="res-my-img" src="" class="rounded-full w-full h-full border border-slate-100">
                    </div>
                    <p class="text-sm font-black text-slate-800 uppercase tracking-widest mt-4" id="res-my-name-display">NAME</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-6 text-indigo-500" id="res-my-rank-display">RANK</p>
                    
                    <p class="text-[11px] font-black text-slate-500 uppercase tracking-[0.4em] mb-2">T-Score Anda</p>
                    <p id="res-my-final" class="text-7xl font-test font-black text-indigo-600 drop-shadow-sm">0.00</p>
                    <p id="res-my-acc" class="text-[10px] bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-full mt-4 border border-indigo-100 font-bold uppercase tracking-widest shadow-sm">Acc: 0%</p>
                    
                    <p id="res-my-elo-change" class="text-2xl font-test font-black mt-3 opacity-0 transition-opacity duration-500"></p>
                </div>
                
                <div class="z-10 flex flex-col items-center px-8 py-6 md:py-0">
                    <div class="h-20 w-[2px] bg-slate-200 mb-6 hidden md:block"></div>
                    <div class="bg-slate-100 text-slate-400 font-black italic px-8 py-4 rounded-3xl text-3xl shadow-inner border border-slate-200">VS</div>
                    <div class="h-20 w-[2px] bg-slate-200 mt-6 hidden md:block"></div>
                </div>

                <div class="flex-1 text-center flex flex-col items-center z-10 mt-8 md:mt-0">
                    <div class="w-32 h-32 bg-white rounded-full border-4 border-rose-100 p-2 shadow-[0_10px_30px_rgba(244,63,94,0.2)]">
                        <img id="res-enemy-img" src="" class="rounded-full w-full h-full border border-slate-100">
                    </div>
                    <p class="text-sm font-black text-slate-800 uppercase tracking-widest mt-4" id="res-enemy-name-display">ENEMY</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-6 text-slate-500" id="res-enemy-rank-display">CHALLENGER</p>
                    
                    <p class="text-[11px] font-black text-slate-500 uppercase tracking-[0.4em] mb-2">T-Score Lawan</p>
                    <p id="res-enemy-final" class="text-7xl font-test font-black text-rose-500 drop-shadow-sm">0.00</p>
                    <p id="res-enemy-acc" class="text-[10px] bg-rose-50 text-rose-600 px-4 py-1.5 rounded-full mt-4 border border-rose-100 font-bold uppercase tracking-widest shadow-sm">Acc: 0%</p>
                    
                    <p id="res-enemy-elo-change" class="text-2xl font-test font-black mt-3 opacity-0 transition-opacity duration-500"></p>
                </div>
            </div>

            <a href="menu_battle.php" class="mt-16 bg-slate-900 text-white px-20 py-6 rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-[0_15px_30px_rgba(15,23,42,0.2)] hover:bg-indigo-600 hover:shadow-indigo-500/30 transition-all active:scale-95 cursor-pointer">Kembali Ke Lobby</a>
        </div>
    </div>

    <script>
        // --- LOGIKA PANGKAT JAVASCRIPT ---
        function getRankName(elo) {
            if (elo < 1200) return "Sentinel";
            if (elo < 1500) return "Striker";
            if (elo < 1800) return "Vanguard";
            if (elo < 2100) return "Phantom";
            return "Apex Commander";
        }

        function getRankColor(elo) {
            if (elo < 1200) return "text-slate-500";
            if (elo < 1500) return "text-emerald-500";
            if (elo < 1800) return "text-blue-500";
            if (elo < 2100) return "text-purple-500";
            return "text-rose-500";
        }
        function getRankIcon(elo) {
            if (!elo || elo < 1200) return "uploads/ranks/sentinel.png";
            if (elo < 1500) return "uploads/ranks/striker.png";
            if (elo < 1800) return "uploads/ranks/vanguard.png";
            if (elo < 2100) return "uploads/ranks/phantom.png";
            return "uploads/ranks/apex.png";
        }

        async function leaveRoom() {
            const btn = document.getElementById('back-btn');
            document.getElementById('back-text').innerText = 'Membatalkan...';
            btn.disabled = true;

            try {
                let actionType = 'leave_room';
                const waitScreen = document.getElementById('waiting-screen');
                if (isHost && waitScreen && !waitScreen.classList.contains('hidden')) { 
                    actionType = 'cancel_room'; 
                }
                
                let fd = new FormData(); 
                fd.append('action', actionType); 
                fd.append('room', roomCode); 
                fd.append('role', role); 
                
                await fetch('api_battle.php', { method: 'POST', body: fd });
            } catch (err) { console.log("Force leaving..."); }
            
            window.location.href = 'menu_battle.php';
        }

        function toggleEmojiPicker() { document.getElementById('emoji-picker').classList.toggle('hidden'); }
        function addEmoji(emoji) { const input = document.getElementById('duel-chat-input'); input.value += emoji; input.focus(); toggleEmojiPicker(); }

        let serverTimeOffset = 0;
        async function syncTime() {
            const start = Date.now();
            try {
                const response = await fetch('get_time.php');
                const serverTime = await response.json();
                const end = Date.now();
                const latency = (end - start) / 2;
                serverTimeOffset = serverTime - (end - latency);
            } catch(e) { serverTimeOffset = 0; }
        }
        function getNow() { return Date.now() + serverTimeOffset; }

        class PRNG { constructor(seed) { this.seed = seed; } next() { this.seed = (this.seed * 9301 + 49297) % 233280; return this.seed / 233280; } }

        function getColumnData(colIndex, modulStr) {
            let seed = 0; for (let i = 0; i < roomCode.length; i++) seed += roomCode.charCodeAt(i); seed += colIndex * 12345; 
            let rng = new PRNG(seed);
            const sets = { 1: "ABCDEFGJKLPQRSTUXYZ".split(""), 2: "ABCDEFGHJKLMNPQRSTUVWXYZ".split(""), 3: "EFHTILMNWVXY".split("") };
            let pool = [...(sets[modulStr] || sets[1])];
            for (let i = pool.length - 1; i > 0; i--) { const j = Math.floor(rng.next() * (i + 1)); [pool[i], pool[j]] = [pool[j], pool[i]]; }
            let selectedChars = pool.slice(0, 5); let mapping = {}; let labels = ['A','B','C','D','E'];
            labels.forEach((lab, idx) => { mapping[lab] = selectedChars[idx]; });
            let questions = [];
            for (let i=0; i<=60; i++) { 
                let missingIdx = Math.floor(rng.next() * 5); let missingLabel = labels[missingIdx];
                let displayLabels = labels.filter(x => x !== missingLabel);
                for (let k = displayLabels.length - 1; k > 0; k--) { const j = Math.floor(rng.next() * (k + 1)); [displayLabels[k], displayLabels[j]] = [displayLabels[j], displayLabels[k]]; }
                questions.push({ missing: missingLabel, text: displayLabels.map(x => mapping[x]).join("") });
            }
            return { mapping, questions };
        }

        const urlParams = new URLSearchParams(window.location.search);
        const roomCode = (urlParams.get('room') || "MPA-X").toUpperCase();
        const isHost = urlParams.get('host') === 'true';
        const role = isHost ? 'host' : 'guest';
        
        const myUserName = "<?php echo htmlspecialchars($nama_user); ?>";
        const myElo = <?php echo $my_elo; ?>;
        const myRankName = getRankName(myElo);
        const myRankColor = getRankColor(myElo);
        
        let currentColumn = 0, timeLeft = 60, targetPerKolom = 50, timerId = null, pollingInterval = null;
        let totalCorrect = 0, totalAnswered = 0, colAnswered = 0, activeColData = null;
        let globalHistory = [], livePoints = 0, lastChatCount = 0;
        let enemyFinalPoints = 0, enemyAcc = 0;
        
        let isDuelStarted = false; 

        window.onload = () => { 
            document.getElementById('display-room-code').innerText = roomCode;
            document.getElementById('my-track-img').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(myUserName)}&background=ffffff&color=${isHost ? '4f46e5' : 'f43f5e'}&bold=true`;
            document.getElementById('res-my-img').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(myUserName)}&background=f8fafc&color=475569`;
            
            document.getElementById('res-my-name-display').innerText = myUserName;
            document.getElementById('res-my-rank-display').innerText = myRankName;
            document.getElementById('res-my-rank-display').className = `text-[10px] font-bold uppercase tracking-widest mb-6 ${myRankColor}`;

            if(isHost) document.getElementById('host-controls').classList.remove('hidden');
            
            syncTime().then(() => { initLobbyDuel(); });
        };

        function initLobbyDuel() {
            if (isDuelStarted) return; 

            let fd = new FormData(); fd.append('action', 'init'); fd.append('room', roomCode); fd.append('role', role);
            fetch('api_battle.php', { method: 'POST', body: fd }).then(r => r.json()).then(d => {
                
                // HOST SETUP
                let hName = d.hostName || 'Searching...';
                document.getElementById('host-name-label').innerText = hName;
                document.getElementById('host-avatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(hName)}&background=e0e7ff&color=4f46e5&bold=true`;
                
                // SCOPE PERBAIKAN: Deklarasi hRank di luar block agar bisa dibaca oleh Guest dengan aman
                let hRank = 'HOST'; 
                if(d.hostName) {
                    hRank = isHost ? myRankName : (d.hostElo ? getRankName(d.hostElo) : 'HOST');
                    let hColor = isHost ? myRankColor : 'text-slate-500';
                    document.getElementById('host-rank-label').innerText = hRank;
                    document.getElementById('host-rank-label').className = `text-[9px] font-bold uppercase tracking-widest mt-0.5 ${hColor}`;
                }
                
                // GUEST SETUP
                if(d.guestName) {
                    document.getElementById('guest-name-label').innerText = d.guestName;
                    document.getElementById('guest-name-label').className = 'text-xs font-black text-slate-800 uppercase tracking-widest';
                    document.getElementById('guest-border').className = 'w-24 h-24 rounded-full border-4 border-rose-100 bg-white p-1 shadow-md';
                    document.getElementById('guest-avatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(d.guestName)}&background=ffe4e6&color=e11d48&bold=true`;
                    document.getElementById('guest-avatar').classList.remove('opacity-50');
                    
                    let gRank = !isHost ? myRankName : (d.guestElo ? getRankName(d.guestElo) : 'CHALLENGER');
                    let gColor = !isHost ? myRankColor : 'text-slate-500';
                    document.getElementById('guest-rank-label').innerText = gRank;
                    document.getElementById('guest-rank-label').className = `text-[9px] font-bold uppercase tracking-widest mt-0.5 ${gColor}`;
                    
                    let enemyName = isHost ? d.guestName : d.hostName;
                    document.getElementById('enemy-track-img').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(enemyName)}&background=ffffff&color=${isHost ? 'f43f5e' : '4f46e5'}&bold=true`;
                    document.getElementById('res-enemy-img').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(enemyName)}&background=f8fafc&color=475569`;
                    
                    document.getElementById('res-enemy-name-display').innerText = enemyName;
                    let enemyRankText = isHost ? gRank : hRank;
                    document.getElementById('res-enemy-rank-display').innerText = enemyRankText;

                    if(isHost) { 
                        const btn = document.getElementById('btn-start'); 
                        if (!btn.disabled && btn.innerText === "MEMULAI BATTLE...") return; 
                        btn.disabled = false; 
                        btn.innerText = "START MATCH NOW";
                        btn.className = "w-full bg-indigo-600 text-white py-5 rounded-2xl font-black uppercase text-sm tracking-[0.2em] cursor-pointer transition-all shadow-[0_10px_20px_rgba(79,70,229,0.3)] hover:scale-[1.02] active:scale-95";
                    }
                }
                
                renderDuelChat(d.chats || []);
                renderRadar(d.online_users || []);

                // TRIGGER START UNTUK GUEST (Pengecekan dipermudah dengan fallback timer)
                if (d.status === 'playing') { 
                    isDuelStarted = true;
                    const waitScreen = document.getElementById('waiting-screen');
                    if (!waitScreen.classList.contains('hidden')) {
                        waitScreen.classList.add('hidden'); 
                        // Ambil startTime dari DB, atau jika gagal, paksa mulai 2 detik dari sekarang
                        let startGlobal = d.startTime ? parseInt(d.startTime) : (getNow() + 2000);
                        startCountdown(startGlobal); 
                    }
                } else {
                    setTimeout(initLobbyDuel, 1500); 
                }
            }).catch(e => { 
                console.log("Menunggu koneksi dari Host...");
                setTimeout(initLobbyDuel, 2000); 
            });
        }

        function renderDuelChat(chats) {
            if(chats.length === lastChatCount) return; lastChatCount = chats.length;
            let html = ''; chats.forEach(c => {
                let isMe = c.username === myUserName;
                html += `<div class="flex flex-col ${isMe ? 'items-end' : 'items-start'} mb-2"><span class="text-[9px] text-slate-400">${c.username}</span><div class="${isMe ? 'bg-indigo-500 text-white rounded-2xl rounded-tr-sm font-semibold' : 'bg-white text-slate-700 rounded-2xl rounded-tl-sm border border-slate-100'} px-4 py-2.5 text-[11px] max-w-[90%] shadow-sm">${c.message}</div></div>`;
            });
            const cb = document.getElementById('duel-chat-box'); cb.innerHTML = html; cb.scrollTop = cb.scrollHeight;
        }

        function renderRadar(users) {
            let html = ''; users.forEach(u => {
                let rColor = getRankColor(u.elo_rating);
                let rName = getRankName(u.elo_rating);
                
                html += `
                <div class="flex items-center justify-between bg-white p-3 rounded-2xl border border-slate-100 hover:border-indigo-200 transition shadow-sm">
                    <div class="flex items-center gap-3">
                    <img src="${getRankIcon(u.elo_rating)}" class="w-9 h-9 rounded-full border border-white/10 object-cover">
                        <div>
                            <p class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">${u.username}</p>
                            <p class="text-[9px] ${rColor} font-bold tracking-widest uppercase"><span class="mr-1">${rName}</span> • ELO ${u.elo_rating}</p>
                        </div>
                    </div>
                    <button onclick="inviteUser('${u.username}')" class="bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase transition active:scale-95 shadow-sm">Invite</button>
                </div>`;
            });
            document.getElementById('radar-online-box').innerHTML = html || '<p class="text-[10px] text-slate-400 italic text-center mt-10 tracking-widest uppercase">Radar Clear</p>';
            document.getElementById('online-count-badge').innerText = users.length;
        }

        function inviteUser(target) { let fd = new FormData(); fd.append('action', 'send_invite'); fd.append('room', roomCode); fd.append('target', target); fetch('api_battle.php', { method: 'POST', body: fd }).then(() => { alert(`Undangan dikirim ke ${target}!`); }); }
        function sendDuelChat(e) { e.preventDefault(); const input = document.getElementById('duel-chat-input'); if(!input.value.trim()) return; let fd = new FormData(); fd.append('action', 'send_chat'); fd.append('room', roomCode); fd.append('message', input.value); fetch('api_battle.php', { method: 'POST', body: fd }).then(() => { input.value = ''; }); }

        function startDuelNow() { 
            if (isDuelStarted) return;
            const btn = document.getElementById('btn-start'); 
            btn.innerText = "SINKRONISASI WAKTU..."; 
            btn.disabled = true; 
            btn.className = "w-full bg-slate-200 text-slate-500 py-5 rounded-2xl font-black uppercase text-sm tracking-[0.2em] cursor-not-allowed transition-all";
            
            let fd = new FormData(); fd.append('action', 'start_game'); fd.append('room', roomCode); fd.append('role', 'host'); 
            fetch('api_battle.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                if(d.success) { 
                    isDuelStarted = true;
                    document.getElementById('waiting-screen').classList.add('hidden'); 
                    let startGlobal = d.startTime ? parseInt(d.startTime) : getNow();
                    startCountdown(startGlobal); 
                }
            }); 
        }

        function startCountdown(baseTime) {
            const ts = document.getElementById('transition-screen'); ts.classList.remove('hidden'); ts.classList.add('flex');
            let i = setInterval(() => { 
                let passed = Math.floor((getNow() - baseTime) / 1000); let c = 3 - passed;
                if (c > 0) document.getElementById('countdown-text').innerText = c; 
                else { clearInterval(i); ts.classList.add('hidden'); startColumn(baseTime + 3000); } 
            }, 100);
        }

        function startColumn(baseColTime) {
            currentColumn++; activeColData = getColumnData(currentColumn, urlParams.get('modul') || 1);
            document.getElementById('app').classList.remove('hidden'); document.getElementById('app').classList.add('flex');
            
            colAnswered = 0; 
            document.getElementById('col-display').innerText = currentColumn;
            document.getElementById('q-col-indicator').innerText = currentColumn;
            
            document.getElementById('my-avatar').style.left = '0%'; document.getElementById('my-track-fill').style.width = '0%';
            document.getElementById('enemy-avatar').style.left = '0%'; document.getElementById('enemy-track-fill').style.width = '0%';

            setupPlayerKeys(); generateSoal(); if(currentColumn === 1) pollingInterval = setInterval(syncMatch, 1500); 
            
            timerId = setInterval(() => {
                timeLeft = 60 - Math.floor((getNow() - baseColTime) / 1000); 
                if(timeLeft < 0) timeLeft = 0;
                document.getElementById('timer').innerText = timeLeft; updatePoints();

                if (timeLeft <= 0) { 
                    clearInterval(timerId); globalHistory.push({ answered: colAnswered, correct: totalCorrect }); 
                    
                    if (currentColumn < 10) startCountdown(baseColTime + 60000); 
                    else showResult(); 
                }
            }, 100);
        }

        function setupPlayerKeys() {
            const k = document.getElementById('key-container'), i = document.getElementById('input-container'); k.innerHTML = ''; i.innerHTML = '';
            ['A','B','C','D','E'].forEach((lab) => {
                k.innerHTML += `<div class="bg-white rounded-2xl py-4 flex flex-col items-center shadow-sm border border-slate-100"><span class="text-[10px] font-black text-slate-400 mb-1">${lab}</span><span class="text-3xl font-black text-indigo-600 font-test">${activeColData.mapping[lab]}</span></div>`;
                i.innerHTML += `<button onclick="press('${lab}')" class="bg-white text-slate-800 rounded-[1.5rem] py-6 shadow-[0_6px_0_#cbd5e1] border-2 border-slate-200 text-4xl font-black font-test active:translate-y-1.5 active:shadow-none transition-all outline-none hover:bg-slate-50">${lab}</button>`;
            });
        }

        function generateSoal() { 
            const d = document.getElementById('soal-display');
            d.innerText = activeColData.questions[colAnswered].text; 
            d.classList.replace('text-indigo-500', 'text-slate-800');
        }

        function press(c) {
            if (timeLeft <= 0 || colAnswered >= targetPerKolom) return;
            let q = activeColData.questions[colAnswered]; colAnswered++; totalAnswered++;
            const b = document.getElementById('soal-box');
            
            if (c === q.missing) { 
                totalCorrect++; 
                b.classList.remove('correct-hit', 'wrong-flash'); void b.offsetWidth; b.classList.add('correct-hit'); 
            } else { 
                b.classList.remove('correct-hit', 'wrong-flash'); void b.offsetWidth; b.classList.add('wrong-flash'); 
            }
            
            updatePoints(); 
            let p = (colAnswered / targetPerKolom) * 100;
            document.getElementById('my-avatar').style.left = `${Math.min(p, 100)}%`;
            document.getElementById('my-track-fill').style.width = `${Math.min(p, 100)}%`;

            if (colAnswered >= targetPerKolom) { 
                const s = document.getElementById('soal-display');
                s.innerText = "DONE"; 
                s.classList.replace('text-slate-800', 'text-indigo-500');
            } else {
                generateSoal();
            }
        }

        function updatePoints() {
            if (totalAnswered === 0) return;
            let acc = (totalCorrect / totalAnswered) * 100;
            let timeElapsedOverall = ((currentColumn - 1) * 60) + (60 - timeLeft); if(timeElapsedOverall <= 0) timeElapsedOverall = 1;
            let expectedTotal = (timeElapsedOverall / 60) * targetPerKolom; 
            let spd = expectedTotal > 0 ? (totalAnswered / expectedTotal) * 100 : 100; if (spd > 100) spd = 100;
            let currentColsData = globalHistory.map(x => x.answered); currentColsData.push(colAnswered);
            let cons = 100; if (currentColsData.length > 1) { let maxAns = Math.max(...currentColsData); let minAns = Math.min(...currentColsData); cons = Math.max(0, 100 - ((maxAns - minAns) * 2.5)); }
            let end = 100; if (currentColsData.length >= 2) { let startAns = currentColsData[0]; let currentAns = colAnswered; if (currentAns < startAns) end = Math.max(0, 100 - ((startAns - currentAns) * 3)); }
            let finalScore = (acc * 0.40) + (spd * 0.25) + (cons * 0.20) + (end * 0.15);
            livePoints = finalScore.toFixed(2); document.getElementById('my-score-display').innerText = livePoints;
        }

        function syncMatch() {
            if(timeLeft <= 0 && currentColumn === 10) return;
            let myAcc = totalAnswered > 0 ? Math.round((totalCorrect / totalAnswered) * 100) : 0;
            let fd = new FormData(); fd.append('action', 'sync'); fd.append('room', roomCode); fd.append('role', role); fd.append('score', Math.round(parseFloat(livePoints) * 100)); fd.append('answered', colAnswered); fd.append('acc', myAcc);
            fetch('api_battle.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                enemyFinalPoints = (parseInt(d.enemyScore) / 100).toFixed(2);
                enemyAcc = d.enemyAcc || 0;
                let ep = (parseInt(d.enemyAnswered) / targetPerKolom) * 100;
                document.getElementById('enemy-avatar').style.left = `${Math.min(ep, 100)}%`;
                document.getElementById('enemy-track-fill').style.width = `${Math.min(ep, 100)}%`;
            });
        }

        function fetchEloChange() {
            let fd = new FormData(); fd.append('action', 'get_elo_change'); fd.append('room', roomCode); fd.append('role', role);
            fetch('api_battle.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                if(d.success) {
                    let myC = document.getElementById('res-my-elo-change');
                    let enC = document.getElementById('res-enemy-elo-change');
                    
                    myC.innerText = (d.my_change > 0 ? '+' : '') + d.my_change + ' ELO';
                    myC.className = `text-2xl font-test font-black mt-3 transition-opacity duration-500 drop-shadow-sm ${d.my_change > 0 ? 'text-emerald-500' : 'text-rose-500'}`;
                    myC.classList.remove('opacity-0');

                    enC.innerText = (d.enemy_change > 0 ? '+' : '') + d.enemy_change + ' ELO';
                    enC.className = `text-2xl font-test font-black mt-3 transition-opacity duration-500 drop-shadow-sm ${d.enemy_change > 0 ? 'text-emerald-500' : 'text-rose-500'}`;
                    enC.classList.remove('opacity-0');

                    // PERBAIKAN: Update Pangkat Secara Live di Layar Hasil Akhir berdasarkan ELO Terbaru dari API
                    let resMyRankDisplay = document.getElementById('res-my-rank-display');
                    let newMyColor = getRankColor(d.my_new_elo);
                    resMyRankDisplay.innerText = getRankName(d.my_new_elo);
                    resMyRankDisplay.className = `text-[10px] font-bold uppercase tracking-widest mb-6 ${newMyColor}`;

                    let resEnemyRankDisplay = document.getElementById('res-enemy-rank-display');
                    let newEnemyColor = getRankColor(d.enemy_new_elo);
                    resEnemyRankDisplay.innerText = getRankName(d.enemy_new_elo);
                    resEnemyRankDisplay.className = `text-[10px] font-bold uppercase tracking-widest mb-6 ${newEnemyColor}`;

                } else {
                    setTimeout(fetchEloChange, 1000);
                }
            });
        }

        function showResult() {
            clearInterval(pollingInterval);
            document.getElementById('app').classList.add('hidden');
            document.getElementById('result-screen').classList.remove('hidden');
            
            let fd = new FormData(); fd.append('action', 'sync'); fd.append('room', roomCode); fd.append('role', role); fd.append('score', Math.round(parseFloat(livePoints) * 100)); fd.append('answered', colAnswered);
            fetch('api_battle.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                enemyFinalPoints = (parseInt(d.enemyScore) / 100).toFixed(2);
                
                document.getElementById('res-my-final').innerText = livePoints;
                document.getElementById('res-enemy-final').innerText = enemyFinalPoints;
                
                let myAcc = totalAnswered > 0 ? ((totalCorrect / totalAnswered) * 100).toFixed(1) : 0;
                document.getElementById('res-my-acc').innerText = `Acc: ${myAcc}%`;
                document.getElementById('res-enemy-acc').innerText = `Acc: ${d.enemyAcc || 0}%`;

                let title = document.getElementById('res-title');
                if (parseFloat(livePoints) > parseFloat(enemyFinalPoints)) {
                    title.innerText = "VICTORY"; title.className = "text-7xl font-black text-emerald-500 italic uppercase mb-12 drop-shadow-sm";
                } else if (parseFloat(livePoints) < parseFloat(enemyFinalPoints)) {
                    title.innerText = "DEFEAT"; title.className = "text-7xl font-black text-rose-500 italic uppercase mb-12 drop-shadow-sm";
                } else {
                    title.innerText = "DRAW"; title.className = "text-7xl font-black text-slate-400 italic uppercase mb-12";
                }

                if(isHost) { 
                    setTimeout(() => {
                        let fdf = new FormData(); fdf.append('action', 'finish_match'); fdf.append('room', roomCode); 
                        fetch('api_battle.php', { method: 'POST', body: fdf }).then(() => fetchEloChange()); 
                    }, 2000);
                } else {
                    fetchEloChange();
                }
            });
        }
    </script>
</body>
</html>