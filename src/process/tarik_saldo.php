<?php
session_start();
require_once __DIR__ . "/../config.php";

if (!isset($_SESSION['username'])) {
    header("Location: login_user.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? 0;
$username_sess = $_SESSION['username'];

// Ambil data user
$query_user = "SELECT * FROM users WHERE id = $user_id";
$res_user = $conn->query($query_user);
$userData = ($res_user) ? $res_user->fetch_assoc() : null;

if (!$userData) {
    die("Data user tidak ditemukan.");
}

$my_code = $userData['referral_code'] ?? 'N/A';

// Hitung total referral
$sql_ref = "SELECT COUNT(*) as total FROM users WHERE referred_by = '$my_code'";
$res_ref = $conn->query($sql_ref);
$count_ref = ($res_ref) ? $res_ref->fetch_assoc()['total'] : 0;

$target_ref = 10;
$total_reward = floor($count_ref / $target_ref) * 50000;

// Hitung saldo ditarik
$already_wd = 0;
$query_wd = "SELECT SUM(amount) as total_wd FROM withdrawals WHERE id_user = $user_id AND status != 'rejected'";
$res_wd = $conn->query($query_wd);
if ($res_wd && $row_wd = $res_wd->fetch_assoc()) {
    $already_wd = $row_wd['total_wd'] ?? 0;
}

$saldo_tersedia = $total_reward - $already_wd;

// Proses form
$error_msg = "";
if (isset($_POST['proses_tarik'])) {
    $metode = mysqli_real_escape_string($conn, $_POST['metode']);
    $nama_bank = ($metode == "TRANSFER BANK") ? mysqli_real_escape_string($conn, $_POST['nama_bank']) : $metode;
    $nomor_tujuan = mysqli_real_escape_string($conn, $_POST['nomor_tujuan']);
    $jumlah_tarik = (int)$_POST['jumlah_tarik'];

    if ($jumlah_tarik > $saldo_tersedia || $jumlah_tarik < 50000) {
        $error_msg = "Saldo tidak mencukupi (Min. Rp 50.000)";
    } else {
        $final_method = ($metode == "TRANSFER BANK") ? "BANK: " . $nama_bank : $metode;
        $sql_insert = "INSERT INTO withdrawals (id_user, amount, method, account_number, status, created_at) 
                       VALUES ($user_id, $jumlah_tarik, '$final_method', '$nomor_tujuan', 'pending', NOW())";
        if ($conn->query($sql_insert)) {
            header("Location: dashboard_casis.php?status=wd_pending");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payout Center | MPA Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif; 
            color: #1e293b;
        }
        .premium-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        }
        .balance-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        }
        .input-focus-effect:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .step-badge {
            background: #eff6ff;
            color: #2563eb;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center py-12 px-4">

    <div class="w-full max-w-xl">
        <div class="mb-8">
            <a href="dashboard_casis.php" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors">
                <i class="fas fa-chevron-left text-[10px]"></i>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="premium-card rounded-3xl overflow-hidden">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Pencairan Dana</h1>
                    <p class="text-sm text-slate-500">Konversi reward referral Anda ke saldo riil.</p>
                </div>
                <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>

            <div class="p-8">
                <div class="balance-gradient rounded-2xl p-6 text-white relative overflow-hidden shadow-lg shadow-slate-200">
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-60">Saldo Tersedia</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-sm font-medium opacity-80">Rp</span>
                                <h2 class="text-3xl font-bold tracking-tight"><?= number_format($saldo_tersedia, 0, ',', '.') ?></h2>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] opacity-60">Total Reward</span>
                            <p class="text-sm font-semibold mt-1">Rp <?= number_format($total_reward, 0, ',', '.') ?></p>
                        </div>
                    </div>
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-white/5 rounded-full"></div>
                </div>

                <?php if ($error_msg): ?>
                    <div class="mt-6 flex items-center gap-3 p-4 bg-rose-50 border border-rose-100 rounded-xl text-rose-600">
                        <i class="fas fa-circle-exclamation text-sm"></i>
                        <span class="text-xs font-bold uppercase tracking-wide"><?= $error_msg ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="mt-8 space-y-6">
                    
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="step-badge">1</span>
                            <label class="text-xs font-bold text-slate-700 uppercase tracking-widest">Metode Penarikan</label>
                        </div>
                        <div class="relative">
                            <select name="metode" id="metode" onchange="checkMethod()" class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl font-semibold text-slate-700 outline-none appearance-none cursor-pointer input-focus-effect transition-all text-sm">
                                <option value="DANA">DANA (E-Wallet)</option>
                                <option value="OVO">OVO (E-Wallet)</option>
                                <option value="GOPAY">GOPAY (E-Wallet)</option>
                                <option value="TRANSFER BANK">Transfer Bank (Manual Check)</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>

                    <div id="bankArea" class="space-y-3 hidden animate__animated animate__fadeIn">
    <div class="flex items-center gap-3">
        <span class="step-badge">2</span>
        <label class="text-xs font-bold text-slate-700 uppercase tracking-widest">Pilih Bank</label>
    </div>
    <div class="relative">
        <select name="nama_bank" class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl font-semibold text-slate-700 outline-none appearance-none cursor-pointer input-focus-effect transition-all text-sm">
            <optgroup label="Bank Nasional (BUMN)">
                <option value="BCA">BCA (Bank Central Asia)</option>
                <option value="BRI">BRI (Bank Rakyat Indonesia)</option>
                <option value="BNI">BNI (Bank Negara Indonesia)</option>
                <option value="MANDIRI">Bank Mandiri</option>
                <option value="BSI">BSI (Bank Syariah Indonesia)</option>
                <option value="BTN">BTN (Bank Tabungan Negara)</option>
            </optgroup>
            <optgroup label="Bank Swasta & Nasional">
                <option value="CIMB">CIMB Niaga</option>
                <option value="PERMATA">Bank Permata</option>
                <option value="DANAMON">Bank Danamon</option>
                <option value="PANIN">Panin Bank</option>
                <option value="MAYBANK">Maybank Indonesia</option>
                <option value="OCBC">OCBC NISP</option>
            </optgroup>
            <optgroup label="Bank Digital (Populer)">
                <option value="JAGO">Bank Jago / Artos</option>
                <option value="SEABANK">SeaBank (Shopee)</option>
                <option value="NEO">Bank Neo Commerce</option>
                <option value="ALOBANK">Allo Bank</option>
                <option value="BLU">Blu by BCA Digital</option>
                <option value="DIGIBANK">Digibank by DBS</option>
            </optgroup>
        </select>
        <i class="fas fa-university absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
    </div>
</div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="step-badge">3</span>
                            <label class="text-xs font-bold text-slate-700 uppercase tracking-widest">No. Rekening / VA / HP</label>
                        </div>
                        <input type="text" name="nomor_tujuan" placeholder="Masukkan nomor tujuan..." class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl font-semibold text-slate-700 outline-none input-focus-effect transition-all text-sm" required>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="step-badge">4</span>
                            <label class="text-xs font-bold text-slate-700 uppercase tracking-widest">Jumlah Penarikan</label>
                        </div>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm border-r border-slate-200 pr-3">Rp</div>
                            <input type="number" name="jumlah_tarik" value="<?= ($saldo_tersedia >= 50000) ? $saldo_tersedia : 0 ?>" class="w-full bg-slate-50 border border-slate-200 p-4 pl-16 rounded-xl font-bold text-slate-800 outline-none input-focus-effect transition-all text-sm" required>
                        </div>
                        <p class="text-[10px] text-slate-400 font-medium italic">Minimal penarikan Rp 50.000</p>
                    </div>

                    <div class="pt-6">
                        <button type="submit" name="proses_tarik" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-bold text-sm shadow-lg shadow-blue-100 transition-all active:scale-[0.98] flex items-center justify-center gap-3 <?= ($saldo_tersedia < 50000) ? 'opacity-50 cursor-not-allowed grayscale' : '' ?>"
                                <?= ($saldo_tersedia < 50000) ? 'disabled' : '' ?>>
                            <i class="fas fa-paper-plane text-xs"></i>
                            Kirim Permintaan WD
                        </button>
                        
                        <div class="mt-8 flex items-center justify-center gap-2">
                            <i class="fas fa-shield-check text-emerald-500 text-xs"></i>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Secured & Encrypted System</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <p class="text-center mt-8 text-xs font-medium text-slate-400">
            Proses verifikasi membutuhkan waktu 1x24 jam. <br>
            Butuh bantuan? <a href="#" class="text-blue-600 hover:underline">Hubungi Admin Elite</a>
        </p>
    </div>

    <script>
        function checkMethod() {
            const method = document.getElementById('metode').value;
            const bankArea = document.getElementById('bankArea');
            if(method === 'TRANSFER BANK') {
                bankArea.classList.remove('hidden');
            } else {
                bankArea.classList.add('hidden');
            }
        }
    </script>
</body>
</html>