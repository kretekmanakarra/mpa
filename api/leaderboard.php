<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];
$category = $_GET['category'] ?? 'akademik'; // Default to akademik

$response = [
    'leaderboard' => [],
    'user_rank' => null
];

// --- Score Calculation Logic ---

function getLatestScores($conn, $tablePrefix, $scoreColumn, $userIdColumn, $dateColumn) {
    $sql = "
        SELECT t1.$userIdColumn, t1.$scoreColumn
        FROM `$tablePrefix` t1
        INNER JOIN (
            SELECT $userIdColumn, MAX($dateColumn) as max_date
            FROM `$tablePrefix`
            GROUP BY $userIdColumn
        ) t2 ON t1.$userIdColumn = t2.$userIdColumn AND t1.$dateColumn = t2.max_date
    ";
    $result = $conn->query($sql);
    $scores = [];
    while($row = $result->fetch_assoc()) {
        $scores[(int)$row[$userIdColumn]] = (float)$row[$scoreColumn];
    }
    return $scores;
}

$all_users_scores = [];

if ($category === 'akademik') {
    $weights = ['pu' => 0.30, 'wk' => 0.40, 'num' => 0.15, 'ing' => 0.15];
    $scores_pu = getLatestScores($conn, 'hasil_pengetahuan_umum', 'jawaban_benar', 'id_user', 'waktu_selesai');
    $scores_wk = getLatestScores($conn, 'hasil_wawasan_kebangsaan', 'jawaban_benar', 'id_user', 'waktu_selesai');
    $scores_num = getLatestScores($conn, 'hasil_matematika', 'jawaban_benar', 'id_user', 'waktu_selesai');
    $scores_ing = getLatestScores($conn, 'hasil_bahasa_inggris', 'jawaban_benar', 'id_user', 'waktu_selesai');

    $all_scores = ['pu' => $scores_pu, 'wk' => $scores_wk, 'num' => $scores_num, 'ing' => $scores_ing];
    
    $user_ids = array_unique(array_merge(array_keys($scores_pu), array_keys($scores_wk), array_keys($scores_num), array_keys($scores_ing)));

    foreach ($user_ids as $uid) {
        $total_score = 0;
        $details = [];
        foreach ($weights as $key => $weight) {
            $score = ($all_scores[$key][$uid] ?? 0) * 2; // Assuming max score is 100, so score * 2
            $weighted_score = $score * $weight;
            $total_score += $weighted_score;
            $details[$key] = $score;
        }
        $all_users_scores[$uid] = ['total' => $total_score, 'details' => $details];
    }

} elseif ($category === 'psikologi') {
    $weights = ['kecerdasan' => 1/3, 'kepribadian' => 1/3, 'kecermatan' => 1/3];
    $psikologi_scores = getLatestScores($conn, 'hasil_psikologi', 'nilai_akhir', 'id_user', 'tgl_pengerjaan'); // This table seems to have combined scores
    
    //This part of the logic in the original file is flawed.
    //It seems to want to take individual scores but then queries the summary table.
    //For now, we will just use the final score from the psikologi table for a simpler, more accurate ranking.
    $psikologi_raw = getLatestScores($conn, 'hasil_psikologi', null, 'id_user', 'tgl_pengerjaan');
    $sql_psi = "SELECT id_user, skor_kecerdasan, skor_kepribadian, skor_kecermatan, nilai_akhir FROM hasil_psikologi WHERE id_hasil IN (SELECT MAX(id_hasil) FROM hasil_psikologi GROUP BY id_user)";
    $res_psi = $conn->query($sql_psi);
    while($row = $res_psi->fetch_assoc()){
        $uid = (int)$row['id_user'];
        $total = $row['nilai_akhir'];
        $details = [
            'kecerdasan' => $row['skor_kecerdasan'],
            'kepribadian' => $row['skor_kepribadian'],
            'kecermatan' => $row['skor_kecermatan']
        ];
        $all_users_scores[$uid] = ['total' => $total, 'details' => $details];
    }
}

// --- Final Ranking Assembly ---

if (!empty($all_users_scores)) {
    arsort($all_users_scores, SORT_NUMERIC);
    
    $user_query = "SELECT id, username FROM users WHERE id IN (" . implode(',', array_keys($all_users_scores)) . ")";
    $user_result = $conn->query($user_query);
    $usernames = [];
    while ($user_row = $user_result->fetch_assoc()) {
        $usernames[$user_row['id']] = $user_row['username'];
    }

    $rank = 1;
    foreach ($all_users_scores as $uid => $scores) {
        $is_current_user = ($uid === $user_id);
        $user_data = [
            'rank' => $rank,
            'user_id' => $uid,
            'username' => $usernames[$uid] ?? 'Unknown User',
            'total_score' => round($scores['total'], 2),
            'score_details' => $scores['details'],
            'is_me' => $is_current_user
        ];

        if ($rank <= 10) {
            $response['leaderboard'][] = $user_data;
        }

        if ($is_current_user) {
            $response['user_rank'] = $user_data;
        }
        
        $rank++;
    }
}

$conn->close();
echo json_encode($response);
?>