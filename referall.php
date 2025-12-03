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
$stmt = $pdo->prepare("SELECT referral_code FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$referral_code = $user['referral_code'] ?? 'XXXXXX';
$lien_parrainage = "https://tonsite.com/register.php?ref=" . $referral_code;

// Nombre total de filleuls
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE parrain_id = ?");
$stmt->execute([$user_id]);
$total_filleuls = $stmt->fetchColumn();

// Nombre de filleuls ayant investi (ex: champ 'has_invested' = 1 ou montant > 0)
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM users u
    LEFT JOIN investments i ON u.id = i.user_id 
    WHERE u.parrain_id = ? AND i.amount > 0
");
$stmt->execute([$user_id]);
$filleuls_investisseurs = $stmt->fetchColumn();

// Liste des filleuls (optionnel, les 10 derniers par exemple)
$stmt = $pdo->prepare("
    SELECT  created_at, phone
    FROM users u 
    WHERE parrain_id = ? 
    ORDER BY u.created_at DESC ");
$stmt->execute([$user_id]);
$filleuls = $stmt->fetchAll(PDO::FETCH_ASSOC);
$idd = $user['id'] ?? 'XXXXXX';

// Liste des filleuls (optionnel, les 10 derniers par exemple)
$stm = $pdo->prepare("
    SELECT  id
    FROM  investments
    WHERE user_id = ? ");
$stm->execute([$idd]);
$statut="inactif";
if($stm->fetchAll(PDO::FETCH_ASSOC)){
    $statut="actif";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Équipe - Parrainage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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
    .nav-item { text-align: center; color: #999; font-size: 0.9rem; }
    .nav-item.active { color: #d41e1e; font-weight: bold; }
    .nav-item i { font-size: 1.9rem; display: block; margin-bottom: 4px; }
    
  </style>
    <style>
        :root {
            --rouge-principal: #e63946;
            --rouge-fonce: #d00000;
            --blanc: #ffffff;
            --gris-clair: #f8f9fa;
        }
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(230, 57, 70, 0.15);
            overflow: hidden;
        }
        .card-header {
            background: var(--rouge-principal);
            color: white;
            font-weight: 600;
            text-align: center;
            padding: 1.5rem;
        }
        .stat-box {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: transform 0.3s;
            border: 2px solid transparent;
        }
        .stat-box:hover {
            transform: translateY(-8px);
            border-color: var(--rouge-principal);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.2);
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--rouge-principal);
        }
        .stat-label {
            color: #555;
            font-weight: 500;
            margin-top: 0.5rem;
        }
        .btn-copy {
            background: var(--rouge-principal);
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
        }
        .btn-copy:hover {
            background: var(--rouge-fonce);
        }
        .referral-link {
            background: #f1f3f5;
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 1rem;
            word-break: break-all;
            font-family: monospace;
            font-size: 1.1rem;
        }
        .table {
            background: white;
        }
        .table th {
            background: var(--rouge-principal);
            color: white;
        }
        .badge-invested {
            background: #2ecc71;
            color: white;
        }
    </style>
</head>
<body class="pb-5">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <h2 class="text-center mb-5" style="color: var(--rouge-principal); font-weight: 800;">
                <i class="fas fa-users"></i> Mon Équipe de Parrainage
            </h2>

            <!-- Stats principales -->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="stat-box">
                        <div class="stat-number"><?= $total_filleuls ?></div>
                        <div class="stat-label">Filleuls total</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <div class="stat-number"><?= $filleuls_investisseurs ?></div>
                        <div class="stat-label">Filleuls ayant investi</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <div class="stat-label">Sur chaque personne pariner qui investiz, vous recevez 30% de son investissement <br>
                            Invitez 5 persone et recevez 7000FCFA de plus <br> Invitez 15 persone et recevez 10000FCFA<br>Invitez 30 persone et recevez 25000FCFA </div>
                    </div>
                </div>
            </div>
            <!-- Lien de parrainage -->
            <div class="card mb-5">
                <div class="card-header">
                    <i class="fas fa-link"></i> Votre lien de parrainage personnel
                </div>
                <div class="card-body p-4">
                    <div class="referral-link mb-3" id="referralLink">
                        <?= htmlspecialchars($lien_parrainage) ?>
                    </div>
                    <div class="text-center">
                        <button class="btn btn-copy text-white" onclick="copyToClipboard()">
                            <i class="fas fa-copy"></i> Copier le lien
                        </button>
                        <button class="btn btn-outline-danger ms-3" onclick="shareLink()">
                            <i class="fas fa-share-alt"></i> Partager
                        </button>
                    </div>
                    <div class="text-center mt-3">
                        <small class="text-muted">Partagez ce lien pour recruter de nouveaux membres !</small>
                    </div>
                </div>
            </div>

            <!-- Liste des filleuls -->
            <?php if ($total_filleuls > 0): ?>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Mes filleuls (<?= $total_filleuls ?>)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>numero</th>
                                    <th>Inscription</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filleuls as $f): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($f['phone']) ?></strong></td>
                                    <td><?= date('d/m/Y', strtotime($f['created_at'])) ?></td>
                                    <td><strong><?= htmlspecialchars($statut) ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Vous n'avez pas encore de filleuls. Partagez votre lien pour commencer !
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item" onclick="location.href='wallet.php'"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item active" onclick="location.href='referall.php'"><i class="fa fa-users"></i>equipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>
<script>
function copyToClipboard() {
    const link = document.getElementById('referralLink').innerText;
    navigator.clipboard.writeText(link).then(() => {
        alert('Lien copié dans le presse-papier !');
    });
}

function shareLink() {
    const link = document.getElementById('referralLink').innerText;
    if (navigator.share) {
        navigator.share({
            title: 'Rejoins-moi sur la plateforme !',
            text: 'Inscris-toi avec mon lien de parrainage et profite des avantages !',
            url: link
        });
    } else {
        copyToClipboard();
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>