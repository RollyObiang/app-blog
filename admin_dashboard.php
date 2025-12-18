<?php
require_once 'db.php';

// Suppression d’un produit
if (isset($_GET['delete'])) {
  $id = (int) $_GET['delete'];
  $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
  $stmt->execute([$id]);
  header("Location: admin_dashboard.php?deleted=1");
  exit;
}

// Récupération de tous les produits
$stmt = $pdo->query("SELECT * FROM produits ORDER BY date_ajout DESC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de Bord - Administration</title> 
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f7fb;
      margin: 0;
      padding: 0;
    }
    header {
      background: linear-gradient(90deg, #0078ff, #00bcd4);
      color: #fff;
      padding: 20px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    header h1 { margin: 0; font-size: 1.8em; }
    header a {
      background: #fff;
      color: #0078ff;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    header a:hover {
      background: #ffea00;
      color: #333;
    }

    .container {
      padding: 40px;
      max-width: 1100px;
      margin: auto;
    }
    h2 {
      text-align: center;
      color: #0078ff;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #0078ff;
      color: white;
    }
    tr:hover { background: #f1f9ff; }

    .btn {
      padding: 8px 15px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .add {
      background: #00bcd4;
      color: #fff;
    }
    .add:hover { background: #0097a7; }
    .edit {
      background: #ffea00;
      color: #333;
    }
    .edit:hover { background: #f5d100; }
    .delete {
      background: #ff5252;
      color: #fff;
    }
    .delete:hover { background: #e91e63; }

    .msg {
      text-align: center;
      color: green;
      margin-bottom: 20px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<header>
  <h1>Tableau de Bord Admin 📂</h1>
  <a href="ajouter_produit.php" class="btn add">+ Ajouter un article</a>
  <a href="produits.php">Articles</a>
  <a href="index.html">Retour à l'accueil</a>
  <a href="logout.php">Se déconnecter ⚙️</a>
</header>

<div class="container">
  <?php if (isset($_GET['deleted'])): ?>
    <p class="msg">✅ Article supprimé avec succès !</p>
  <?php endif; ?>

  <h2>Liste des articles</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Nom</th>
      <th>Description</th>
      
      <th>Actions</th>
    </tr>

    <?php foreach ($produits as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td>
          <?php if (!empty($p['image']) && file_exists($p['image'])): ?>
            <img src="<?= $p['image'] ?>" width="80" height="60" style="border-radius:8px;">
          <?php else: ?>
            <img src="uploads/default.jpg" width="80" height="60" style="border-radius:8px;">
          <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td><?= htmlspecialchars($p['description']) ?></td>
       
        <td>
          <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn edit">Modifier</a>
          <a href="admin_dashboard.php?delete=<?= $p['id'] ?>" class="btn delete" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>

  </table>
</div>

</body>
</html>
