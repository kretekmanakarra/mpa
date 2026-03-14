<?php
session_start();

// 1. PROTEKSI HALAMAN & SESSION
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'] ?? 'Peserta';
$userId   = $_SESSION['user_id'];
require_once __DIR__ . "/../config.php";

// Mengambil 50 soal secara acak
$query = mysqli_query($conn, "SELECT * FROM pengetahuan_kepolisian2 ORDER BY RAND() LIMIT 50");
$list_soal = [];

while ($row = mysqli_fetch_assoc($query)) {
    $soal_id = $row['id'];
    $query_opsi = mysqli_query($conn, "SELECT * FROM opsi_kepolisian2 WHERE soal_id = '$soal_id' ORDER BY RAND()");
    $options = [];
    while ($opsi = mysqli_fetch_assoc($query_opsi)) {
        $options[] = [
            "text" => $opsi['teks_opsi'],
            "is_correct" => (bool)$opsi['is_correct'],
            "rationale" => ($opsi['is_correct'] == 1) ? $row['penjelasan_benar'] : $row['penjelasan_salah']
        ];
    }
    $list_soal[] = [
        "pertanyaan" => $row['pertanyaan'],
        "petunjuk" => $row['petunjuk'],
        "options" => $options,
        "answered" => false,
        "user_choice" => null 
    ];
}
?>

