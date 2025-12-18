<?php
require_once 'db.php';

// Vérifie si un ID de produit est passé dans l'URL
if (!isset($_GET['id'])) {
  header("Location: admin_dashboard.php");
  exit;
}

$id = (int) $_GET['id'];

// Récupère le produit à modifier
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
  die("Produit introuvable !");
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nom = $_POST['nom'];
  $description = $_POST['description'];
  $prix = $_POST['prix'];
  $image = $produit['image']; // garde l’image existante par défaut

  // Si une nouvelle image est envoyée
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    $image = $targetFile;
  }

  // Mise à jour en base de données
  $stmt = $pdo->prepare("UPDATE produits SET nom=?, description=?, prix=?, image=? WHERE id=?");
  $stmt->execute([$nom, $description, $prix, $image, $id]);

  header("Location: admin_dashboard.php?updated=1");
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier un produit</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f7fb;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background: white;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 400px;
    }
    h2 {
      text-align: center;
      color: #0078ff;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      color: #333;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 1em;
    }
    input[type="file"] {
      border: none;
    }
    button {
      background: #0078ff;
      color: white;
      border: none;
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      font-size: 1em;
      margin-top: 20px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #005fcc;
    }
    .back {
      display: block;
      text-align: center;
      margin-top: 15px;
      text-decoration: none;
      color: #0078ff;
      font-weight: bold;
    }
    img.preview {
      display: block;
      width: 100px;
      height: 100px;
      margin: 10px auto;
      border-radius: 10px;
      object-fit: cover;
      border: 1px solid #ccc;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Modifier l'article</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Nom de l'article :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>

    <label>Description :</label>
    <textarea name="description" rows="4" required><?= htmlspecialchars($produit['description']) ?></textarea>

    
    
    <label>Image actuelle :</label>
    <?php if (!empty($produit['image'])): ?>
      <img src="<?= $produit['image'] ?>" class="preview">
    <?php else: ?>
      <p style="text-align:center;">Aucune image</p>
    <?php endif; ?>

    <label>Changer d’image :</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">💾 Enregistrer les modifications</button>
    <a href="admin_dashboard.php" class="back">⬅ Retour</a>
  </form>
</div>

</body>
</html>
