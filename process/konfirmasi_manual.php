<?php
session_start();

$order = $_SESSION['manual_order'] ?? null;
if (!$order) {
    header("Location: register_user.php");
    exit();
}

$bank_name = "Bank Jago";
$rek_num   = "102159797772";
$rek_name  = "ADMIN MANAKARRA";
$wa_number = "6285159486669";

$message = "Halo Admin Manakarra,\n\n" .
           "Saya ingin konfirmasi pembayaran manual:\n" .
           "--------------------------------\n" .
           "👤 *Username:* " . $order['username'] . "\n" .
           "📦 *Paket:* " . $order['package'] . "\n" .
           "💰 *Nominal:* Rp " . number_format($order['price'], 0, ',', '.') . "\n" .
           "--------------------------------\n\n" .
           "Berikut saya lampirkan bukti transfernya.";
           
$wa_link = "https://wa.me/$wa_number?text=" . urlencode($message);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | Manakarra Police Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }
        .ticket-edge {
            position: relative;
        }
        .ticket-edge::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 20px;
            background-image: radial-gradient(circle, transparent 10px, white 10px);
            background-size: 30px 40px;
            background-position: -15px 0;
        }
        .glow-button {
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.4);
        }
        .glow-button:hover {
            box-shadow: 0 20px 25px -5px rgba(34, 197, 94, 0.5);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 bg-slate-50">

    <div class="max-w-md w-full">
        <div class="flex items-center justify-center gap-3 mb-8">
            <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white shadow-xl">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div>
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-tighter leading-none">Manakarra</h2>
                <p class="text-[9px] font-bold text-indigo-600 uppercase tracking-[0.3em]">Academy</p>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden border border-slate-100 relative">
            
            <div class="bg-slate-900 pt-10 pb-12 px-8 text-center text-white relative">
                <div class="absolute top-0 right-0 p-6 opacity-10">
                    <i class="fas fa-file-invoice-dollar text-6xl"></i>
                </div>
                
                <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.2em] mb-3">Total Pembayaran</p>
                <div class="flex justify-center items-center gap-2">
                    <span class="text-xl font-medium text-slate-400">Rp</span>
                    <span class="text-5xl font-black tracking-tighter text-white">
                        <?= number_format($order['price'], 0, ',', '.') ?>
                    </span>
                </div>
                
                <div class="mt-6 inline-flex items-center gap-3 bg-white/5 border border-white/10 backdrop-blur-md rounded-2xl px-4 py-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                    </span>
                    <span class="text-[10px] font-bold text-slate-200 uppercase tracking-widest">Waiting for Transfer</span>
                </div>
            </div>

            <div class="px-8 pb-10 -mt-6 relative z-10">
                <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <img src="uploads/bank_jago.png" 
                             alt="Bank Jago" class="h-6 opacity-90">
                        <span class="text-[9px] font-black text-slate-400 bg-slate-100 px-2 py-1 rounded-md">MANUAL CHECKOUT</span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Nomor Rekening</p>
                            <div class="flex items-center justify-between bg-slate-50 rounded-2xl p-4 border border-slate-100 group transition-all hover:border-indigo-200">
                                <span class="font-mono text-xl font-extrabold text-slate-800 tracking-wider" id="rekText">1021 5979 7772</span>
                                <button onclick="copyRek()" class="bg-white text-indigo-600 shadow-sm border border-slate-100 w-10 h-10 rounded-xl flex items-center justify-center transition-all hover:bg-indigo-600 hover:text-white active:scale-90">
                                    <i class="far fa-copy"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center px-1">
                            <div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Nama Penerima</p>
                                <p class="font-extrabold text-slate-700 text-sm tracking-tight"><?= $rek_name ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Metode</p>
                                <p class="font-extrabold text-slate-700 text-sm tracking-tight">Transfer Bank</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 mb-10">
                    <h4 class="text-[11px] font-black text-slate-900 uppercase tracking-[0.1em] flex items-center gap-2">
                        <span class="w-4 h-[2px] bg-indigo-600"></span> Langkah Aktivasi
                    </h4>
                    <div class="grid gap-3">
                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-indigo-50/50 border border-indigo-100/30">
                            <div class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-[10px] font-bold flex-shrink-0">1</div>
                            <p class="text-[11px] text-slate-600 leading-relaxed font-medium">Transfer tepat <strong class="text-slate-900 font-bold text-xs leading-none">Rp <?= number_format($order['price'], 0, ',', '.') ?></strong>. Jangan dibulatkan agar sistem mudah mengenali.</p>
                        </div>
                        <div class="flex items-start gap-3 p-3 rounded-2xl hover:bg-slate-50 transition-colors">
                            <div class="w-6 h-6 rounded-lg bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold flex-shrink-0">2</div>
                            <p class="text-[11px] text-slate-600 leading-relaxed font-medium">Foto atau screenshot bukti transfer Anda yang berhasil.</p>
                        </div>
                        <div class="flex items-start gap-3 p-3 rounded-2xl hover:bg-slate-50 transition-colors">
                            <div class="w-6 h-6 rounded-lg bg-slate-200 text-slate-600 flex items-center justify-center text-[10px] font-bold flex-shrink-0">3</div>
                            <p class="text-[11px] text-slate-600 leading-relaxed font-medium">Klik tombol di bawah untuk mengirim bukti ke Admin & aktivasi akun seketika.</p>
                        </div>
                    </div>
                </div>

                <a href="<?= $wa_link ?>" target="_blank" class="glow-button block w-full py-5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-[1.5rem] font-extrabold text-center transition-all flex items-center justify-center gap-3 group">
                    <i class="fab fa-whatsapp text-2xl"></i> 
                    <span class="tracking-tight uppercase text-sm">Kirim Bukti Pembayaran</span>
                </a>
                
                <a href="register_user.php" class="block w-full mt-6 text-center text-[10px] font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-[0.2em]">
                    Batalkan Pesanan
                </a>

            </div>
        </div>

        <p class="text-center text-[10px] text-slate-400 mt-10 font-medium">
            Sistem Pembayaran Terenkripsi & Aman <br> 
            <span class="text-slate-900 font-bold">Manakarra Police Academy © 2024</span>
        </p>

    </div>

    <div id="copyToast" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white text-[10px] font-bold px-6 py-3 rounded-2xl shadow-2xl opacity-0 transition-all pointer-events-none z-50 tracking-widest uppercase">
        Nomor Rekening Disalin
    </div>

    <script>
        function copyRek() {
            const text = "102159797772";
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('copyToast');
                toast.classList.remove('opacity-0', 'translate-y-4');
                toast.classList.add('opacity-100', '-translate-y-0');
                
                setTimeout(() => {
                    toast.classList.remove('opacity-100', '-translate-y-0');
                    toast.classList.add('opacity-0', 'translate-y-4');
                }, 2500);
            });
        }
    </script>
</body>
</html>