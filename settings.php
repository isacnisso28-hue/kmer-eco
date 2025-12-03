<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paramètres • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.55rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000}
    .list{margin-top:90px}
    .item{background:white;color:#333;margin:12px 20px;padding:22px;border-radius:20px;display:flex;justify-content:space-between;align-items:center;font-weight:600}
    .logout{color:#d41e1e;font-weight:900}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0}
    .nav-item{text-align:center;color:#999;font-size:0.85rem}
    .nav-item:last-child{color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>
  <div class="header">Paramètres</div>
  <div class="list">
    <div class="item" onclick="location.href='change-password.php'">Modifier le mot de passe <i class="fas fa-chevron-right"></i></div>
        <div class="item logout" onclick="location.href='index.php'">Déconnexion <i class="fas fa-sign-out-alt"></i></div>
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