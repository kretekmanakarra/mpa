<?php
session_start();
require_once __DIR__ . "/../koneksi.php";

$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'Casis_'.rand(10,99));
if ($nama_user == "" || $nama_user == "Guest") { header("Location: login_user.php"); exit(); }
$inisial = strtoupper(substr($nama_user, 0, 1));

// --- LOGIKA LEVEL & PANGKAT CASIS ---
$my_elo = isset($_SESSION['elo_rating']) ? (int)$_SESSION['elo_rating'] : 1000;
$level_casis = "Sentinel";
$badge_color = "bg-slate-600 text-white";

if ($my_elo < 1200) { 
    $level_casis = "Sentinel"; 
    $badge_color = "bg-slate-600 border-slate-500 text-white"; 
} elseif ($my_elo >= 1200 && $my_elo < 1500) { 
    $level_casis = "Striker"; 
    $badge_color = "bg-emerald-600 border-emerald-500 text-white"; 
} elseif ($my_elo >= 1500 && $my_elo < 1800) { 
    $level_casis = "Vanguard"; 
    $badge_color = "bg-blue-600 border-blue-500 text-white"; 
} elseif ($my_elo >= 1800 && $my_elo < 2100) { 
    $level_casis = "Phantom"; 
    $badge_color = "bg-purple-600 border-purple-500 text-white"; 
} elseif ($my_elo >= 2100) { 
    $level_casis = "Apex Commander"; 
    $badge_color = "bg-rose-600 border-rose-500 text-white"; 
}

// --- LOGIKA RESEPSIONIS TOURNAMENT MASSAL ---
$room_code = isset($_GET['room']) ? mysqli_real_escape_string($koneksi, $_GET['room']) : '';
$is_host = (isset($_GET['host']) && $_GET['host'] == 'true') ? true : false;

