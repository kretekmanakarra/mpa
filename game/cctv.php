<?php
require_once 'config.php';
$res = mysqli_query($conn, "SELECT room_code, status, host_name, guest_name FROM battle_rooms ORDER BY created_at DESC LIMIT 10");
echo "<h2>Monitor Room Battle (Refresh halaman ini untuk melihat update)</h2>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%; text-align: left;'>";
echo "<tr style='background:#f0f0f0;'><th>KODE ROOM</th><th>STATUS</th><th>NAMA HOST</th><th>NAMA LAWAN</th></tr>";
while($r = mysqli_fetch_assoc($res)) {
    echo "<tr>
            <td><b>{$r['room_code']}</b></td>
            <td style='color:".($r['status']=='playing'?'green':'red')."; font-weight:bold;'>".strtoupper($r['status'])."</td>
            <td>{$r['host_name']}</td>
            <td>".($r['guest_name'] ? $r['guest_name'] : '<i>Belum ada</i>')."</td>
          </tr>";
}
echo "</table>";
?>