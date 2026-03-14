<?php
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized', 'message' => 'Sesi tidak valid.']);
    exit;
}

require_once '../../src/includes/config.php';

$user_id = (int)$_SESSION['user_id'];

$response = [];

// 1. Get User's Referral Code First
$stmt_code = $conn->prepare("SELECT referral_code, elo_rating FROM users WHERE id = ?");
$stmt_code->bind_param("i", $user_id);
$stmt_code->execute();
$user_meta = $stmt_code->get_result()->fetch_assoc();
$referral_code = $user_meta['referral_code'] ?? '';
$elo_rating = (int)($user_meta['elo_rating'] ?? 1000);
$stmt_code->close();

// 2. Referral & Balance Calculation
$stmt_ref = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE referred_by = ?");
$stmt_ref->bind_param("s", $referral_code);
$stmt_ref->execute();
$count_ref = (int)$stmt_ref->get_result()->fetch_assoc()['total'];
$stmt_ref->close();

$stmt_wd = $conn->prepare("SELECT COALESCE(SUM(amount),0) AS total FROM withdrawals WHERE id_user = ? AND status = 'approved'");
$stmt_wd->bind_param("i", $user_id);
$stmt_wd->execute();
$sudah_cair = (float)$stmt_wd->get_result()->fetch_assoc()['total'];
$stmt_wd->close();

$total_reward = floor($count_ref / 10) * 50000;
$response['referral'] = [
    'count' => $count_ref,
    'progress' => $count_ref % 10,
    'balance' => $total_reward - $sudah_cair
];

// 3. Notification Count
$stmt_notif = $conn->prepare("SELECT COUNT(*) AS total FROM notifikasi WHERE (id_user = ? OR id_user IS NULL) AND is_read = 0");
$stmt_notif->bind_param("i", $user_id);
$stmt_notif->execute();
$response['new_notifications'] = (int)$stmt_notif->get_result()->fetch_assoc()['total'];
$stmt_notif->close();

// 4. Rank Tiers (Hardcoded as it is presentational logic)
$rank_tiers = [
    ['min' => 0,    'max' => 1199, 'nama' => 'Sentinel',       'color' => 'bg-slate-600', 'img' => '../../uploads/ranks/sentinel.png'],
    ['min' => 1200, 'max' => 1499, 'nama' => 'Striker',        'color' => 'bg-amber-600',  'img' => '../../uploads/ranks/striker.png'],
    ['min' => 1500, 'max' => 1799, 'nama' => 'Vanguard',       'color' => 'bg-sky-600',   'img' => '../../uploads/ranks/vanguard.png'],
    ['min' => 1800, 'max' => 2099, 'nama' => 'Phantom',        'color' => 'bg-violet-600','img' => '../../uploads/ranks/panthom.png'],
    ['min' => 2100, 'max' => 9999, 'nama' => 'Apex Commander', 'color' => 'bg-rose-600',  'img' => '../../uploads/ranks/apex.png']
];
$response['rank_tiers'] = $rank_tiers;

// Determine current rank for convenience on the frontend
$current_rank = $rank_tiers[0];
foreach ($rank_tiers as $rank) {
    if ($elo_rating >= $rank['min'] && $elo_rating <= $rank['max']) {
        $current_rank = $rank;
        break;
    }
}
$response['current_rank'] = $current_rank;

$conn->close();
echo json_encode($response);
?>