if ($room_code != '') {
    if ($is_host) {
        $room_name = isset($_GET['name']) ? mysqli_real_escape_string($koneksi, $_GET['name']) : 'BATTLE ROYALE';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;
        
        $cek_room = mysqli_query($koneksi, "SELECT id FROM battle_rooms WHERE room_code = '$room_code'");
        if ($cek_room && mysqli_num_rows($cek_room) == 0) {
            $query_create = "INSERT INTO battle_rooms (room_code, room_name, host_name, max_players, status) 
                             VALUES ('$room_code', '$room_name', '$nama_user', $limit, 'waiting')";
            mysqli_query($koneksi, $query_create);
        }
    }
    
    $query_join = "INSERT IGNORE INTO room_participants (room_code, username, status) 
                   VALUES ('$room_code', '$nama_user', 'joined')";
    mysqli_query($koneksi, $query_join);
    mysqli_query($koneksi, "UPDATE users SET current_activity = 'Tournament di $room_code' WHERE username = '$nama_user'");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Tournament Arena | Casis Royal Smart</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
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
        .premium-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 2rem; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .premium-card:hover { border-color: #c7d2fe; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }

        .slide-in-up { animation: slideInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="min-h-screen relative flex flex-col items-center justify-center p-6 fade-in" id="main-body">

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-200/30 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-rose-200/30 rounded-full blur-[120px]"></div>
    </div>

    <div id="freeze-overlay" class="hidden fixed inset-0 bg-white/95 backdrop-blur-xl z-[300] flex flex-col items-center justify-center fade-in">
        <span class="text-9xl mb-6 drop-shadow-xl">❄️</span>
        <h1 class="text-7xl md:text-9xl font-black text-slate-800 tracking-widest uppercase italic drop-shadow-sm">SYSTEM FROZEN</h1>
    </div>

    <button onclick="leaveRoom()" id="back-btn" class="absolute top-8 left-8 z-[100] flex items-center gap-3 bg-white border border-slate-300 text-slate-700 px-6 py-3.5 rounded-full font-black uppercase tracking-widest text-[10px] hover:bg-rose-600 hover:text-white hover:border-rose-500 transition-colors shadow-lg group">
        <span class="group-hover:-translate-x-1 transition-transform">🔙</span> Kembali Ke Lobby
    </button>

    <div id="waiting-screen" class="w-full max-w-[1500px] relative z-10 flex flex-col mt-10 mb-10">
        <div class="text-center mb-10">
            <h1 id="ui-room-name" class="text-5xl md:text-6xl font-black text-slate-900 italic uppercase tracking-tighter mb-2 drop-shadow-sm">TOURNAMENT <span class="gold-text">LOBBY</span></h1>
            <p class="text-slate-500 font-bold uppercase tracking-[0.4em] text-xs">Preparation Phase</p>
        </div>
        
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-3 flex flex-col gap-6">
                <div class="glass-panel p-8 rounded-[2.5rem] text-center relative overflow-hidden group shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-b from-indigo-50 to-transparent opacity-80"></div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 relative z-10">Entry Code</p>
                    <h3 class="text-5xl font-black tracking-widest mb-6 font-test text-indigo-600 relative z-10" id="display-room-code">BR-XXXX</h3>
                    <button onclick="copyRoomCode()" class="w-full bg-white border border-slate-200 text-slate-700 font-black py-4 rounded-xl text-[11px] uppercase tracking-[0.2em] hover:bg-indigo-600 hover:text-white transition-all active:scale-95 relative z-10 shadow-sm">Salin Kode</button>
                </div>
                <div id="host-controls" class="w-full hidden mt-2">
                    <button onclick="startMassalGame()" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black uppercase text-sm tracking-[0.3em] shadow-[0_10px_20px_rgba(79,70,229,0.3)] hover:scale-[1.02] active:scale-95 transition-all">START MATCH</button>
                </div>
                <div id="guest-controls" class="w-full text-center hidden mt-2">
                     <p class="text-indigo-600 animate-pulse font-bold tracking-widest border border-indigo-200 bg-indigo-50 py-5 rounded-2xl text-xs uppercase shadow-sm">Menunggu Host...</p>
                </div>
            </div>

            <div class="lg:col-span-6 glass-panel rounded-[2.5rem] p-8 flex flex-col h-full shadow-sm relative overflow-hidden">
                <div id="player-grid" class="flex-1 w-full grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4 overflow-y-auto content-start custom-scroll"></div>
                <div class="mt-6 flex justify-center"><p class="text-xl text-slate-800 font-bold tracking-widest"><span id="player-count" class="text-indigo-600">0</span> PESERTA BERGABUNG</p></div>
            </div>

            <div class="lg:col-span-3 flex flex-col gap-6">
                <div class="glass-panel rounded-[2.5rem] flex flex-col flex-1 min-h-[350px] overflow-hidden shadow-sm relative">
                    <div id="mass-chat-box" class="flex-1 p-4 overflow-y-auto space-y-4 flex flex-col text-sm custom-scroll bg-slate-50/50"></div>
                    <div class="p-4 bg-white/80 border-t border-slate-100">
                        <form onsubmit="sendMassChat(event)" class="flex gap-2">
                            <input type="text" id="mass-chat-input" placeholder="Chat..." class="w-full bg-slate-50 text-slate-800 text-xs px-4 py-3.5 rounded-xl border border-slate-200 focus:border-indigo-400 focus:bg-white transition outline-none">
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold shadow-md hover:bg-indigo-500">➤</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="transition-screen" class="hidden fixed inset-0 bg-white/95 backdrop-blur-md flex-col items-center justify-center z-[400]">
        <p id="countdown-text" class="text-[18rem] font-test font-black text-indigo-600 drop-shadow-xl">3</p>
    </div>

    <div id="app" class="max-w-[1400px] w-full hidden grid grid-cols-1 lg:grid-cols-12 gap-8 relative z-10 py-4 mx-auto">
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white rounded-[2.5rem] p-6 flex justify-between items-center relative shadow-[0_15px_40px_-10px_rgba(15,23,42,0.1)] border border-slate-200">
                <div class="flex flex-col bg-slate-50 px-6 py-2.5 rounded-2xl border border-slate-100">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">STAGE</span>
                    <span class="text-2xl font-black text-slate-800 leading-none"><span id="col-display">1</span><span class="text-base text-slate-400">/10</span></span>
                </div>
                <div id="timer-box" class="relative flex items-center justify-center w-36 h-16 bg-slate-50 rounded-2xl border border-slate-200 shadow-inner">
                    <span id="timer" class="text-5xl font-test font-black text-slate-800 tracking-widest">60</span>
                </div>
                <div class="flex flex-col items-end bg-slate-50 px-6 py-2.5 rounded-2xl border border-slate-100 text-right">
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">T-SCORE</span>
                    <span id="my-score" class="text-2xl font-black text-indigo-600 font-test leading-none">0.00</span>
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

        <div class="lg:col-span-4 glass-panel rounded-[3rem] flex flex-col overflow-hidden shadow-sm border border-slate-200 bg-white">
            <div class="bg-slate-50 p-6 border-b border-slate-100 flex justify-between items-center"><h3 class="text-[11px] font-black text-indigo-600 uppercase tracking-widest flex items-center gap-2">🏆 LIVE LEADERBOARD</h3></div>
            <div id="leaderboard-container" class="flex-1 p-5 overflow-y-auto space-y-3 custom-scroll bg-slate-50/50"></div>
        </div>
    </div>

    <div id="result-screen" class="fixed inset-0 bg-[#F4F7FB] hidden overflow-y-auto z-[500] p-10 py-16 fade-in">
        <div class="max-w-6xl mx-auto w-full flex flex-col items-center">
            <div class="text-center mb-16">
                <div class="text-8xl mb-6 drop-shadow-md animate-bounce">🏆</div>
                <h1 class="text-7xl md:text-8xl font-black text-slate-900 italic uppercase tracking-tighter mb-4 drop-shadow-sm">FINAL <span class="gold-text">RANKING</span></h1>
                <p class="text-slate-500 font-bold uppercase tracking-[0.6em] text-[11px] bg-white px-8 py-3 rounded-full border border-slate-200 shadow-sm">Evaluasi Battle Royale Resmi</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 w-full">
                <div class="lg:col-span-4">
                    <div class="glass-panel bg-white p-12 rounded-[3rem] border border-slate-200 text-center relative overflow-hidden flex flex-col justify-center min-h-[450px]">
                        <div class="absolute inset-0 bg-gradient-to-b from-indigo-50 to-transparent"></div>
                        <p class="text-[11px] font-black text-slate-500 uppercase tracking-[0.4em] mb-6 relative z-10">Peringkat Anda</p>
                        <h2 id="res-my-rank" class="text-[12rem] font-black text-slate-900 leading-none italic drop-shadow-sm relative z-10">#--</h2>
                        
                        <div class="mt-4 mb-2 flex justify-center relative z-10">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-5 py-2 rounded-full border <?= $badge_color ?> shadow-sm" id="res-my-class"><?= $level_casis ?></span>
                        </div>

                        <div class="h-px w-24 bg-slate-200 mx-auto my-8 relative z-10"></div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.4em] mb-3 relative z-10">Nilai T-Score</p>
                        <h3 id="res-my-final" class="text-7xl font-test font-black text-indigo-600 relative z-10">0.00</h3>
                    </div>
                </div>

                <div class="lg:col-span-8 glass-panel bg-white/90 rounded-[3rem] p-10 border border-slate-200 flex flex-col shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-100 blur-[100px] pointer-events-none"></div>
                    <div class="flex justify-between items-center mb-10 border-b border-slate-200 pb-8 relative z-10">
                        <h3 class="text-xs font-black text-slate-500 uppercase tracking-[0.5em] flex items-center gap-4">HALL OF FAME ELITE</h3>
                        <span id="badge-elo-status" class="text-[10px] bg-amber-50 text-amber-600 px-4 py-1.5 rounded-full border border-amber-200 font-bold uppercase tracking-widest animate-pulse shadow-sm">Menghitung ELO...</span>
                    </div>
                    <div id="final-leaderboard" class="space-y-4 custom-scroll overflow-y-auto pr-2 relative z-10"></div>
                </div>
            </div>

            <div class="flex gap-8 mt-20 pb-24 relative z-10">
                <a href="menu_battle.php" class="bg-slate-900 text-white px-16 py-6 rounded-2xl font-black uppercase tracking-[0.3em] text-[11px] shadow-[0_15px_35px_rgba(15,23,42,0.2)] hover:scale-105 hover:bg-indigo-600 transition-all active:scale-95">Base Command</a>
                <button onclick="location.reload()" class="bg-white text-slate-600 px-12 py-6 rounded-2xl font-black uppercase tracking-[0.3em] text-[11px] border border-slate-200 hover:text-indigo-600 hover:border-indigo-200 hover:bg-slate-50 transition-all shadow-sm">Retry Match</button>
            </div>
        </div>
    </div>

    <script>
        const myUserName = "<?php echo htmlspecialchars($nama_user); ?>";
        // myElo awal, tapi nanti akan dinamis menggunakan data API
        let myElo = <?php echo $my_elo; ?>;

        function getRankName(elo) {
            if (!elo) return "Elite Casis";
            if (elo < 1200) return "Sentinel";
            if (elo < 1500) return "Striker";
            if (elo < 1800) return "Vanguard";
            if (elo < 2100) return "Phantom";
            return "Apex Commander";
        }

        function getRankColor(elo) {
            if (!elo) return "text-slate-500";
            if (elo < 1200) return "text-slate-400";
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

        window.addEventListener('beforeunload', function (e) { let fd = new FormData(); fd.append('action', 'leave_room'); fd.append('room', roomCode); navigator.sendBeacon('api_massal.php', fd); });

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
        const roomCode = (urlParams.get('room') || "BR-DEMO").toUpperCase();
        const isHost = urlParams.get('host') === 'true';
        const role = isHost ? 'host' : 'guest';
        const limitSetting = urlParams.get('limit') || 0; 
        const nameSetting = urlParams.get('name') || "BATTLE ROYALE"; 
        const maxColumns = 10, timePerColumn = 60, targetPerKolom = 50;
        
        let currentColumn = 0, timeLeft = timePerColumn, timerId = null, pollingInterval = null;
        let totalCorrectOverall = 0, totalAnsweredOverall = 0, colMyAnswered = 0;
        let livePoints = 0, globalHistory = []; let activeColData = null;
        let isTournamentStarted = false; 

        function copyRoomCode() { navigator.clipboard.writeText(roomCode); alert("Kode invite disalin!"); }
        
        function leaveRoom() {
            let fd = new FormData(); fd.append('action', (isHost && !document.getElementById('waiting-screen').classList.contains('hidden')) ? 'cancel_room' : 'leave_room');
            fd.append('room', roomCode); fd.append('role', role); navigator.sendBeacon('api_massal.php', fd); window.location.href = 'menu_battle.php';
        }

        window.onload = async () => { 
            await syncTime();
            document.getElementById('display-room-code').innerText = roomCode;
            if(isHost) document.getElementById('host-controls').classList.remove('hidden'); else document.getElementById('guest-controls').classList.remove('hidden');
            initLobbyMassal(); 
        };

        function renderPlayerGrid(players, limit) {
            const grid = document.getElementById('player-grid'); let html = '';
            let totalSlots = limit > 0 ? limit : Math.max(10, Math.ceil((players.length + 1) / 5) * 5);
            for (let i = 0; i < totalSlots; i++) {
                if (i < players.length) {
                    let pName = typeof players[i] === 'string' ? players[i] : players[i].username;
                    let pElo = typeof players[i] === 'object' ? players[i].elo_rating : null;
                    // PERBAIKAN: Gunakan ELO real time dari database
                    let pRank = getRankName(pElo);
                    let pColor = getRankColor(pElo);

                    html += `
                    <div class="bg-white border border-slate-200 p-4 rounded-2xl flex flex-col items-center justify-center relative shadow-sm">
                        <img src="${getRankIcon(pElo)}" class="w-14 h-14 rounded-full mb-3 border border-slate-100 bg-slate-50 p-1" onerror="this.src='https://ui-avatars.com/api/?name=${pName}&background=f8fafc&color=475569&bold=true'">
                        <span class="text-[11px] font-black text-slate-800 uppercase truncate w-full text-center">${pName}</span>
                        <span class="text-[8px] font-bold uppercase tracking-widest mt-1 ${pColor}">${pRank}</span>
                    </div>`;
                } else {
                    html += `<div class="bg-slate-50/50 border border-dashed border-slate-200 rounded-2xl p-4 flex flex-col items-center justify-center text-slate-300 h-[120px] text-4xl font-light">+</div>`;
                }
            }
            grid.innerHTML = html;
        }

        function renderRoomChat(chats) {
            let html = ''; if(chats) chats.forEach(c => {
                let isMe = c.username === myUserName;
                html += `<div class="flex flex-col ${isMe ? 'items-end' : 'items-start'} mb-1.5"><span class="text-[9px] text-slate-400">${c.username}</span><div class="${isMe ? 'bg-indigo-500 text-white rounded-xl font-semibold' : 'bg-white text-slate-700 rounded-xl border border-slate-200'} px-3 py-2 text-[11px] max-w-[90%] shadow-sm">${c.message}</div></div>`;
            });
            document.getElementById('mass-chat-box').innerHTML = html;
        }

        function sendMassChat(e) { e.preventDefault(); const input = document.getElementById('mass-chat-input'); if(!input.value.trim()) return; let fd = new FormData(); fd.append('action', 'send_chat'); fd.append('room', roomCode); fd.append('message', input.value); fetch('api_massal.php', { method: 'POST', body: fd }).then(() => { input.value = ''; }); }

        function startMassalGame() {
            if (isTournamentStarted) return;
            const btn = document.querySelector('#host-controls button');
            btn.innerText = "SINKRONISASI ARENA...";
            btn.disabled = true; btn.classList.add('opacity-50');

            let fd = new FormData(); fd.append('action', 'start_game'); fd.append('room', roomCode); fd.append('role', 'host');
            fetch('api_massal.php', { method: 'POST', body: fd }).then(r => r.json()).then(d => {
                if(d.success) {
                    isTournamentStarted = true; document.getElementById('waiting-screen').classList.add('hidden');
                    startCountdown(d.startTime ? parseInt(d.startTime) : getNow());
                } else {
                    alert("Gagal memproses start."); btn.disabled = false; btn.innerText = "START MATCH"; btn.classList.remove('opacity-50');
                }
            });
        }

        function initLobbyMassal() {
            if (isTournamentStarted) return; 

            let fd = new FormData(); fd.append('action', 'init'); fd.append('room', roomCode); fd.append('role', role);
            if(isHost) { fd.append('limit', limitSetting); fd.append('room_name', nameSetting); }
            
            fetch('api_massal.php', { method: 'POST', body: fd }).then(r => r.json()).then(d => {
                document.getElementById('ui-room-name').innerText = d.roomName;
                document.getElementById('player-count').innerText = d.playerCount;
                renderPlayerGrid(d.players || [], d.limit); 
                renderRoomChat(d.chats || []);

                if (d.status === 'playing' && d.startTime) {
                    isTournamentStarted = true; const waitScreen = document.getElementById('waiting-screen');
                    if (!waitScreen.classList.contains('hidden')) { waitScreen.classList.add('hidden'); startCountdown(parseInt(d.startTime)); }
                } else {
                    setTimeout(initLobbyMassal, 1500); 
                }
            });
        }

        function updateLivePoints() {
            if (totalAnsweredOverall === 0) return;
            let acc = (totalCorrectOverall / totalAnsweredOverall) * 100;
            let spd = Math.min((totalAnsweredOverall / (currentColumn * targetPerKolom)) * 100, 100);
            let currentColsData = globalHistory.map(x => x.answered); currentColsData.push(colMyAnswered);
            let cons = 100; if (currentColsData.length > 1) { cons = Math.max(0, 100 - ((Math.max(...currentColsData) - Math.min(...currentColsData)) * 2.5)); }
            let finalScore = (acc * 0.40) + (spd * 0.25) + (cons * 0.35);
            livePoints = Math.round(finalScore * 100);
            document.getElementById('my-score').innerText = (livePoints / 100).toFixed(2);
        }

        function startCountdown(baseTime) {
            const ts = document.getElementById('transition-screen'); ts.classList.remove('hidden'); ts.classList.add('flex');
            const ct = document.getElementById('countdown-text');
            
            let i = setInterval(() => {
                let passed = Math.floor((getNow() - baseTime) / 1000); 
                let c = 3 - passed;
                if (c > 0) ct.innerText = c; 
                else { clearInterval(i); ts.classList.add('hidden'); startColumn(baseTime + 3000); }
            }, 100);
        }

        function startColumn(baseColTime) {
            currentColumn++; activeColData = getColumnData(currentColumn, urlParams.get('modul') || 1);
            document.getElementById('app').classList.remove('hidden'); document.getElementById('app').classList.add('grid');
            colMyAnswered = 0; 
            document.getElementById('col-display').innerText = currentColumn;
            if(document.getElementById('q-col-indicator')) document.getElementById('q-col-indicator').innerText = currentColumn;
            
            setupPlayerKeys(); generatePlayerSoal(); if(currentColumn === 1) startSyncLeaderboard(); 
            
            timerId = setInterval(() => {
                let passed = Math.floor((getNow() - baseColTime) / 1000);
                timeLeft = 60 - passed; if(timeLeft < 0) timeLeft = 0;
                document.getElementById('timer').innerText = timeLeft; updateLivePoints();
                if (timeLeft <= 0) {
                    clearInterval(timerId); globalHistory.push({ answered: colMyAnswered }); 
                    
                    // PERBAIKAN WAKTU: Tambah 60000ms untuk mendapatkan 3 Detik Transisi Persis
                    if (currentColumn < 10) startCountdown(baseColTime + 60000); 
                    else checkEnd();
                }
            }, 100);
        }

        function setupPlayerKeys() {
            const k = document.getElementById('key-container'), i = document.getElementById('input-container'); k.innerHTML = ''; i.innerHTML = '';
            ['A','B','C','D','E'].forEach((lab) => {
                let char = activeColData.mapping[lab];
                k.innerHTML += `<div class="bg-white rounded-2xl py-4 flex flex-col items-center shadow-sm border border-slate-100"><span class="text-[10px] font-black text-slate-400 mb-1">${lab}</span><span class="text-3xl font-black text-indigo-600 font-test">${char}</span></div>`;
                i.innerHTML += `<button onclick="press('${lab}')" class="bg-white text-slate-800 rounded-[1.5rem] py-6 shadow-[0_6px_0_#cbd5e1] border-2 border-slate-200 text-4xl font-black font-test active:translate-y-1.5 active:shadow-none transition-all outline-none hover:bg-slate-50">${lab}</button>`;
            });
        }

        function generatePlayerSoal() { let q = activeColData.questions[colMyAnswered]; document.getElementById('soal-display').innerText = q.text; }

        function press(c) {
            if (timeLeft <= 0 || colMyAnswered >= targetPerKolom) return;
            let q = activeColData.questions[colMyAnswered]; colMyAnswered++; totalAnsweredOverall++;
            const b = document.getElementById('soal-box');
            if (c === q.missing) { 
                totalCorrectOverall++; b.classList.remove('correct-hit', 'wrong-flash'); void b.offsetWidth; b.classList.add('correct-hit');
            } else { 
                b.classList.remove('correct-hit', 'wrong-flash'); void b.offsetWidth; b.classList.add('wrong-flash');
            }
            updateLivePoints(); if (colMyAnswered >= targetPerKolom) document.getElementById('soal-display').innerText = "DONE"; else generatePlayerSoal();
        }

        function startSyncLeaderboard() { pollingInterval = setInterval(syncMassal, 1500); }
        function syncMassal() {
            if(timeLeft <= 0 && currentColumn === 10) return;
            let fd = new FormData(); fd.append('action', 'sync'); fd.append('room', roomCode); fd.append('role', role); fd.append('score', livePoints); fd.append('answered', colMyAnswered);
            fetch('api_massal.php', { method: 'POST', body: fd }).then(r => r.json()).then(d => { renderLiveLeaderboard(d.leaderboard, 'leaderboard-container'); });
        }

        function renderLiveLeaderboard(dataArray, targetId) {
            let html = ''; if(dataArray) dataArray.forEach((u, idx) => {
                let rank = idx + 1; let isMe = u.username === myUserName;
                let bgClass = isMe ? 'bg-indigo-50 border-indigo-200 shadow-sm' : 'bg-white border-slate-200 shadow-sm';
                
                // PERBAIKAN: Mengambil data nama rank langsung dari database
                let pRankName = getRankName(u.elo_rating);
                
                html += `
                <div class="${bgClass} border p-4 rounded-2xl flex justify-between items-center transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-black text-slate-600 border border-slate-200">${rank}</div>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-black text-slate-800 uppercase truncate w-32">${u.username}</span>
                            <span class="text-[8px] text-slate-500 uppercase tracking-widest">${pRankName}</span>
                        </div>
                    </div>
                    <span class="text-xl font-black text-indigo-600 font-test">${(parseInt(u.score)/100).toFixed(2)}</span>
                </div>`;
            });
            document.getElementById(targetId).innerHTML = html;
        }

        // --- SISTEM PERHITUNGAN FINAL ELO ---
        function checkEnd() {
            clearInterval(pollingInterval); 
            document.getElementById('app').classList.add('hidden');
            const rs = document.getElementById('result-screen'); 
            rs.classList.remove('hidden');
            
            // Sync Terakhir
            let fd = new FormData(); 
            fd.append('action', 'sync'); 
            fd.append('room', roomCode); 
            fd.append('role', role); 
            fd.append('score', livePoints); 
            fd.append('answered', colMyAnswered);
            
            fetch('api_massal.php', { method: 'POST', body: fd }).then(r => r.json()).then(d => {
                
                // Render List Sementara (Sebelum ELO Tampil)
                renderFinalLeaderboard(d.leaderboard, false);
                
                // Beri waktu 2 detik bagi Host agar koneksi peserta lain masuk, lalu proses ELO
                if(isHost) { 
                    setTimeout(() => {
                        let fdf = new FormData(); 
                        fdf.append('action', 'finish_match'); 
                        fdf.append('room', roomCode); 
                        fdf.append('role', role);
                        
                        fetch('api_massal.php', { method: 'POST', body: fdf }).then(() => pollFinalResults()); 
                    }, 2000); 
                } else {
                    pollFinalResults();
                }
            });
        }

        function pollFinalResults() {
            let fd = new FormData(); fd.append('action', 'get_final_results'); fd.append('room', roomCode);
            fetch('api_massal.php', { method: 'POST', body: fd }).then(r=>r.json()).then(d=>{
                if(d.success) {
                    const badge = document.getElementById('badge-elo-status');
                    badge.innerText = "ELO UPDATED";
                    badge.classList.remove('animate-pulse', 'bg-amber-50', 'text-amber-600', 'border-amber-200');
                    badge.classList.add('bg-emerald-50', 'text-emerald-600', 'border-emerald-200');
                    renderFinalLeaderboard(d.leaderboard, true);
                } else {
                    setTimeout(pollFinalResults, 1000);
                }
            });
        }

        function renderFinalLeaderboard(leaderboard, showElo) {
            let myRank = leaderboard.findIndex(u => u.username === myUserName) + 1;
            document.getElementById('res-my-rank').innerText = "#" + (myRank || "--");
            document.getElementById('res-my-final').innerText = (livePoints / 100).toFixed(2);
            
            let html = ''; leaderboard.forEach((u, i) => {
                let isMe = u.username === myUserName;
                
                // PERBAIKAN: Gunakan ELO terbaru (u.elo_rating) untuk pangkat akhir
                let pRank = getRankName(u.elo_rating);
                let pColor = getRankColor(u.elo_rating);

                // Update teks pangkat milik saya di kolom kiri layar
                if (isMe) {
                    document.getElementById('res-my-class').innerText = pRank;
                }
                
                // Komponen Animasi ELO Change
                let eloChangeHtml = '';
                if (showElo && u.elo_change !== undefined) {
                    let changeVal = parseInt(u.elo_change);
                    let changeColor = changeVal > 0 ? 'text-emerald-500' : (changeVal < 0 ? 'text-rose-500' : 'text-slate-500');
                    let changeBg = changeVal > 0 ? 'bg-emerald-50 border-emerald-100' : (changeVal < 0 ? 'bg-rose-50 border-rose-100' : 'bg-slate-50 border-slate-100');
                    let changeSign = changeVal > 0 ? '+' : '';
                    eloChangeHtml = `<div class="mt-1 text-[11px] font-test font-black tracking-widest ${changeColor} slide-in-up ${changeBg} px-3 py-1 rounded border inline-block">${changeSign}${changeVal} ELO</div>`;
                }

                html += `
                <div class="premium-card p-6 flex justify-between items-center ${isMe ? 'border-indigo-200 bg-indigo-50/50 shadow-md ring-1 ring-indigo-500/10' : ''}">
                    <div class="flex items-center gap-10">
                        <span class="text-4xl font-black ${i < 3 ? 'text-amber-500 drop-shadow-sm' : 'text-slate-400'}">${i+1}</span>
                        <div class="flex items-center gap-5">
                            <img src="${getRankIcon(u.elo_rating)}" class="w-10 h-10 rounded-full border border-slate-200 object-cover bg-white p-1 shadow-sm">
                            <div class="flex flex-col">
                                <span class="font-black uppercase tracking-widest text-sm ${isMe ? 'text-indigo-700' : 'text-slate-800'}">${u.username}</span>
                                <span class="text-[9px] ${pColor} font-bold uppercase tracking-widest">${pRank}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right flex flex-col items-end">
                        <span class="text-[9px] text-slate-500 uppercase tracking-widest mb-1">Final Score</span>
                        <span class="text-4xl font-test font-black ${isMe ? 'text-indigo-600' : 'text-slate-600'} leading-none">${(parseInt(u.score)/100).toFixed(2)}</span>
                        ${eloChangeHtml}
                    </div>
                </div>`;
            });
            document.getElementById('final-leaderboard').innerHTML = html;
        }
    </script>
</body>
</html>