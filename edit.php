<?php 
include 'db.php';

$id=$_GET['id'];

if($_POST){
    $stat=$_POST['statut'];
    $conn->query("UPDATE tickets SET statut='$stat' WHERE id=$id");
    header("Location: index.php");
}

$res=$conn->query("SELECT * FROM tickets WHERE id=$id");
$t=$res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier un ticket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<h2 class="mb-4 text-center">🛡️ Modifier le statut du ticket</h2>

<form method="POST" class="bg-white p-4 shadow rounded">

<div class="mb-3">
<label class="form-label">Titre</label>
<input type="text" class="form-control" value="<?= $t['titre']; ?>" disabled>
</div>

<div class="mb-3">
<label class="form-label">Statut</label>
<select name="statut" class="form-select">
<option <?= $t['statut']=="OUVERT"?"selected":"" ?>>OUVERT</option>
<option <?= $t['statut']=="EN COURS"?"selected":"" ?>>EN COURS</option>
<option <?= $t['statut']=="FERMÉ"?"selected":"" ?>>FERMÉ</option>
</select>
</div>

<button type="submit" class="btn btn-warning">Mettre à jour</button>
<a href="index.php" class="btn btn-secondary">Annuler</a>

</form>
</div>
</body>
</html>
