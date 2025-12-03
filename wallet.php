<?php
session_start();


$user_id = $_SESSION['id_cli'];

// Connexion à la base de données (à adapter)
try {
    $pdo = new PDO("mysql:host=localhost;dbname=bde;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// === RÉCUPÉRATION DES STATISTIQUES ===
$stmt = $pdo->prepare("SELECT total_invested, earnings, referral_earnings FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$invested = $user['total_invested'] ?? 'XXXXXX';
$gains = $user['earnings'] ?? 'XXXXXX';
$parrans = $user['referral_earnings'] ?? 'XXXXXX';
$resultis= $invested+ $gains+ $parrans;
?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portefeuille • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.55rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000;box-shadow:0 4px 15px rgba(0,0,0,0.3)}
    .balance{background:rgba(255,255,255,0.97);color:#333;margin:90px 20px 30px;border-radius:25px;padding:30px;text-align:center;box-shadow:0 15px 40px rgba(0,0,0,0.3)}
    .amount{font-size:3.5rem;font-weight:900;color:#d41e1e}
    .actions{display:flex;gap:20px;margin:0 20px}
    .btn{background:white;color:#d41e1e;padding:28px;border-radius:25px;flex:1;text-align:center;font-size:1.4rem;font-weight:900;box-shadow:0 10px 30px rgba(0,0,0,0.2)}
    .btn.withdraw{background:#10b981;color:white}
    .recent{background:white;color:#333;margin:30px 20px;border-radius:22px;overflow:hidden}
    .recent-header{padding:20px;background:#d41e1e;color:white;font-weight:900}
    .recent-item{padding:18px 20px;border-bottom:1px solid #eee;display:flex;justify-content:space-between}
    .positive{color:#10b981;font-weight:900}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0;box-shadow:0 -5px 20px rgba(0,0,0,0.1)}
    .nav-item{text-align:center;color:#999;font-size:0.85rem}
    .nav-item:nth-child(3){color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>
  <div class="header">Mon Portefeuille</div>

  <div class="balance">
    <div style="font-size:1.1rem;color:#666"><?php echo $resultis; ?> FCFA</div>
    <div class="amount"></div>
  </div>

  <div class="actions">
    <div class="btn" onclick="location.href='deposit.php'">Dépôt</div>
    <div class="btn withdraw" onclick="location.href='withdrawn.php'">Retrait</div>
  </div>


  <div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>equipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>
</body>
</html>