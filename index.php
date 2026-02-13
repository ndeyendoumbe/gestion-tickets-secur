<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tickets de sécurité</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">🛡️ Gestion des tickets de sécurité</h2>

    <a href="create.php" class="btn btn-success mb-3">+ Créer un ticket</a>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>Titre</th>
                <th>Sévérité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM tickets");

            while($row = $result->fetch_assoc()){
                // Définir la couleur du badge selon la sévérité
                $badge="secondary";
                if($row['severite']=="Critique") $badge="danger";
                if($row['severite']=="Moyenne") $badge="warning";
                if($row['severite']=="Faible") $badge="success";

                echo "<tr>
                    <td>{$row['titre']}</td>
                    <td><span class='badge bg-$badge'>{$row['severite']}</span></td>
                    <td>{$row['statut']}</td>
                    <td>
                        <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-info'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

</div>

</body>
</html>
