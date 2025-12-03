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
    <title>Kmer-eco | Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Montserrat', sans-serif;
            background: #ffffff;
            color: #333;
            padding-bottom: 80px; /* espace pour la barre du bas */
            min-height: 100vh;
        }

        /* ===== BARRE DE NAVIGATION DU BAS (comme sur ta capture) ===== */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #fff;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
            z-index: 1000;
        }
        .bottom-nav a {
            text-align: center;
            text-decoration: none;
            color: #999;
            font-size: 0.9rem;
            flex: 1;
        }
        .bottom-nav a.active span { font-weight: 600; }

        /* ===== HEADER ROUGE ===== */
        header {
            background: #d32f2f;
            color: white;
            text-align: center;
            padding: 20px 15px;
        }
        .logo { font-size: 2rem; font-weight: 700; letter-spacing: 1px; }
        .nav-item { text-align: center; color: #999; font-size: 0.9rem; }
    .nav-item.active { color: #d41e1e; font-weight: bold; }
    .nav-item i { font-size: 1.9rem; display: block; margin-bottom: 4px; }
            /* ===== SECTION PRODUIT À INVESTIR ===== */
            .description {
            font-size: 1.4rem;
            text-align: center;
            margin-bottom: 3rem;
            line-height: 1.8;
            color: #000000ff;
        }
        
        .highlight {
            color: #ff5252;
            font-weight: 600;
        }
        .wallet-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 82, 82, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        .deposit-btn {
            background: #ff1744;
            color: white;
            border: none;
            padding: 1rem 3rem;
            font-size: 1.3rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            box-shadow: 0 8px 20px rgba(255, 23, 68, 0.4);
        }
        
        .deposit-btn:hover {
            background: #ff5252;
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(255, 23, 68, 0.6);
        }
        .balance {
            font-size: 3rem;
            font-weight: 700;
            color: #ff5252;
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo">Kmer-eco</div>
    </header>
    
        <div class="wallet-section">
            <h2>Votre solde actuel</h2>
            <div class="balance" id="balance"><?php echo $resultis; ?> FCFA</div>
            <p>Devenez actionnaire secondaire dès aujourd’hui</p>
            <button class="deposit-btn" onclick="location.href='deposit.php'">Effectuer un dépôt</button>
        </div>
        <section class="description">
            <img src="img/partenaires-officiel.jpg" alt="" width="400px">
             <span class="highlight"><strong>Kmer-eco : de déchets plastiques a richesse durable</strong></span><br>
             <h6>Et si chaque bouteille jetée dans la rue devenait une source de revenus ?
Et si le plastique qui pollue nos caniveaux, nos plages et nos sols se transformait en sacs solides, en meubles design, en pavés écologiques et en opportunités économiques pour des milliers de familles camerounaises ?
C’est exactement ce que fait Kmer-eco.
Nous vivons dans un pays où, chaque jour, des tonnes de plastique sont abandonnées dans la nature. Ce plastique met plus de 400 ans à se dégrader, libère des microplastiques toxiques dans notre eau et notre chaîne alimentaire, asphyxie nos poissons, brûle dans les décharges sauvages et contribue au réchauffement climatique.
Mais chez Kmer-eco, nous avons décidé que ce déchet n’était pas une fatalité : c’est une ressource inexploité</h6>
             <span class="highlight"><strong>Comment ça marche ?</strong></span><br>
             <h6>Kmer-eco est la première plateforme d’investissement participatif 100 % dédiée au recyclage des plastiques au Cameroun.

Vous, nos actionnaires secondaires
En effectuant un simple dépôt (à partir de 3 000 FCFA), vous financez directement la collecte, le tri et la transformation de déchets plastiques en nouveaux produits de qualité.
Nous transformons le déchet en produit vendu
Les plastiques collectés dans les quartiers, les marchés et les écoles sont lavés, broyés, fondus et moulés pour donner naissance à des sacs de courses renforcés, des kits alimentaires réutilisables, des dalles de pavage, des tables-bancs scolaires, etc. Tous ces produits sont fabriqués sur commande et vendus à des particuliers, des entreprises et des institutions.
Vous touchez votre part sur chaque vente
À chaque produit vendu, une partie du bénéfice vous est reversée proportionnellement à votre investissement initial. Plus vous investissez, plus vous gagnez, et plus nous collectons de plastique dans l’environnement.</h6>
        </section>
    <div class="bottom-nav">
    <div class="nav-item active" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fa fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>equipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>

</body>
</html>