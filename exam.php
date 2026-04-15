<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>Staff Application</title>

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
.form-card{
    width:100%;
    max-width:520px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(18px);
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
    animation: fade .4s ease;
}

@keyframes fade{
    from{transform:translateY(10px);opacity:0;}
    to{transform:translateY(0);opacity:1;}
}

/* Header */
.header{
    text-align:center;
    margin-bottom:20px;
}

.header i{
    font-size:40px;
    color:#5865F2;
}

/* Inputs */
input,textarea{
    border-radius:10px !important;
    border:none !important;
    padding:10px !important;
    background:#1e2235 !important;
    color:white !important;
}

textarea{
    resize:none;
    height:70px;
}

/* Label */
label{
    font-size:13px;
    opacity:.8;
    margin-bottom:5px;
}

/* Button */
.btn-submit{
    background:#5865F2;
    border:none;
    width:100%;
    padding:10px;
    border-radius:10px;
    transition:.3s;
}

.btn-submit:hover{
    transform:scale(1.03);
    background:#4752c4;
}

/* small spacing */
.q-box{
    margin-bottom:12px;
}
</style>

</head>

<body>

<div class="form-card">

    <div class="header">
        <i class="fa-brands fa-discord"></i>
        <h4 class="mt-2">Staff Application</h4>
        <small>REDFILED ROLE PLAY</small>
    </div>

<form method="POST" action="submit.php">

<!-- Name -->
<div class="q-box">
    <label><i class="fa-solid fa-user"></i> Discord Name</label>
    <input class="form-control" name="name" required>
</div>

<?php
$questions = [
"اسمك",
"عمرك",
"بلدك",
"ID الديسكورد بتاعك",
"يوزر الديسكورد بتاعك",
"ما هيا معلوماتك عن رئيس او نائب الديسكورد",
"ما هيا مهام مسوول الديسكورد و المراقبين",
"ما هيا صلاحياتك",
"ما هيا فكرتك عن الديسكورد",
"هل عندك خبرة سابقة في ادارة سيرفرات ديسكورد؟",
"كيف تتعامل تحت الضغت ؟",
"ما تصرفك اذا لقيت شخص يسب في الشات",
"ما هيا اهم اوامر ال PROBOT",
"ما هيا اهم اوامر ال MEE6",
"ما هوا تصرفك عند فتح تيكت شكوي",
"ما هوا تصرفك اذا لقيت شخص يخرب في الرومات الصوتية",
"ما هوا تصرفك اذا لقيت شخص يحتاج مساعدة او استفسار",
"ما هوا تصرفك اذا لقيت شخص بيعمل سبام في الشات",
"ما هوا تصرفك اذا وجدت شخص بيزعج الاشخاص في الخاص",
"ما هوا تصرفك اذا لقيت شخص يستخدم صلاحيات رتبته و هتتصرف ازاي",
"هل تتعهد ان تكون قد المسوولية وان تكون امين؟",
"كيف سوف تامن الديسكورد اذا حصل تخريب او محاولة تهكير ؟"
];

for($i=0;$i<22;$i++){
    $q = $questions[$i] ?? "سؤال رقم ".($i+1);

    echo "
    <div class='q-box'>
        <label><i class='fa-solid fa-circle-question'></i> $q</label>
        <textarea class='form-control' name='q$i' required></textarea>
    </div>";
}
?>

<button class="btn-submit mt-2">
<i class="fa-solid fa-paper-plane"></i> Submit Application
</button>

</form>

</div>

</body>
</html>