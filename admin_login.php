<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    // Récupérer l'admin par email
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        if (password_verify($motdepasse, $admin['motdepasse'])) {

            // Connexion réussie
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom'];

            header("Location: admin_dashboard.php");
            exit;
        }
    }

    echo "<p style='color:red;text-align:center;'>Email ou mot de passe incorrect.</p>";
}
?>
