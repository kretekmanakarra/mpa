<?php
session_start();
require 'config.php'; 

// 1. Ambil pengaturan situs dari database untuk sinkronisasi identitas
$res_settings = mysqli_query($conn, "SELECT * FROM site_settings");
$d = []; 
if ($res_settings) {
    while($row = mysqli_fetch_assoc($res_settings)) { 
        $d[$row['meta_key']] = $row['meta_value']; 
    }
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Ambil data user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // A. Verifikasi Password
        if (password_verify($password, $user['password'])) {
            
            // B. Cek Status Aktivasi (is_active)
            if ($user['is_active'] == 0) {
                $_SESSION['username_temp'] = $user['username'];
                $error = "Akun Anda belum aktif. Silakan konfirmasi pembayaran ke Admin.";
            } 
            else {
                // C. Cek Batas Waktu Masa Aktif (expiry_date)
                $is_expired = false;
                if (!empty($user['expiry_date'])) {
                    $now = time();
                    $expiry = strtotime($user['expiry_date']);

                    if ($now > $expiry) {
                        // Jika sudah melewati batas waktu, otomatis nonaktifkan di DB
                        mysqli_query($conn, "UPDATE users SET is_active = 0 WHERE id = " . $user['id']);
                        $is_expired = true;
                    }
                }

                if ($is_expired) {
                    $_SESSION['username'] = $user['username'];
                    header("Location: expired_session.php");
                    exit();
                } else {
                    
                    // --- D. LOGIKA PEMBATASAN LOGIN HARIAN DINAMIS ---
                    $today = date('Y-m-d');
                    
                    // Jika max_daily_login bernilai 0, maka dianggap tanpa batas (9999)
                    $max_allowed = ($user['max_daily_login'] > 0) ? $user['max_daily_login'] : 9999;
                    
                    $allow_access = false;

                    if ($user['last_login_date'] != $today) {
                        // Jika hari baru, reset hitungan jadi 1 dan update tanggal
                        mysqli_query($conn, "UPDATE users SET login_count = 1, last_login_date = '$today' WHERE id = " . $user['id']);
                        $allow_access = true;
                    } else {
                        // Jika hari yang sama, cek apakah sudah mencapai limit
                        if ($user['login_count'] < $max_allowed) {
                            mysqli_query($conn, "UPDATE users SET login_count = login_count + 1 WHERE id = " . $user['id']);
                            $allow_access = true;
                        } else {
                            $error = "Batas login harian Anda ($max_allowed x) telah habis. Silakan kembali besok.";
                            $allow_access = false;
                        }
                    }

                    if ($allow_access) {
                        // --- LOGIKA LEVEL & PANGKAT CASIS ---
                        $elo = isset($user['elo_rating']) ? (int)$user['elo_rating'] : 1000; // Default 1000 jika kosong

                        // Hierarki kepangkatan Arena Battle / Kuis
                        if ($elo < 1200) {
                            $level = "Sentinel"; // Pasukan Penjaga
                        } elseif ($elo >= 1200 && $elo < 1500) {
                            $level = "Striker"; // Pasukan Penyerang
                        } elseif ($elo >= 1500 && $elo < 1800) {
                            $level = "Vanguard"; // Garda Terdepan
                        } elseif ($elo >= 1800 && $elo < 2100) {
                            $level = "Phantom"; // Pasukan Bayangan (Elite)
                        } else {
                            $level = "Apex Commander"; // Puncak Rantai Komando
                        }

                        // --- MENYIMPAN KE SESSION ---
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['package'] = $user['package'];
                        $_SESSION['elo_rating'] = $elo; // Menyimpan ELO untuk Arena
                        $_SESSION['level_casis'] = $level; // Menyimpan Level Kepangkatan
                        
                        header("Location: dashboard_casis.php");
                        exit();
                    }
                }
            }
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member | <?= $d['site_title'] ?? 'MPA Academy'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 2.5rem;
            border-radius: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 400px;
        }
        .btn-navy {
            background: #0f172a;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 0.75rem;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-navy:hover {
            background: #1e293b;
            color: white;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            background: #f8fafc;
        }
        .fw-800 { font-weight: 800; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-800 text-dark">Login <span style="color:#0056b3;">Member</span></h2>
        <p class="text-muted small">Akses dashboard simulasi CAT Anda</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small border-0 text-center rounded-3 mb-4">
            <i class="fas fa-exclamation-circle me-1"></i> <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0" placeholder="Username Anda" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" name="login" class="btn btn-navy w-100 mb-3 shadow">
            MASUK KE DASHBOARD
        </button>
        <div class="text-center">
            <p class="small text-muted">Belum punya akun? <a href="/register" class="fw-bold text-decoration-none" style="color:#0056b3;">Daftar Sekarang</a></p>
        </div>
    </form>
</div>

</body>
</html>