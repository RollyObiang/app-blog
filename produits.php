<?php
require_once 'db.php';

// Récupération des produits
$stmt = $pdo->query("SELECT * FROM produits ORDER BY categorie, id DESC");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Regrouper les produits par catégorie
$categories = array_unique(array_column($produits, 'categorie'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nos Articles | AppBlog</title>
  <style>
    /* ====== STYLES GLOBAUX ====== */
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f4f7fb, #e8eef5);
      color: #333;
      overflow-x: hidden;
    }

    /* ====== NAVBAR ====== */
    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #1e1e2f;
      color: white;
      padding: 15px 50px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .logo {
      font-size: 1.8em;
      font-weight: bold;
    }
    .logo span {
      color: #00bcd4;
    }

    .menu {
      display: flex;
      gap: 25px;
      align-items: center;
    }

    .menu a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: 0.3s;
    }

    .menu a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      background: #00bcd4;
      bottom: -5px;
      left: 0;
      transition: width 0.3s;
    }
    .menu a:hover::after {
      width: 100%;
    }

    /* ====== HERO ====== */
    .hero {
      height: 50vh;
      background: linear-gradient(120deg, #0078ff, #00bcd4);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      animation: fadeIn 1s ease;
    }
    .hero h1 {
      font-size: 3em;
      animation: slideDown 1s ease;
    }
    .hero p {
      font-size: 1.2em;
      max-width: 600px;
      margin: 15px auto;
    }

    /* ====== BARRE DE FILTRAGE ====== */
    .filters {
      background: white;
      padding: 20px 8%;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      position: sticky;
      top: 70px;
      z-index: 99;
    }

    select, input {
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1em;
      outline: none;
      transition: border-color 0.3s;
    }

    select:focus, input:focus {
      border-color: #00bcd4;
    }

    /* ====== GRILLE DE PRODUITS ====== */
    section {
      padding: 60px 8%;
    }

    h2 {
      text-align: center;
      color: #0078ff;
      font-size: 2em;
      margin-bottom: 40px;
      position: relative;
    }

    .produits-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .produit {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: fadeInUp 0.8s ease;
    }

    .produit:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .produit img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .produit h3 {
      color: #0078ff;
      margin: 15px 0 5px;
    }

    .produit p {
      color: #555;
      font-size: 0.95em;
      padding: 0 15px 10px;
    }

    .prix {
      color: #28a745;
      font-weight: bold;
      padding-bottom: 15px;
    }

.card-link {
  text-decoration: none;
  color: inherit;
}

.card-link .produit {
  transition: transform .3s, box-shadow .3s;
}

.card-link:hover .produit {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

    /* ====== FOOTER ====== */
    footer {
      background: #1e1e2f;
      color: #ccc;
      text-align: center;
      padding: 20px;
      margin-top: 50px;
    }

    /* ====== ANIMATIONS ====== */
    @keyframes fadeInUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    @keyframes slideDown {
      from { transform: translateY(-30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .news-bar {
  background: #1e1e2f;
  color: #00bcd4;
  padding: 10px 0;
  overflow: hidden;
  width: 100%;
  white-space: nowrap;
  border-top: 2px solid #00bcd4;
  border-bottom: 2px solid #00bcd4;
}

.scroll-text {
  display: inline-block;
  padding-left: 100%;
  animation: newsScroll 15s linear infinite;
  font-weight: 600;
  font-size: 1.1em;
}

@keyframes newsScroll {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}

  </style>
</head>
<body>

  <!-- ====== NAVBAR ====== -->
  <nav>
    <a href="index.html" class="logo"><span>App</span>Blog</a>

    <div class="menu">
      <a href="index.html">Accueil</a>
      <a href="connexion.html">Connexion</a>
      <a href="inscription.html">Inscription</a>
      <a href="admin_dashboard.php">Admin</a>
    </div>
  </nav>

  <!-- ====== HERO ====== -->
  <section class="hero">
    <h1>Nos Articles ⭐</h1>
    <p>Filtrez, explorez et trouvez l'article parfait pour vous.</p>
  </section>
<div class="news-bar">
  <div class="scroll-text">
    ⭐ Nouveaux articles ajoutés chaque semaine • Explorez toutes les catégories • Education, Politique Africaine, Sport, Technologie... • Promo Black Friday en cours ⭐
  </div>
</div>

  <!-- ====== FILTRES ====== -->
  <div class="filters">
    <select id="categorieFilter">
      <option value="tous">Toutes les catégories</option>
      <?php foreach ($categories as $categorie): ?>
        <option value="<?= htmlspecialchars($categorie) ?>"><?= htmlspecialchars($categorie) ?></option>
      <?php endforeach; ?>
    </select>

    <input type="text" id="searchInput" placeholder="Rechercher un article...">
  </div>

  <!-- ====== PRODUITS ====== -->
  <section id="produits">
    <div class="produits-grid" id="produitsGrid">
     <?php foreach ($produits as $produit): ?>
  <a href="details_produit.php?id=<?= $produit['id'] ?>" class="card-link">
    <div class="produit" 
         data-categorie="<?= htmlspecialchars($produit['categorie']) ?>" 
         data-nom="<?= strtolower(htmlspecialchars($produit['nom'])) ?>">
      
      <?php if (!empty($produit['image']) && file_exists($produit['image'])): ?>
        <img src="<?= htmlspecialchars($produit['image']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
      <?php else: ?>
        <img src="https://via.placeholder.com/300x200?text=Image+indisponible" alt="Pas d'image">
      <?php endif; ?>

      <h3><?= htmlspecialchars($produit['nom']) ?></h3>
      <p><?= htmlspecialchars($produit['description']) ?></p>

    </div>
  </a>
<?php endforeach; ?>

    </div>
  </section>

  <footer>
    &copy; <?= date('Y') ?> AppBlog — Tous droits réservés.
  </footer>

  <!-- ====== SCRIPT DE FILTRAGE ====== -->
  <script>
    const categorieFilter = document.getElementById('categorieFilter');
    const searchInput = document.getElementById('searchInput');
    const produits = document.querySelectorAll('.produit');

    function filtrerProduits() {
      const categorie = categorieFilter.value.toLowerCase();
      const search = searchInput.value.toLowerCase();

      produits.forEach(p => {
        const matchCategorie = categorie === "tous" || p.dataset.categorie.toLowerCase() === categorie;
        const matchNom = p.dataset.nom.includes(search);
        p.style.display = (matchCategorie && matchNom) ? "block" : "none";
      });
    }

    categorieFilter.addEventListener('change', filtrerProduits);
    searchInput.addEventListener('keyup', filtrerProduits);
  </script>

</body>
</html>
