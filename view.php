<?php
include "db.php";

$id = $_GET['id'];

$row = $conn->query("SELECT * FROM applications WHERE id=$id")->fetch_assoc();

$answers = json_decode($row['answers'], true);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-dark text-white">

<div class="container py-4">

<div class="card p-4">

<h3><?= $row['name'] ?></h3>

<hr>

<?php foreach($answers as $a): ?>
<p>✔ <?= $a ?></p>
<?php endforeach; ?>

<form method="POST" action="action.php">

<input type="hidden" name="id" value="<?= $id ?>">

<input class="form-control mb-2" name="reason" placeholder="Reason">

<button name="action" value="accept" class="btn btn-success">
<i class="fa-solid fa-check"></i> Accept
</button>

<button name="action" value="reject" class="btn btn-danger">
<i class="fa-solid fa-xmark"></i> Reject
</button>

</form>

</div>

</div>

</body>
</html>