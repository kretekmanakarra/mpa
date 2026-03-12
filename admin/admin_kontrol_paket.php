<?php
// Koneksi database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'cat_simulation';
$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Proses Update Status (Jika ada request AJAX)
if (isset($_POST['update_id'])) {
    $id = $_POST['update_id'];
    $status = $_POST['new_status'];
    $update_query = "UPDATE kepribadian_bintara SET status = '$status' WHERE id = '$id'";
    if ($koneksi->query($update_query)) {
        echo "success";
    } else {
        echo "error";
    }
    exit;
}

// Ambil data paket
$query = "SELECT * FROM kepribadian_bintara";
$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control - Paket Kepribadian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        
        /* Toggle Switch Styling */
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 20px; width: 20px;
            left: 3px; bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider { background-color: #2563eb; }
        input:checked + .slider:before { transform: translateX(24px); }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">System Control Center</h1>
                <p class="text-slate-500">Kunci atau buka akses paket simulasi secara instan.</p>
            </div>
            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-200">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-bold text-slate-700">Server Active</span>
            </div>
        </div>

        <div class="glass-card rounded-[2rem] shadow-xl overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-bottom border-slate-200">
                        <th class="px-8 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider">Info Paket</th>
                        <th class="px-8 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-8 py-5 text-sm font-bold text-slate-400 uppercase tracking-wider text-right">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-blue-50/30 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-lg"><?= $row['nama_paket'] ?></div>
                                    <div class="text-sm text-slate-400"><?= substr($row['deskripsi'], 0, 50) ?>...</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span id="status-label-<?= $row['id'] ?>" 
                                  class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest <?= $row['status'] == 'aktif' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?>">
                                <?= $row['status'] == 'aktif' ? 'Open' : 'Locked' ?>
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <span class="text-sm font-semibold text-slate-500">Akses:</span>
                                <label class="switch">
                                    <input type="checkbox" 
                                           class="status-toggle" 
                                           data-id="<?= $row['id'] ?>" 
                                           <?= $row['status'] == 'aktif' ? 'checked' : '' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-center">
            <div class="text-slate-400 text-sm flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                Perubahan status akan langsung berdampak pada halaman pilihan paket siswa.
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.status-toggle').on('change', function() {
                const packetId = $(this).data('id');
                const isChecked = $(this).is(':checked');
                const newStatus = isChecked ? 'aktif' : 'terkunci';
                const label = $(`#status-label-${packetId}`);

                // Efek loading ringan pada label
                label.css('opacity', '0.5');

                $.ajax({
                    url: 'admin_kontrol_paket.php', // Mengirim ke file ini sendiri
                    method: 'POST',
                    data: {
                        update_id: packetId,
                        new_status: newStatus
                    },
                    success: function(response) {
                        if (response === "success") {
                            // Update tampilan label
                            if (isChecked) {
                                label.text('Open').removeClass('bg-red-100 text-red-600').addClass('bg-green-100 text-green-600');
                            } else {
                                label.text('Locked').removeClass('bg-green-100 text-green-600').addClass('bg-red-100 text-red-600');
                            }
                        } else {
                            alert("Gagal memperbarui status ke database.");
                        }
                        label.css('opacity', '1');
                    },
                    error: function() {
                        alert("Terjadi kesalahan koneksi.");
                        label.css('opacity', '1');
                    }
                });
            });
        });
    </script>
</body>
</html>