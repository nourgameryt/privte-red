<?php
include "db.php";

$id = $_POST['id'];
$action = $_POST['action'];
$reason = $_POST['reason'];

$status = ($action == "accept") ? "accepted" : "rejected";

$conn->query("UPDATE applications SET status='$status', reason='$reason' WHERE id=$id");

/* Discord */
$webhook = "https://discord.com/api/webhooks/1494045247674519733/YqXJcLMHwPVsLZp-qqGLvnkuVCeRKq_3D-mBKeqK5c_SNU5uHoCwcN8WuBV_6Utzp_OA";

$data = [
    "content" => "📢 Application #$id => $status | $reason"
];

$ch = curl_init($webhook);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_exec($ch);
curl_close($ch);

header("Location: admin.php");
exit;
?>