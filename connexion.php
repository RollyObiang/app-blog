<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($motdepasse, $user['motdepasse'])) {
        $_SESSION['utilisateur'] = $user['nom'];
        header("Location: produits.php");
    } else {
        echo "<p style='color:red; text-align:center;'>Identifiants incorrects</p>";
    }
}
?>
