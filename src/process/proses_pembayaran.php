<?php
session_start();
require_once __DIR__ . "/../includes/config.php"; 

// 1. Ambil pengaturan situs dari database
$res_settings = mysqli_query($conn, "SELECT * FROM site_settings");
$d = []; 
if ($res_settings) {
    while($row = mysqli_fetch_assoc($res_settings)) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}

// 2. Tangkap data dari register_user.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $_SESSION['temp_reg'] = $_POST;
}

$userData = $_SESSION['temp_reg'] ?? null;
if (!$userData) {
    header("Location: ../pages/register_user.php");
    exit();
}

// 3. Identifikasi Data Pendaftar
$username    = trim($userData['username'] ?? 'User');
$phone       = trim($userData['phone'] ?? '08123456789');
$email       = trim($userData['email'] ?? '-');
$package     = $userData['package'] ?? 'Full Access';
$referred_by = trim($userData['referred_by'] ?? ''); // Menangkap kode referral pengundang

// 4. Hitung Harga Berdasarkan Paket
$harga_str = ($package === 'Full Access' || $package === 'Full') ? ($d['p2_price'] ?? '150000') : ($d['p1_price'] ?? '100000');
$harga = (int) preg_replace('/[^0-9]/', '', $harga_str);

// 5. LOGIKA SIMPAN KE DB & REDIRECT WA
if (isset($_POST['proses_konfirmasi'])) {
    $pass_hash = password_hash($userData['password'], PASSWORD_DEFAULT);
    $created_at = date('Y-m-d H:i:s');
    $alamat = mysqli_real_escape_string($conn, $userData['alamat'] ?? '-');
    $umur = (int)($userData['umur'] ?? 0);
    
    // --- LOGIKA REFERRAL BARU ---
    // Generate kode referral unik untuk user baru yang sedang mendaftar
    $new_referral_code = "MPA" . strtoupper(substr(md5(uniqid($username, true)), 0, 5));
    $ref_by_clean = mysqli_real_escape_string($conn, $referred_by);

    // Batas Login: Akademik/Psikologi = 4, Full Access = 9999
    $max_login = ($package === 'Full Access' || $package === 'Full') ? 9999 : 4;

    // Tambahkan kolom referral_code dan referred_by ke dalam query INSERT
    $query = "INSERT INTO users (
                referral_code, 
                referred_by, 
                username, 
                email, 
                password, 
                phone, 
                alamat, 
                umur, 
                package, 
                harga_paket, 
                max_daily_login, 
                is_active, 
                created_at
              ) VALUES (
                '$new_referral_code', 
                '$ref_by_clean', 
                '$username', 
                '$email', 
                '$pass_hash', 
                '$phone', 
                '$alamat', 
                '$umur', 
                '$package', 
                '$harga', 
                '$max_login', 
                0, 
                '$created_at'
              )";

    if (mysqli_query($conn, $query)) {
        $admin_wa = $d['admin_whatsapp'] ?? '628123456789';
        $pesan_wa = "Halo Admin " . ($d['site_title'] ?? 'MPA Academy') . ",\n\nSaya ingin konfirmasi pendaftaran:\n";
        $pesan_wa .= "Username: *$username*\n";
        $pesan_wa .= "Paket: *$package*\n";
        $pesan_wa .= "Total: *IDR " . number_format($harga, 0, ',', '.') . "*\n";
        if(!empty($referred_by)) {
            $pesan_wa .= "Ref Code: *$referred_by*\n";
        }
        $pesan_wa .= "\nMohon segera aktifkan akun saya. Terima kasih.";
        
        $url_wa = "https://api.whatsapp.com/send?phone=$admin_wa&text=" . urlencode($pesan_wa);
        
        unset($_SESSION['temp_reg']);
        header("Location: $url_wa");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout | <?= $d['site_title'] ?? 'MPA Academy'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .premium-card { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); }
        .glass-effect { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .animate-glow { animation: glow 2s infinite alternate; }
        @keyframes glow { from { box-shadow: 0 0 5px #4f46e5; } to { box-shadow: 0 0 20px #4f46e5; } }
    </style>
</head>
<body class="antialiased text-slate-900">

    <div class="max-w-6xl mx-auto py-12 px-6">
        <div class="text-center mb-12">
            <h2 class="text-xs font-black text-indigo-600 uppercase tracking-[0.4em] mb-4">Secure Payment Gateway</h2>
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900">Selesaikan Pembayaran Anda</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7">
                <div class="bg-white rounded-[3rem] p-8 md:p-14 shadow-2xl shadow-slate-200 border border-slate-100">
                    
                    <div class="premium-card rounded-[2.5rem] p-8 md:p-12 text-white relative overflow-hidden mb-12">
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-16">
                                <div class="flex items-center gap-4">
                                    <div class="bg-white/10 backdrop-blur-md p-3 rounded-2xl border border-white/20">
                                        <i class="fas fa-university text-2xl text-amber-400"></i>
                                    </div>
                                    <span class="font-bold tracking-[0.2em] text-[10px] uppercase opacity-60">Official Bank Jago Account</span>
                                </div>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Jago_logo.svg/2560px-Bank_Jago_logo.svg.png" class="h-6 opacity-80 brightness-0 invert" alt="Jago">
                            </div>
                            
                            <div class="mb-12">
                                <p class="text-[9px] text-indigo-400 font-black uppercase tracking-[0.3em] mb-4">Nomor Rekening Tujuan</p>
                                <div class="flex items-center gap-6">
                                    <h3 id="norek_val" class="text-3xl md:text-5xl font-mono font-bold tracking-widest">1021 5979 7772</h3>
                                    <button onclick="copyAccount()" class="hover:text-indigo-400 transition-colors text-xl"><i class="far fa-copy"></i></button>
                                </div>
                            </div>

                            <div class="flex justify-between items-end">
                                <div>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mb-1">Atas Nama</p>
                                    <p class="font-extrabold text-sm tracking-tight uppercase">MANAKARRA POLICE ACADEMY</p>
                                </div>
                                <div class="bg-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-[9px] font-black border border-emerald-500/20 uppercase">Verified Merchant</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center flex-shrink-0 text-indigo-600 shadow-sm border border-slate-100"><i class="fas fa-shield-check"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm mb-1">Transfer & Simpan Bukti</h4>
                                <p class="text-slate-500 text-[11px] leading-relaxed">Silakan transfer sesuai nominal dan ambil screenshot bukti bayar.</p>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center flex-shrink-0 text-emerald-600 shadow-sm border border-slate-100"><i class="fas fa-bolt"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm mb-1">Konfirmasi Cepat</h4>
                                <p class="text-slate-500 text-[11px] leading-relaxed">Klik tombol di bawah untuk mengirim konfirmasi pendaftaran ke admin.</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="proses_konfirmasi" value="1">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-black py-6 rounded-[2.5rem] shadow-2xl transition-all flex items-center justify-center gap-4 group animate-glow">
                            <span class="uppercase tracking-[0.2em] text-sm">Konfirmasi via WhatsApp</span>
                            <i class="fab fa-whatsapp text-2xl group-hover:scale-125 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-5 lg:sticky lg:top-10">
                <div class="glass-effect rounded-[3rem] p-10 shadow-2xl border border-white">
                    <h3 class="text-center font-black text-slate-400 text-[10px] uppercase tracking-[0.4em] mb-12">Order Summary</h3>
                    
                    <div class="space-y-10">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Package</p>
                                <p class="font-black text-slate-900 text-2xl tracking-tighter uppercase italic"><?= htmlspecialchars($package) ?></p>
                            </div>
                            <div class="w-14 h-14 bg-white rounded-3xl flex items-center justify-center text-slate-300 shadow-xl border border-slate-50"><i class="fas fa-crown text-xl"></i></div>
                        </div>

                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Cadet Profile</p>
                                <p class="font-bold text-slate-800 tracking-tight"><?= htmlspecialchars($username) ?></p>
                                <p class="text-[11px] text-slate-400 italic">Code Ref: <?= !empty($referred_by) ? $referred_by : '-' ?></p>
                            </div>
                            <div class="w-14 h-14 bg-white rounded-3xl flex items-center justify-center text-slate-300 shadow-xl border border-slate-50"><i class="fas fa-user-shield text-xl"></i></div>
                        </div>

                        <div class="pt-10 border-t border-slate-200">
                            <div class="bg-indigo-600 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-indigo-200 text-center relative overflow-hidden">
                                <p class="text-[10px] text-indigo-200 uppercase font-black tracking-[0.3em] mb-4">Total Investment</p>
                                <div class="flex items-center justify-center gap-2 relative z-10">
                                    <span class="text-xl font-bold opacity-40">IDR</span>
                                    <span class="text-5xl font-black tracking-tighter"><?= number_format($harga, 0, ',', '.') ?></span>
                                </div>
                                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyAccount() {
            const el = document.createElement('textarea');
            el.value = '102159797772';
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            alert('Nomor rekening Bank Jago berhasil disalin!');
        }
    </script>
</body>
</html>