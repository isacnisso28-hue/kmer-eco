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

// ==================== BLOC DE TRAITEMENT DE L'INVESTISSEMENT ====================
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prix_produits = [
        "1" => 3000,
        "2" => 5000,
        "3" => 10000,
        "4" => 20000,
        "5" => 40000,
        "6" => 60000,
        "7" => 100000
    ];

    $bouton_clique = "";
    foreach ($prix_produits as $key => $prix) {
        if (isset($_POST[$key])) {
            $bouton_clique = $key;
            break;
        }
    }

    if ($bouton_clique === "") {
        $message = "<div style='background:#b71c1c;color:white;padding:15px;border-radius:10px;margin:15px;text-align:center;'>
                        Aucun produit sélectionné !
                    </div>";
    } else {
        $package_id = $bouton_clique;
        $montant    = $prix_produits[$bouton_clique];

        // Récupérer le solde
        $stmt = $pdo->prepare("SELECT total_invested + earnings + referral_earnings AS solde FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_row = $stmt->fetch(PDO::FETCH_ASSOC);
        $solde = $user_row['solde'] ?? 0;

        if ($solde < $montant) {
            $message = "<div style='background:#b71c1c;color:white;padding:15px;border-radius:10px;margin:15px;text-align:center;'>
                            Solde insuffisant ! Vous avez $solde FCFA, il faut $montant FCFA.
                        </div>";
        } else {
            $pdo->beginTransaction();
            try {
                // 1. Ajouter l'investissement
                $insert = $pdo->prepare("INSERT INTO investments (user_id, package_id, amount, created_at) 
                                        VALUES (?, ?, ?, NOW())");
                $insert->execute([$user_id, $package_id, $montant]);

                // 2. Mettre à jour total_invested
                $update = $pdo->prepare("UPDATE users SET total_invested = total_invested - ? WHERE id = ?");
                $update->execute([$montant, $user_id]);

                $pdo->commit();

                $message = "<div style='background:#0b8b0b;color:white;padding:18px;border-radius:15px;margin:15px;text-align:center;font-weight:bold;'>
                                Investissement de <strong>" . number_format($montant) . " FCFA</strong> réussi !<br>
                                Produit n°$package_id bien enregistré.
                            </div>";
                 // === DÉBUT DU CODE À COLLER APRÈS UN INVESTISSEMENT RÉUSSI ===
                function donner_commissions_parrainage($pdo, $user_id_qui_investit, $montant_investi) {
                
                    // Pourcentage par niveau
                    $taux = [
                        1 => 0.30,  // 10% pour le parrain direct
                        2 => 0.10,  // 5% pour le parrain du parrain
                        3 => 0.05   // 3% pour le niveau 3
                    ];
                  
                    $current = $user_id_qui_investit;  // On commence par celui qui vient d'investir
                  
                    for ($niveau = 1; $niveau <= 3; $niveau++) {
                    
                        // On cherche qui est le parrain de $current
                        $req = $pdo->prepare("SELECT parrain_id FROM users WHERE id = ?");
                        $req->execute([$current]);
                        $resultat = $req->fetch();
                    
                        // S’il n’y a pas de parrain → on arrête tout
                        if (!$resultat || empty($resultat['parrain_id'])) {
                            break;
                        }
                      
                        $parrain_id = $resultat['parrain_id'];
                      
                        // On calcule le gain pour ce niveau
                        $gain = $montant_investi * $taux[$niveau];   // ex: 50 000 × 0.10 = 5 000
                      
                        // On ajoute le gain dans earnings + referral_earnings du parrain
                        $pdo->prepare("
                            UPDATE users 
                            SET earnings = earnings + ?, 
                                referral_earnings = referral_earnings + ? 
                            WHERE id = ?
                        ")->execute([$gain, $gain, $parrain_id]);
                      
                        // On passe au niveau suivant
                        $current = $parrain_id;
                    }
                }
                // === FIN DU CODE ===
                donner_commissions_parrainage($pdo, $user_id, $montant);
                // Recharge la page après 2 secondes pour voir le nouveau solde
                header("Refresh: 2");

            } catch (PDOException $e) {
                $pdo->rollBack();

                // ←←←← ICI ON AFFICHE L'ERREUR EXACTE (très utile pour débugger) ←←←←
                $error_code = $e->getCode();
                $error_msg  = $e->getMessage();

                $message = "<div style='background:#b71c1c;color:white;padding:15px;border-radius:10px;margin:15px;'>
                                <strong>Erreur technique :</strong><br>
                                Code : $error_code<br>
                                Message : $error_msg<br><br>
                                → Vérifie que la table <code>investments</code> existe et que les colonnes sont bonnes !
                            </div>";
            }
        }
    }
}

// Recharge le solde pour affichage
$stmt = $pdo->prepare("SELECT total_invested + earnings AS solde FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Kmer-eco - Investir & Gagner</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    body { 
      background: linear-gradient(135deg, #7c1a1a, #9b1f1f); 
      margin:0; padding:0; min-height:100vh; 
      font-family:'Inter',sans-serif; color:#fff; 
    }

    .header {
      background: #a81313;
      padding: 18px 0;
      text-align: center;
      font-size: 1.8rem;
      font-weight: 900;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    }

    .balance-card {
      background: rgba(255,255,255,0.98);
      color: #a81313;
      margin: 90px 15px 30px;
      border-radius: 24px;
      padding: 28px;
      text-align: center;
      box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    }
    .balance { font-size: 3.4rem; font-weight: 900; color: #d41e1e; }

    .section-title {
      font-size: 1.6rem; font-weight: 900; margin: 40px 15px 20px;
      color: #ffff00;
    }

    .product-card {
      margin: 20px 15px;
      border-radius: 28px;
      overflow: hidden;
      background: white;
      box-shadow: 0 15px 40px rgba(212,30,30,0.5);
      transition: transform 0.3s;
    }
    .product-card:hover { transform: translateY(-8px); }
    
    .product-img { 
      height: 260px; 
      background-size: cover; 
      background-position: center; 
      position: relative;
    }
    .product-img::after {
      content: "Kmer-eco";
      position: absolute;
      bottom: 12px; right: 16px;
      background: #d41e1e; color: white;
      padding: 6px 14px; border-radius: 50px;
      font-weight: bold; font-size: 0.9rem;
    }

    .product-info { padding: 26px; color: #333; }
    .product-name { 
      font-size: 1.55rem; font-weight: 900; 
      color: #d41e1e; margin-bottom: 10px; 
    }
    .product-desc { 
      background: #ffebee; color: #c62828; 
      padding: 14px; border-radius: 16px; 
      font-weight: 600; margin-bottom: 18px; 
    }
    .product-stats { 
      display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 20px 0; 
    }
    .stat-label { color: #555; font-size: 0.95rem; }
    .stat-value { font-weight: 900; font-size: 1.25rem; color: #d41e1e; }
    
    .price { 
      font-size: 2.8rem; font-weight: 900; 
      color: #d41e1e; text-align: center; 
      margin: 20px 0; 
    }
    .btn-invest {
      background: #d41e1e; color: white;
      width: 100%; padding: 20px; border-radius: 50px;
      font-size: 1.5rem; font-weight: 900; 
      border: none; cursor: pointer;
      transition: 0.3s;
    }
    .btn-invest:hover { background: #b71c1c; transform: scale(1.03); }

    .bottom-nav {
      position: fixed; bottom: 0; left: 0; right: 0;
      background: white; display: flex; justify-content: space-around;
      padding: 14px 0; box-shadow: 0 -5px 20px rgba(0,0,0,0.15);
    }
    .nav-item { text-align: center; color: #999; font-size: 0.9rem; }
    .nav-item.active { color: #d41e1e; font-weight: bold; }
    .nav-item i { font-size: 1.9rem; display: block; margin-bottom: 4px; }
  </style>
</head>
<body>

  <div class="header">Kmer-eco</div>

  <div class="balance-card">
    <div style="color:#888; font-size:1rem;">Solde disponible (FCFA)</div>
    <div class="balance"><?php echo $resultis; ?> FCFA</div>
  </div>
    <?php if (!empty($message)) echo $message; ?>
  <div class="section-title">Produits disponibles à investir maintenant</div>
<form action="" method="post">
  <!-- 1. Chaises en plastique recyclé -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/chaises.webp');"></div>
    <div class="product-info">
      <div class="product-name">chaises en plastique recyclé</div>
      <div class="product-desc">chaises en plastique recyclé</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">30 jours</span></div>
        <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">300fcfa/jour</span></div>
        <div><span class="stat-value total">9 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">3 000 FCFA</div>
      <button class="btn-invest" name="1">Investir maintenant</button>
    </div>
  </div>
<!-- 2. Chaises VIP -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/chaises vip.webp');"></div>
    <div class="product-info">
      <div class="product-name">chaises en plastique recyclé</div>
      <div class="product-desc">chaises en plastique recyclé</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">30 jours</span></div>
        <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">400fcfa/jour</span></div>
        <div><span class="stat-value total">12 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">5 000 FCFA</div>
      <button class="btn-invest" name="2">Investir maintenant</button>
    </div>
  </div>
  <!-- 3. Pavés écologiques -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/paves-recycles.jpg');"></div>
    <div class="product-info">
      <div class="product-name">Pavés 100% Plastique Recyclé</div>
      <div class="product-desc">1m² = 7kg de plastique recyclé</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">40 jours</span></div>
        <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">700fcfa/jour</span></div>
        <div><span class="stat-value total">28 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">10 000 FCFA</div>
      <button class="btn-invest" name="3">Investir maintenant</button>
    </div>
  </div>
 <!-- 4. Pavés VIP -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/pavé vip.webp');"></div>
    <div class="product-info">
      <div class="product-name">Pavés VIP</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">40 jours</span></div>
        <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">1800fcfa/jour</span></div>
        <div><span class="stat-value total">72 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">20 000 FCFA</div>
      <button class="btn-invest" name="4">Investir maintenant</button>
    </div>
  </div>
  <!-- 5. Meubles -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/meubles-recycles.jpg');"></div>
    <div class="product-info">
      <div class="product-name">Mobilier Design Recyclé</div>
      <div class="product-desc">Tables, chaises, bancs en plastique fondu</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">60 jours</span></div>
         <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">4000fcfa/jour</span></div>
        <div><span class="stat-value total">240 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">40 000 FCFA</div>
      <button class="btn-invest" name="5">Investir maintenant</button>
    </div>
  </div>

  <!-- 6. Meubles VIP -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/meubles vip.webp');"></div>
    <div class="product-info">
      <div class="product-name">Meubles VIP</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">60 jours</span></div>
         <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">6000fcfa/jour</span></div>
        <div><span class="stat-value total">360 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">60 000 FCFA</div>
      <button class="btn-invest" name="7">Investir maintenant</button>
    </div>
  </div>

  <!-- 7. Roues de voiture  -->
  <div class="product-card">
    <div class="product-img" style="background-image:url('img/OIP.webp');"></div>
    <div class="product-info">
      <div class="product-name">Roues de voiture</div>
      <div class="product-stats">
        <div><span class="stat-label">Durée</span><br><span class="stat-value">60 jours</span></div>
         <div><span class="stat-label">revenu journalier</span><br><span class="stat-value">8500fcfa/jour</span></div>
        <div><span class="stat-value total">510 000 FCFA</span><br><span class="stat-label">revenu total</span></div>
      </div>
      <div class="price">100 000 FCFA</div>
      <button class="btn-invest" name="7">Investir maintenant</button>
    </div>
    </form>
  </div>

  <!-- Navigation -->
  <div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item active" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>equipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>
</body>
</html>