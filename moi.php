<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mon Profil</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    body { background: linear-gradient(135deg, #7c1a1a, #9b1f1f); margin:0; padding:0; min-height:100vh; font-family:'Inter',sans-serif; color:#fff; }
    .header { background:#a81313; padding:18px 0; text-align:center; font-size:1.55rem; font-weight:900; position:fixed; top:0; left:0; right:0; z-index:1000; box-shadow:0 4px 15px rgba(0,0,0,0.3); }
    .profile-card { background:rgba(255,255,255,0.97); color:#333; margin:90px 20px 20px; border-radius:25px; padding:30px; text-align:center; box-shadow:0 15px 40px rgba(0,0,0,0.3); }
    .avatar { width:110px; height:110px; border-radius:50%; background:#ddd; margin:0 auto 15px; border:5px solid #d41e1e; background-image:url('https://i.imgur.com/8z3Kj5P.jpg'); background-size:cover; }
    .username { font-size:1.8rem; font-weight:900; color:#d41e1e; margin:10px 0; }
    .phone { font-size:1.1rem; color:#555; margin-bottom:25px; }

    .stats-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin:30px 0; }
    .stat-box { background:#d41e1e; color:white; padding:20px; border-radius:20px; text-align:center; }
    .stat-value { font-size:2rem; font-weight:900; }
    .stat-label { font-size:0.95rem; opacity:0.9; }

    .menu-list { background:white; margin:20px; border-radius:25px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.2); }
    .menu-item { padding:20px 25px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center; font-weight:600; color:#333; }
    .menu-item:last-child { border:none; }
    .menu-item i { font-size:1.5rem; color:#d41e1e; }

    .btn-logout { background:#d41e1e; color:white; width:90%; margin:30px auto; padding:18px; border-radius:50px; font-size:1.4rem; font-weight:900; border:none; display:block; }

    .bottom-nav { position:fixed; bottom:0; left:0; right:0; background:white; display:flex; justify-content:space-around; padding:14px 0; box-shadow:0 -5px 20px rgba(0,0,0,0.1); }
    .nav-item { text-align:center; color:#999; font-size:0.85rem; }
    .nav-item.active, .nav-item:last-child { color:#d41e1e; font-weight:bold; }
    .nav-item i { font-size:1.8rem; display:block; margin-bottom:4px; }
  </style>
</head>
<body>

  <div class="header">Mon Profil</div>

  <div class="profile-card">
    <div class="username">votre nom</div>
    <div class="phone">+237 6 90 123 456</div>
    <button class="btn-logout" onclick="location.href='withdrawn.php'">Retrait</button><button class="btn-logout" onclick="location.href='deposit.php'">depot</button>
   
  </div>

  <div class="menu-list">
    <div class="menu-item" onclick="location.href='investissements.php'">Mes investissements <i class="fas fa-tools"></i></div>
    <div class="menu-item" onclick="location.href='revenus.php'">Historique des retraits <i class="fas fa-chart-line"></i></div>
    <div class="menu-item" onclick="location.href='settings.php'">Paramètres <i class="fas fa-cog"></i></div>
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