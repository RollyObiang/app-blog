<?php
require_once 'db.php';

// Vérifier si un ID est présent dans l’URL
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Vérifier si le produit existe avant suppression
    $stmt = $pdo->prepare("SELECT image FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produit) {
        // Supprimer le fichier image s’il existe
        if (!empty($produit['image']) && file_exists($produit['image'])) {
            unlink($produit['image']);
        }

        // Supprimer le produit dans la base
        $delete = $pdo->prepare("DELETE FROM produits WHERE id = ?");
        $delete->execute([$id]);

        // Rediriger avec message de succès
        header("Location: admin_dashboard.php?deleted=1");
        exit;
    } else {
        // Produit introuvable
        header("Location: admin_dashboard.php?error=notfound");
        exit;
    }
} else {
    // Aucun ID spécifié
    header("Location: admin_dashboard.php?error=missingid");
    exit;
}
?>
