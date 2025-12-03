<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dépôt • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.55rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000;box-shadow:0 4px 15px rgba(0,0,0,0.3)}
    .balance-card{background:rgba(255,255,255,0.97);color:#333;margin:85px 15px 25px;border-radius:22px;padding:24px;text-align:center;box-shadow:0 12px 35px rgba(0,0,0,0.25)}
    .balance{font-size:3.1rem;font-weight:900;color:#d41e1e}
    .section-title{font-size:1.5rem;font-weight:900;margin:40px 15px 10px;text-align:center}
    .payment-methods{margin:20px 15px;display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .method{background:white;color:#333;border-radius:22px;padding:20px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.2);cursor:pointer;transition:0.3s}
    .method:hover{transform:translateY(-8px);box-shadow:0 15px 40px rgba(220, 209, 213, 0.4)}
    .method i{font-size:3rem;margin-bottom:12px}
    .method.orange i{color:#f97316}
    .method.mtn i{color:#ffcb05}
    .method.eu i{color:#1e40af}
    .method.card i{color:#6366f1}
    .amount-input{margin:30px 15px;background:white;border-radius:22px;overflow:hidden}
    .amount-input input{width:100%;padding:25px;font-size:2rem;text-align:center;border:none;outline:none;color:#d41e1e;font-weight:900}
    .btn-deposit{background:#d41e1e;color:white;width:90%;margin:30px auto;padding:20px;border-radius:50px;font-size:1.5rem;font-weight:900;border:none;display:block;box-shadow:0 10px 30px rgba(212,30,92,0.5)}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0;box-shadow:0 -5px 20px rgba(0,0,0,0.1)}
    .nav-item{text-align:center;color:#999;font-size:0.85rem}
    .nav-item:nth-child(3){color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>

  <div class="header">Dépôt d'argent</div>

  <div class="section-title">Choisissez votre méthode</div>

  <div class="payment-methods">
    <div class="method orange" onclick="location.href='orange.php'">
      <i class="fas fa-mobile-alt"></i>
      <div style="font-weight:900;font-size:1.1rem">Orange Money</div>
    </div>
    <div class="method mtn" onclick="alert('Dépôt MTN MoMo en cours...')">
      <i class="fas fa-sim-card"></i>
      <div style="font-weight:900;font-size:1.1rem">MTN MoMo</div>
    </div>
  </div>
  <button class="btn-deposit">Valider</button>

  <div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>equipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>

</body>
</html>