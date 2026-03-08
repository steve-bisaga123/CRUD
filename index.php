<?php include 'config.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des produits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Produits</h1>
    <a href="create.php">Ajouter un produit</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM produits1";
        $result = $conn->query($sqli);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['nom'] . "</td>";
                echo "<td>" . $row['prix'] . "</td>";
                echo "<td>" . $row['stock'] . "</td>";
                echo "<td>
                        <a href='edit.php?id=" . $row['id'] . "'>Modifier</a> | 
                        <a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Supprimer ?\")'>Supprimer</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Aucun produit</td></tr>";
        }
        ?>
    </table>
</body>
</html>

