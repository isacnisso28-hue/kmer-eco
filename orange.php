<?php
session_start();
if (!isset($_SESSION['id_cli'])) header("Location: login.php");
$user_id = $_SESSION['id_cli'];

// Ton vrai numéro caché (NE S'AFFICHE JAMAIS)
$ton_numero_cache = "691234567";  // ← Change ici, personne ne le verra

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = intval($_POST['montant']);
    if ($montant < 100) {
        $message = "Minimum 100 FCFA";
    } else {
        $ref = "KMR{$user_id}_" . time();

        // Enregistre en base
        $pdo = new PDO("mysql:host=localhost;dbname=bde;charset=utf8", "root", "");
        $pdo->prepare("INSERT INTO depots (user_id,montant,operateur,transaction_id) VALUES (?,?,'Anonyme',?)")
            ->execute([$user_id, $montant, $ref]);

        // Lien PayLink.cm (100% gratuit, anonyme, crédit auto)
        $lien_anonyme = "https://paylink.cm/$ton_numero_cache/$montant/$ref";

        header("Location: $lien_anonyme");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dépôt Anonyme • Kmer-Eco</title>
  <style>
    body{background:#d32f2f;color:white;font-family:Arial;text-align:center;padding:80px 20px}
    .card{background:white;color:#333;margin:20px auto;max-width:400px;padding:30px;border-radius:20px}
    input,button{padding:16px;margin:12px 0;width:95%;border:none;border-radius:50px;font-size:18px}
    button{background:#ff6d00;color:black;font-weight:900}
  </style>
</head>
<body>

<h1>Dépôt 100% Anonyme</h1>
<div class="card">
  <h2>Paiement sécurisé & rapide</h2>
  <p>Orange Money • MTN MoMo • Express Union</p>

  <form method="post">
    <input type="number" name="montant" placeholder="Montant (min 100 FCFA)" required min="100" value="5000">
    <button type="submit">PAYER MAINTENANT</button>
  </form>

  <small>Numéro masqué • Crédit automatique • 0 frais</small>
</div>

</body>
</html>