<!DOCTYPE html>
<html lang="id" ng-app="CatApp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT Premium | Manakarra Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
    <style>
        :root { 
            --p-color: #1e40af; 
            --p-dark: #1e3a8a;
            --success: #10b981; 
            --danger: #ef4444; 
            --bg: #f8fafc;
            --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        body { 
            background: var(--bg); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            padding-top: 100px; 
            color: #1e293b;
        }

        /* Modern Navbar */
        .navbar { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(226, 232, 240, 0.5);
            padding: 15px 0;
        }
        .navbar-brand { font-weight: 800; letter-spacing: -1px; }

        /* Premium Quiz Card */
        .quiz-card { 
            border: none; 
            border-radius: 30px; 
            box-shadow: var(--card-shadow);
            background: #ffffff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Glassmorphism Progress */
        .progress-container { 
            height: 10px; 
            background: #f1f5f9; 
            border-radius: 30px; 
            overflow: hidden; 
            margin-bottom: 35px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }
        .progress-fill { 
            background: linear-gradient(90deg, #3b82f6, var(--p-color)); 
            height: 100%; 
            transition: width 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Elegant Options */
        .opt-box { 
            border: 1.5px solid #f1f5f9; 
            border-radius: 20px; 
            padding: 20px 25px; 
            margin-bottom: 15px; 
            cursor: pointer; 
            transition: all 0.25s ease;
            background: #ffffff;
            position: relative;
        }
        .opt-box:hover:not(.disabled) { 
            border-color: #cbd5e1; 
            background: #fdfdfe; 
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }
        .opt-box.is-correct { 
            border-color: var(--success) !important; 
            background-color: #f0fdf4 !important;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.1);
        }
        .opt-box.is-wrong { 
            border-color: var(--danger) !important; 
            background-color: #fef2f2 !important;
            box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.1);
        }
        .opt-letter {
            width: 32px; height: 32px;
            background: #f1f5f9;
            color: var(--p-color);
            display: inline-flex;
            align-items: center; justify-content: center;
            border-radius: 10px;
            font-weight: 800;
            margin-right: 15px;
            transition: 0.2s;
        }
        .is-correct .opt-letter { background: var(--success); color: white; }
        .is-wrong .opt-letter { background: var(--danger); color: white; }

        /* Sidebar Numbers */
        .nav-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; }
        .nav-item { 
            aspect-ratio: 1/1; border-radius: 15px; border: 1.5px solid #f1f5f9; 
            display: flex; align-items: center; justify-content: center; 
            font-weight: 700; cursor: pointer; background: #fff; font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .nav-item:hover { border-color: var(--p-color); color: var(--p-color); }
        .nav-item.active { background: var(--p-color); color: #fff; border-color: var(--p-color); box-shadow: 0 8px 15px rgba(30, 64, 175, 0.3); }
        .nav-item.answered { background: var(--success); color: #fff; border-color: var(--success); }

        /* Animations */
        .fade-in { animation: fadeIn 0.4s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        [ng-cloak] { display: none !important; }

        /* Custom Button */
        .btn-premium {
            background: var(--p-color);
            color: white;
            border-radius: 15px;
            padding: 12px 35px;
            font-weight: 700;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(30, 64, 175, 0.25);
            transition: all 0.3s ease;
        }
        .btn-premium:hover { 
            background: var(--p-dark); 
            transform: translateY(-2px); 
            box-shadow: 0 15px 20px -3px rgba(30, 64, 175, 0.3);
            color: white;
        }
    </style>
</head>
<body ng-controller="QuizCtrl" ng-cloak>

<nav class="navbar fixed-top">
    <div class="container d-flex justify-content-between align-items-center px-4 px-md-2">
        <span class="navbar-brand text-primary">🛡️ MANAKARRA <span class="text-dark">ACADEMY</span></span>
        <div class="d-flex align-items-center gap-3 bg-white px-3 py-2 rounded-pill shadow-sm border border-light">
            <div class="text-end d-none d-md-block">
                <div class="fw-bold small lh-1"><?= htmlspecialchars($username) ?></div>
                <small class="text-muted" style="font-size: 10px;">SISWA MPA</small>
            </div>
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:35px; height:35px;"><?= strtoupper(substr($username, 0, 1)) ?></div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row g-4 justify-content-center" ng-if="!isDone">
        <div class="col-lg-8">
            <div class="card quiz-card">
                <div class="progress-container">
                    <div class="progress-fill" ng-style="{'width': ((currIdx + 1) / questions.length * 100) + '%'}"></div>
                </div>
                <div class="card-body p-4 p-md-5 pt-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 11px;">MODUL PENGETAHUAN KEPOLISIAN</span>
                        <div class="fw-bold text-muted small">Waktu Berjalan: <span class="text-dark">{{ timer }}</span></div>
                    </div>

                    <h4 class="fw-bold mb-5 lh-base text-dark">{{ questions[currIdx].pertanyaan }}</h4>
                    
                    <div class="opt-box fade-in" 
                         ng-repeat="o in questions[currIdx].options"
                         ng-click="select($index)"
                         ng-class="{'is-correct': (questions[currIdx].answered && o.is_correct), 
                                    'is-wrong': (questions[currIdx].answered && questions[currIdx].user_choice === $index && !o.is_correct), 
                                    'disabled': questions[currIdx].answered}"
                         style="animation-delay: {{ $index * 0.1 }}s">
                        
                        <div class="d-flex align-items-start">
                            <div class="opt-letter">{{ getLetter($index) }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-bold small text-uppercase mb-1" ng-if="questions[currIdx].answered">
                                    <span ng-if="o.is_correct" class="text-success small">✓ Jawaban Benar</span>
                                    <span ng-if="questions[currIdx].user_choice === $index && !o.is_correct" class="text-danger small">✕ Pilihan Anda</span>
                                </div>
                                <div class="fw-semibold text-dark">{{ o.text }}</div>
                                <div class="small text-muted mt-3 border-top pt-3 fade-in" ng-if="questions[currIdx].answered && (o.is_correct || questions[currIdx].user_choice === $index)">
                                    <p class="mb-0"><strong>Analisis:</strong> {{ o.rationale }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                        <button class="btn btn-link text-decoration-none fw-bold text-muted px-0" ng-click="toggleHint()">
                            {{ hint ? '🙈 Sembunyikan Bantuan' : '💡 Butuh Bantuan?' }}
                        </button>
                        
                        <button class="btn btn-premium" 
                                ng-if="questions[currIdx].answered" 
                                ng-click="next()">
                            {{ currIdx === questions.length - 1 ? 'SELESAI & LIHAT SKOR' : 'SOAL SELANJUTNYA' }}
                        </button>
                    </div>

                    <div class="alert alert-warning border-0 mt-4 fade-in shadow-sm" ng-if="hint" style="border-radius:20px; background: #fffbeb; color: #92400e;">
                        <div class="d-flex gap-2">
                            <span>💡</span>
                            <div>
                                <small class="fw-bold d-block mb-1">PETUNJUK SOAL:</small>
                                <span class="small">{{ questions[currIdx].petunjuk }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card quiz-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0 text-muted small uppercase">Navigasi Materi</h6>
                    <span class="badge bg-light text-dark border rounded-pill">{{ Math.round(((currIdx + 1) / 50) * 100) }}%</span>
                </div>
                <div class="nav-grid mb-4">
                    <div class="nav-item" 
                         ng-repeat="q in questions" 
                         ng-class="{'active': $index === currIdx, 'answered': q.answered}" 
                         ng-click="jump($index)">
                        {{ $index + 1 }}
                    </div>
                </div>
                <div class="bg-light rounded-4 p-3 mt-auto">
                    <div class="row text-center g-0">
                        <div class="col-6 border-end">
                            <div class="fw-bold text-success h5 mb-0">{{ correctCount }}</div>
                            <small class="text-muted" style="font-size: 10px;">BENAR</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-primary h5 mb-0">{{ currIdx + 1 }}</div>
                            <small class="text-muted" style="font-size: 10px;">PROGRESS</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="result-screen" class="max-width-700 mx-auto fade-in" ng-if="isDone">
        <div class="card quiz-card overflow-hidden shadow-lg border-0">
            <div class="bg-primary p-5 text-center text-white position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
                <h2 class="fw-800 mb-1 position-relative"><?= htmlspecialchars($username) ?></h2>
                <p class="opacity-75 mb-0 small fw-bold position-relative">CERTIFIED EVALUATION RESULT</p>
            </div>
            <div class="card-body p-5 text-center">
                <div class="display-1 fw-800 text-primary mb-0" style="font-size: 6rem; letter-spacing: -4px;">{{ score }}</div>
                <p class="text-muted fw-extrabold mb-5" style="letter-spacing: 2px;">TOTAL SCORE</p>
                
                <div class="row g-4 mb-5">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-4">
                            <h4 class="fw-bold text-success mb-0">{{ correctCount }}</h4>
                            <small class="text-muted fw-bold" style="font-size: 10px;">BENAR</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-4">
                            <h4 class="fw-bold text-danger mb-0">{{ questions.length - correctCount }}</h4>
                            <small class="text-muted fw-bold" style="font-size: 10px;">SALAH</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-4">
                            <h4 class="fw-bold text-dark mb-0">{{ timer }}</h4>
                            <small class="text-muted fw-bold" style="font-size: 10px;">WAKTU</small>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4 mb-5" ng-class="score >= 75 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'">
                    <h5 class="fw-bold mb-1">{{ score >= 75 ? 'LULUS EVALUASI' : 'BELUM MEMENUHI SYARAT' }}</h5>
                    <p class="small mb-0 opacity-75">{{ score >= 75 ? 'Selamat! Anda memiliki pemahaman kepolisian yang sangat baik.' : 'Tetap semangat, silakan ulangi materi dan coba tes kembali.' }}</p>
                </div>
                
                <button class="btn btn-premium w-100 py-3 rounded-pill" onclick="location.reload()">ULANGI EVALUASI</button>
            </div>
        </div>
    </div>
</div>

<script>
    angular.module('CatApp', [])
    .controller('QuizCtrl', function($scope, $interval, $window) {
        $scope.questions = <?= json_encode($list_soal) ?>;
        $scope.currIdx = 0;
        $scope.isDone = false;
        $scope.correctCount = 0;
        $scope.sec = 0;
        $scope.timer = "00:00";
        $scope.hint = false;
        $scope.Math = window.Math;

        var t = $interval(function() {
            $scope.sec++;
            var m = Math.floor($scope.sec / 60), s = $scope.sec % 60;
            $scope.timer = m.toString().padStart(2, '0') + ":" + s.toString().padStart(2, '0');
        }, 1000);

        $scope.getLetter = (i) => String.fromCharCode(65 + i);

        $scope.select = function(idx) {
            let q = $scope.questions[$scope.currIdx];
            if (q.answered) return;
            q.answered = true;
            q.user_choice = idx;
            if (q.options[idx].is_correct) $scope.correctCount++;
        };

        $scope.toggleHint = function() { $scope.hint = !$scope.hint; };

        $scope.next = function() {
            if ($scope.currIdx < $scope.questions.length - 1) {
                $scope.currIdx++;
                $scope.hint = false; // Reset petunjuk otomatis
                $window.scrollTo({top: 0, behavior: 'smooth'});
            } else {
                $interval.cancel(t);
                $scope.score = Math.round(($scope.correctCount / $scope.questions.length) * 100);
                $scope.isDone = true;
                $window.scrollTo({top: 0, behavior: 'smooth'});
            }
        };

        $scope.jump = function(i) {
            let last = -1;
            for(let j=0; j<$scope.questions.length; j++) if($scope.questions[j].answered) last = j;
            if(i <= last + 1) {
                $scope.currIdx = i;
                $scope.hint = false; // Reset petunjuk otomatis
                $window.scrollTo({top: 0, behavior: 'smooth'});
            }
        };
    });
</script>
</body>
</html>