<?php
include "db.php";

$name = $_POST['name'];

$answers = [];
for($i=0;$i<22;$i++){
    $answers[$i] = $_POST["q$i"] ?? "";
}

$json = json_encode($answers, JSON_UNESCAPED_UNICODE);

$conn->query("INSERT INTO applications(name,answers) VALUES('$name','$json')");

$id = $conn->insert_id;

/* Discord Webhook */
$webhook = "YOUR_WEBHOOK";

$data = [
    "content" => "📩 New Application: **$name**"
];

$ch = curl_init($webhook);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_exec($ch);
curl_close($ch);

/* مهم: توجيه للـ status page */
header("Location: done.php?id=".$id);
exit;
?>