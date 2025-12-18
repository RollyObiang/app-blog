<?php
require_once 'db.php';

// Récupérer les catégories
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
   
    $categorie_id = $_POST['categorie_id']; // ← NOUVEAU

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $dossier = 'uploads/';
        if (!is_dir($dossier)) mkdir($dossier);
        $image = $dossier . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    // INSERT AVEC categorie_id ajouté ici
    $stmt = $pdo->prepare("INSERT INTO produits (nom, description,  image, categorie) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $description,  $image, $categorie_id]);

    header("Location: admin_dashboard.php?produit=ajoute");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un article</title>
    <style>
        /* ton style exact ici (je n’ai rien touché) */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            margin: 0;
            padding: 0;
        }
        .container {
            background: #fff;
            width: 50%;
            margin: 80px auto;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease;
        }
        h2 { text-align: center; color: #333; }
        form { display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: bold; color: #333; }
        input, textarea, select {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1em;
        }
        button {
            background: #00bcd4; color: white; border: none;
            padding: 12px; border-radius: 25px; font-size: 1em;
            font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        button:hover { background: #0097a7; }
        a { display: block; text-align: center; margin-top: 15px; color: #00bcd4; text-decoration: none; }
        @keyframes fadeIn { from {opacity: 0; transform: translateY(20px);} to {opacity: 1; transform: translateY(0);} }
    </style>
</head>
<body>

<div class="container">
    <h2>Ajouter un article</h2>
    <form action="ajouter_produit.php" method="POST" enctype="multipart/form-data">

        <label>Nom du article :</label>
        <input type="text" name="nom" required>

        <label>Description :</label>
        <textarea name="description" rows="4" required></textarea>

       
        <label>Catégorie :</label>
        <select name="categorie_id" required>
            <?php foreach($cats as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Image du article :</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Ajouter l'article</button>
    </form>

    <a href="admin_dashboard.php">← Retour au tableau de bord</a>
</div>

</body>
</html>
