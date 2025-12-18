<?php
require_once 'db.php';

// Vérifier si un ID est présent
if (!isset($_GET['id'])) {
    header("Location: produits.php");
    exit;
}

$id = intval($_GET['id']);

// Récupérer l'article
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    echo "Article introuvable";
    exit;
}

// Récupérer les articles de la même catégorie
$stmt2 = $pdo->prepare("SELECT * FROM produits WHERE categorie=? AND id!=? LIMIT 3");
$stmt2->execute([$produit['categorie'], $id]);
$similaires = $stmt2->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($produit['nom']) ?> | AppBlog</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #1e1e2f;
            padding: 15px 50px;
            color: white;
            display: flex;
            justify-content: space-between;
        }

        .logo span { color: #00bcd4; }

        .menu a {
            margin-left: 20px;
            text-decoration: none;
            color: white;
            font-weight: 500;
        }

        .container {
            width: 80%;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .article-image {
            width: 100%;
            height: 380px;
            border-radius: 15px;
            object-fit: cover;
        }

        h1 {
            margin-top: 20px;
            color: #0078ff;
        }

        .categorie {
            display: inline-block;
            background: #00bcd4;
            padding: 5px 15px;
            border-radius: 20px;
            color: white;
            margin-top: 10px;
            font-size: 0.9em;
        }

        .desc {
            margin-top: 25px;
            color: #444;
            font-size: 1.05em;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #0078ff;
            color: white;
            border-radius: 25px;
            text-decoration: none;
        }

        .similaires {
            margin-top: 50px;
        }

        .similaires h2 {
            color: #0078ff;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card h3 {
            text-align: center;
            padding: 10px;
            color: #0078ff;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo"><span>App</span>Blog</div>
    <div class="menu">
        <a href="index.html">Accueil</a>
        <a href="produits.php">Articles</a>
        <a href="connexion.html">Connexion</a>
    </div>
</nav>

<div class="container">

    <img src="<?= htmlspecialchars($produit['image']) ?>" class="article-image">

    <h1><?= htmlspecialchars($produit['nom']) ?></h1>

    <div class="categorie">
        <?= htmlspecialchars($produit['categorie']) ?>
    </div>

    <p class="desc"><?= nl2br(htmlspecialchars($produit['description'])) ?></p>

    <a href="produits.php" class="back-btn">← Retour aux articles</a>

    <!-- ARTICLES SIMILAIRES -->
    <div class="similaires">
        <h2>Articles similaires</h2>

        <div class="grid">
            <?php foreach ($similaires as $sim): ?>
                <a href="details_produit.php?id=<?= $sim['id'] ?>" class="card">
                    <img src="<?= $sim['image'] ?>">
                    <h3><?= htmlspecialchars($sim['nom']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>

    </div>

</div>

</body>
</html>
