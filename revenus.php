<?php
session_start();
if (!isset($_SESSION['id_cli'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['id_cli'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bde;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer l'historique des retraits
$stmt = $pdo->prepare("
    SELECT * FROM retraits 
    WHERE user_id = ? 
    ORDER BY date_demande DESC
");
$stmt->execute([$user_id]);
$retraits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistiques rapides
$total_retraits = count($retraits);
$montant_total = 0;
foreach ($retraits as $r) {
    if ($r['statut'] === 'validé') {
        $montant_total += $r['montant'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historique des retraits • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.55rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000;box-shadow:0 4px 15px rgba(0,0,0,0.3)}
    .container{margin:90px 20px 100px}
    .stats{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin:20px 0}
    .stat{background:rgba(255,255,255,0.15);padding:18px;border-radius:20px;text-align:center}
    .stat-value{font-size:1.8rem;font-weight:900;color:#ffff00}
    .section-title{font-size:1.5rem;font-weight:900;margin:30px 0 15px;text-align:center;color:#ffff00}
    .card{background:white;color:#333;border-radius:20px;overflow:hidden;margin-bottom:18px;box-shadow:0 10px 30px rgba(0,0,0,0.4);padding:18px;position:relative}
    .montant{font-size:1.6rem;font-weight:900;color:#d41e1e;text-align:center;margin:10px 0}
    .info-line{display:flex;justify-content:space-between;margin:8px 0;font-size:1rem}
    .label{color:#666;font-weight:600}
    .statut{padding:6px 14px;border-radius:50px;font-weight:900;font-size:0.9rem}
    .statut.en_attente{background:#ff9800;color:white}
    .statut.valide{background:#10b981;color:white}
    .statut.rejete{background:#f44336;color:white}
    .no-data{text-align:center;padding:60px 20px;font-size:1.3rem}
    .no-data button{background:#d41e1e;color:white;padding:16px 32px;border:none;border-radius:50px;font-size:1.3rem;font-weight:900;cursor:pointer;margin-top:20px}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0;box-shadow:0 -5px 20px rgba(0,0,0,0.1);z-index:1000}
    .nav-item{text-align:center;color:#999;font-size:0.85rem;cursor:pointer}
    .nav-item.active{color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>

  <div class="header">Historique des retraits</div>

  <div class="container">

    <div class="stats">
      <div class="stat">
        <div class="stat-value"><?php echo $total_retraits; ?></div>
        <div>Retraits effectués</div>
      </div>
      <div class="stat">
        <div class="stat-value"><?php echo number_format($montant_total); ?> FCFA</div>
        <div>Total retiré</div>
      </div>
    </div>

    <div class="section-title">Tous vos retraits</div>

    <?php if (empty($retraits)): ?>
      <div class="no-data">
        <i class="fas fa-history" style="font-size:4rem;color:#666;margin-bottom:20px"></i>
        <div>Aucun retrait effectué pour le moment</div>
        <button onclick="location.href='wallet.php'">Faire un retrait</button>
      </div>
    <?php else: ?>
      <?php foreach ($retraits as $r): ?>
        <div class="card">
          <div class="montant"><?php echo number_format($r['montant']); ?> FCFA</div>
          
          <div class="info-line">
            <span class="label">Date de demande</span>
            <span><?php echo date('d/m/Y à H:i', strtotime($r['date_demande'])); ?></span>
          </div>

          <div class="info-line">
            <span class="label">Méthode</span>
            <span><?php echo htmlspecialchars($r['methode']); ?></span>
          </div>

          <div class="info-line">
            <span class="label">Numéro</span>
            <span><?php echo htmlspecialchars($r['numero']); ?></span>
          </div>

          <?php if ($r['statut'] === 'validé' && $r['date_validation']): ?>
          <div class="info-line">
            <span class="label">Validé le</span>
            <span><?php echo date('d/m/Y à H:i', strtotime($r['date_validation'])); ?></span>
          </div>
          <?php endif; ?>

          <div style="text-align:center;margin-top:15px">
            <span class="statut <?php 
              echo $r['statut'] === 'en_attente' ? 'en_attente' : 
                   ($r['statut'] === 'validé' ? 'valide' : 'rejete');
            ?>">
              <?php echo strtoupper($r['statut']); ?>
            </span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>

  <!-- BARRE DE MENU (active automatiquement sur cette page si le fichier s'appelle historique_retraits.php) -->
  <div class="bottom-nav">
    <div class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'acceuil.php' ? 'active' : ''); ?>" 
         onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    
    <div class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''); ?>" 
         onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    
    <div class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'wallet.php' ? 'active' : ''); ?>" 
         onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    
    <div class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'referall.php' ? 'active' : ''); ?>" 
         onclick="location.href='referall.php'"><i class="fa fa-users"></i>Équipe</div>
    
    <div class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'moi.php' ? 'active' : ''); ?>" 
         onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>

</body>
</html>