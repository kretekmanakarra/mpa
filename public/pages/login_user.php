<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member</title>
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

    <div id="message-container"></div>

    <form id="login-form">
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
        <button type="submit" class="btn btn-navy w-100 mb-3 shadow">
            MASUK KE DASHBOARD
        </button>
        <div class="text-center">
            <p class="small text-muted">Belum punya akun? <a href="../register.php" class="fw-bold text-decoration-none" style="color:#0056b3;">Daftar Sekarang</a></p>
        </div>
    </form>
</div>

<script src="../../js/login.js"></script>

</body>
</html>