<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter un produit</h1>
    <form method="post" action="">
        <label>Nom :</label>
        <input type="text" name="nom" required><br>
        <label>Prix :</label>
        <input type="number" step="0.01" name="prix" required><br>
        <label>Stock :</label>
        <input type="number" name="stock" required><br>
        <input type="submit" name="submit" value="Ajouter">
    </form>
    <a href="index.php">Retour à la liste</a>

    <?php
    if (isset($_POST['submit'])) {
        $nom = $_POST['nom'];
        $prix = $_POST['prix'];
        $stock = $_POST['stock'];

        $sql = "INSERT INTO produits1 (nom, prix, stock) VALUES ('$nom', '$prix', '$stock')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Produit ajouté avec succès !</p>";
        } else {
            echo "<p>Erreur : " . $conn->error . "</p>";
        }
    }
  ?>
</body>
</html>

