<?php
include "db.php";

$id = $_GET['id'];

$row = $conn->query("SELECT * FROM applications WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-dark text-white">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

<div class="card p-4 text-center shadow-lg" style="width:400px; border-radius:18px;">

<?php if($row['status'] == "pending"): ?>

    <i class="fa-solid fa-hourglass-half fa-3x text-warning"></i>
    <h3 class="mt-3">Under Review</h3>
    <p>طلبك قيد المراجعة</p>

<?php elseif($row['status'] == "accepted"): ?>

    <i class="fa-solid fa-circle-check fa-3x text-success"></i>
    <h3 class="mt-3">Accepted</h3>
    <p>تم قبولك 🎉</p>

<?php else: ?>

    <i class="fa-solid fa-circle-xmark fa-3x text-danger"></i>
    <h3 class="mt-3">Rejected</h3>
    <p><?= $row['reason'] ?></p>

<?php endif; ?>

</div>

</div>

</body>
</html>