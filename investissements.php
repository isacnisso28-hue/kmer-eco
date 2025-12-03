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

// === Réclamation du gain journalier ===
if (isset($_POST['claim']) && isset($_POST['inv_id'])) {
    $inv_id = intval($_POST['inv_id']);

    $stmt = $pdo->prepare("SELECT * FROM investments WHERE id = ? AND user_id = ?");
    $stmt->execute([$inv_id, $user_id]);
    $inv = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($inv) {
        $today = date('Y-m-d');
        $last_claim = $inv['last_claim_date'] ? date('Y-m-d', strtotime($inv['last_claim_date'])) : '';

        // Vérifie si déjà réclamé aujourd'hui
        if ($last_claim !== $today) {
            $daily_income = match((int)$inv['package_id']) {
                1 => 300,   2 => 400,
                3 => 700,   4 => 1800,
                5 => 4000,  6 => 6000,
                7 => 8500,  default => 0
            };

            $pdo->beginTransaction();
            try {
                // Ajouter le gain au solde (earnings)
                $pdo->prepare("UPDATE users SET earnings = earnings + ? WHERE id = ?")
                    ->execute([$daily_income, $user_id]);

                // Mettre à jour la date de dernière réclamation
                $pdo->prepare("UPDATE investments SET last_claim_date = NOW() WHERE id = ?")
                    ->execute([$inv_id]);

                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        }
    }
}

// === Récupérer les investissements actifs + calcul des jours restants ===
$stmt = $pdo->prepare("
    SELECT i.*, p.name, p.duration_days, p.daily_income, p.price,
           DATEDIFF(NOW(), i.investment_date) AS jours_ecoules
    FROM investments i
    JOIN (
        SELECT 1 as id, 'Chaises en plastique recyclé' as name, 30 as duration_days, 300 as daily_income, 3000 as price
        UNION SELECT 2, 'Chaises VIP', 30, 400, 5000
        UNION SELECT 3, 'Pavés écologiques', 40, 700, 10000
        UNION SELECT 4, 'Pavés VIP', 40, 1800, 20000
        UNION SELECT 5, 'Mobilier Design Recyclé', 60, 4000, 40000
        UNION SELECT 6, 'Meubles VIP', 60, 6000, 60000
        UNION SELECT 7, 'Roues de voiture', 60, 8500, 100000
    ) p ON i.package_id = p.id
    WHERE i.user_id = ?
    ORDER BY i.investment_date DESC
");
$stmt->execute([$user_id]);
$investments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats rapides
$total_actifs = count($investments);
$total_gains = 0;
foreach ($investments as $inv) {
    $total_gains += $inv['daily_income'] * min($inv['jours_ecoules'], $inv['duration_days']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes Investissements • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.55rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000;box-shadow:0 4px 15px rgba(0,0,0,0.3)}
    .container{margin:90px 20px 100px}
    .stats{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin:20px 0}
    .stat{background:rgba(255,255,255,0.15);padding:18px;border-radius:20px;text-align:center}
    .stat-value{font-size:1.8rem;font-weight:900;color:#ff1744}
    .section-title{font-size:1.5rem;font-weight:900;margin:30px 0 15px;text-align:center}
    .card{background:white;color:#333;border-radius:25px;overflow:hidden;margin-bottom:25px;box-shadow:0 12px 35px rgba(0,0,0,0.3);position:relative}
    .img{height:190px;background-size:cover;background-position:center;position:relative}
    .badge{position:absolute;top:10px;right:10px;background:#ff1744;color:white;padding:6px 14px;border-radius:20px;font-weight:900;font-size:0.9rem}
    .badge.done{background:#10b981}
    .info{padding:22px}
    .name{font-size:1.45rem;font-weight:900;color:#d41e1e;margin-bottom:6px}
    .daily{font-size:1.1rem;color:#10b981;font-weight:900}
    .progress{height:12px;background:#eee;border-radius:10px;overflow:hidden;margin:15px 0}
    .bar{height:100%;background:#d41e1e;transition:width 0.8s}
    .bar.done{background:#10b981}
    .countdown{font-size:1.3rem;font-weight:900;color:#d41e1e;text-align:center;margin:15px 0}
    .gain{text-align:center;font-size:1.2rem;margin:10px 0}
    .gain strong{color:#10b981;font-size:1.6rem}
    .btn{background:#d41e1e;color:white;border:none;padding:16px;border-radius:50px;font-size:1.3rem;font-weight:900;width:100%;margin-top:10px;cursor:pointer}
    .btn:disabled{background:#666;color:#aaa;cursor:not-allowed;opacity:0.7}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0;box-shadow:0 -5px 20px rgba(0,0,0,0.1)}
    .nav-item{text-align:center;color:#999;font-size:0.85rem;cursor:pointer}
    .nav-item.active{color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>

  <div class="header">Mes Investissements</div>

  <div class="container">

    <div class="stats">
      <div class="stat"><div class="stat-value"><?php echo $total_actifs; ?></div><div>Investissements actifs</div></div>
      <div class="stat"><div class="stat-value"><?php echo number_format($total_gains); ?></div><div>Gains totaux</div></div>
    </div>

    <div class="section-title">Investissements en cours</div>

    <?php foreach ($investments as $inv): 
        $jours_ecoules = $inv['jours_ecoules'];
        $jours_restants = max(0, $inv['duration_days'] - $jours_ecoules);
        $progress = $inv['duration_days'] > 0 ? ($jours_ecoules / $inv['duration_days']) * 100 : 100;
        $termine = $jours_restants <= 0;
        $aujourdhui = date('Y-m-d');
        $derniere_reclamation = $inv['last_claim_date'] ? date('Y-m-d', strtotime($inv['last_claim_date'])) : '';
        $deja_reclame_aujourdhui = ($derniere_reclamation === $aujourdhui);
    ?>
    <div class="card">
      <div class="img" style="background-image:url('img/<?php 
        echo $inv['package_id'] == 1 ? 'chaises.webp' : 
             ($inv['package_id'] == 2 ? 'chaises vip.webp' : 
             ($inv['package_id'] == 3 || $inv['package_id'] == 4 ? 'paves-recycles.jpg' : 'meubles-recycles.jpg')); ?>')">
        <div class="badge <?php echo $termine ? 'done' : ''; ?>">
          <?php echo $termine ? 'TERMINÉ' : 'ACTIF'; ?>
        </div>
      </div>
      <div class="info">
        <div class="name"><?php echo htmlspecialchars($inv['name']); ?></div>
        <div class="daily">+<?php echo number_format($inv['daily_income']); ?> FCFA / jour</div>
        <div>Acheté le <?php echo date('d/m/Y', strtotime($inv['investment_date'])); ?></div>
        <div class="progress"><div class="bar <?php echo $termine ? 'done' : ''; ?>" style="width:<?php echo min(100, $progress); ?>%"></div></div>
        
        <?php if ($termine): ?>
          <div class="countdown">Investissement terminé</div>
          <div class="gain">Gains totaux : <strong><?php echo number_format($inv['daily_income'] * $inv['duration_days']); ?> FCFA</strong></div>
          <button class="btn done" onclick="location.href='products.php'">Réinvestir ce produit</button>
        <?php else: ?>
          <div class="countdown">Reste <?php echo $jours_restants; ?> jour<?php echo $jours_restants > 1 ? 's' : ''; ?></div>
          <div class="gain">Gains perçus : <strong><?php echo number_format($inv['daily_income'] * $jours_ecoules); ?> FCFA</strong></div>

          <form method="post" style="margin:0;">
            <input type="hidden" name="inv_id" value="<?php echo $inv['id']; ?>">
            <button type="submit" name="claim" class="btn" <?php echo $deja_reclame_aujourdhui ? 'disabled' : ''; ?>>
              <?php echo $deja_reclame_aujourdhui ? 'Réclamé aujourd’hui' : 'Réclamer +' . number_format($inv['daily_income']) . ' FCFA'; ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <?php if (empty($investments)): ?>
      <div style="text-align:center;padding:50px;color:white;font-size:1.4rem;">
        Aucun investissement pour le moment.<br><br>
        <button onclick="location.href='products.php'" style="background:#d41e1e;color:white;padding:15px 30px;border:none;border-radius:50px;font-size:1.3rem;font-weight:900;cursor:pointer;">
          Commencer à investir
        </button>
      </div>
    <?php endif; ?>

  </div>

  <!-- BARRE DE NAVIGATION INTACTE -->
  <div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>Équipe</div>
    <div class="nav-item active"><i class="fas fa-chart-line"></i>Investissements</div>
  </div>

</body>
</html>