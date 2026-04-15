<?php
session_start();
include "db.php";

/* 🔐 حماية الصفحة */
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM applications ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background:#0f0f1a;
    color:white;
}

.card{
    border-radius:15px;
    background:rgba(255,255,255,0.07);
    backdrop-filter:blur(10px);
    border:none;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.badge-pending{background:#f39c12;}
.badge-accepted{background:#2ecc71;}
.badge-rejected{background:#e74c3c;}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn-open{
    background:#5865F2;
    border:none;
    width:100%;
}

.btn-open:hover{
    background:#4752c4;
}
</style>

</head>

<body>

<div class="container py-4">

<div class="top-bar">

<h2>
<i class="fa-solid fa-user-shield"></i> Admin Panel
</h2>

<a href="logout.php" class="btn btn-danger btn-sm">
<i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

</div>

<div class="row">

<?php while($row = $result->fetch_assoc()): ?>

<div class="col-md-4 mb-3">

<div class="card p-3">

<h5>
<i class="fa-solid fa-user"></i>
<?= htmlspecialchars($row['name']) ?>
</h5>

<p class="mt-2">
Status:

<?php if($row['status']=="pending"): ?>
<span class="badge badge-pending">Pending</span>

<?php elseif($row['status']=="accepted"): ?>
<span class="badge badge-accepted">Accepted</span>

<?php else: ?>
<span class="badge badge-rejected">Rejected</span>
<?php endif; ?>

</p>

<a href="view.php?id=<?= $row['id'] ?>" class="btn btn-open btn-sm text-white">
<i class="fa-solid fa-eye"></i> Open
</a>

</div>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>