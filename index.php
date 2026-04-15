<?php
date_default_timezone_set("Africa/Cairo");

/* وقت فتح الامتحان الحقيقي */
$exam_time = new DateTime("2026-04-15 10:00:00");
$current_time = new DateTime();

$can_enter = ($current_time >= $exam_time);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Staff Exam</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background: radial-gradient(circle at top, #1b1f3a, #0f0f1a);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-family:Arial;
}

/* Card */
.card-box{
    width:100%;
    max-width:520px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(18px);
    border-radius:16px;
    padding:25px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* icon */
.card-box i{
    font-size:50px;
    color:#5865F2;
    margin-bottom:10px;
}

/* button */
.btn-enter{
    background:#5865F2;
    border:none;
    padding:10px;
    width:100%;
    border-radius:10px;
    color:white;
    margin-top:15px;
    transition:.3s;
}

.btn-enter:hover{
    transform:scale(1.03);
}
</style>

</head>

<body>

<div class="card-box">

<?php if(!$can_enter): ?>

    <!-- ❌ قبل الوقت -->
    <i class="fa-solid fa-lock"></i>
    <h3>الاختبار مغلق حالياً</h3>
    <p>الاختبار هيفتح الساعة <b>10:00</b></p>

    <div class="alert alert-warning mt-3">
        ارجع وقت الامتحان 👀
    </div>

<?php else: ?>

    <!-- ✔ وقت الامتحان -->
    <i class="fa-solid fa-door-open"></i>
    <h3>الاختبار متاح الآن</h3>
    <p>اضغط للدخول إلى الامتحان</p>

    <a href="exam.php" class="btn-enter d-block text-decoration-none">
        دخول الامتحان
    </a>

<?php endif; ?>

</div>

</body>
</html>