<?php
session_start();

$admin_password = "1234VODAA2020NOUR"; // 🔴 غيّر الباسورد هنا

if(isset($_POST['password'])){
    if($_POST['password'] === $admin_password){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Wrong password";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-dark text-white">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

<div class="card p-4 text-center" style="width:350px; border-radius:15px;">

<i class="fa-solid fa-lock fa-3x text-primary mb-3"></i>

<h4>Admin Login</h4>

<?php if(isset($error)): ?>
<div class="alert alert-danger mt-2">
<?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<input type="password" name="password" class="form-control mt-3" placeholder="Password" required>

<button class="btn btn-primary w-100 mt-3">
Login
</button>

</form>

</div>

</div>

</body>
</html>