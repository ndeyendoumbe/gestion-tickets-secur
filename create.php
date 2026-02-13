<?php 
include 'db.php';

if($_POST){
    $titre=$_POST['titre'];
    $desc=$_POST['description'];
    $sev=$_POST['severite'];
    $stat="OUVERT";

    $conn->query("INSERT INTO tickets (titre,description,severite,statut)
                  VALUES ('$titre','$desc','$sev','$stat')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Créer un ticket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<h2 class="mb-4 text-center">🛡️ Créer un ticket de sécurité</h2>

<form method="POST" class="bg-white p-4 shadow rounded">

<div class="mb-3">
<label class="form-label">Titre</label>
<input type="text" name="titre" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="4" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Sévérité</label>
<select name="severite" class="form-select">
<option>Faible</option>
<option>Moyenne</option>
<option>Critique</option>
</select>
</div>

<button type="submit" class="btn btn-primary">Créer</button>
<a href="index.php" class="btn btn-secondary">Annuler</a>

</form>
</div>
</body>
</html>
