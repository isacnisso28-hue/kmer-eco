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
    die("Connexion échouée");
}

// Récupérer le solde disponible (earnings + total_invested)
$stmt = $pdo->prepare("SELECT earnings + total_invested + referral_earnings AS solde, phone FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$solde = $stmt->fetchColumn() ?: 0;

// Traitement de la demande de retrait
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = intval($_POST['montant']);
    $telephone = $user['phone'];

    if ($montant < 1000) {
        $message = "<div style='background:#b71c1c;color:white;padding:15px;border-radius:10px;text-align:center;margin:15px;'>
                        Le montant minimum est de 1 000 FCFA
                    </div>";
    }
    elseif ($montant > $solde) {
        $message = "<div style='background:#b71c1c;color:white;padding:15px;border-radius:10px;text-align:center;margin:15px;'>
                        Solde insuffisant ! Vous avez seulement ".number_format($solde)." FCFA
                    </div>";
    }
    else {
        // Enregistrer la demande
        $pdo->prepare("INSERT INTO retraits (user_id, montant, numero) VALUES (?,?,?)")
            ->execute([$user_id, $montant, $telephone]);

        $message = "<div style='background:#0b8b0b;color:white;padding:18px;border-radius:15px;text-align:center;margin:15px;font-size:1.1rem;'>
                        Demande de retrait de <strong>".number_format($montant)." FCFA</strong> envoyée avec succès !<br>
                        Délai de traitement : 24h maximum
                    </div>";
        $update = $pdo->prepare("UPDATE users SET total_invested = total_invested - ? WHERE id = ?");
                $update->execute([$montant, $user_id]);

    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Retrait • Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{background:linear-gradient(135deg,#7c1a1a,#9b1f1f);margin:0;padding:0;min-height:100vh;font-family:'Inter',sans-serif;color:#fff}
    .header{background:#a81313;padding:18px 0;text-align:center;font-size:1.7rem;font-weight:900;position:fixed;top:0;left:0;right:0;z-index:1000}
    .container{margin:90px 20px 100px}
    .solde-card{background:rgba(255,255,255,0.1);padding:25px;border-radius:25px;text-align:center;margin-bottom:30px}
    .solde{font-size:3rem;font-weight:900;color:#ffff00}
    .card{background:white;color:#333;padding:30px;border-radius:25px;box-shadow:0 15px 40px rgba(0,0,0,0.4)}
    input{padding:18px;border-radius:50px;border:none;width:100%;margin:12px 0;font-size:1.1rem}
    button{background:#d41e1e;color:white;padding:18px;border-radius:50px;border:none;width:100%;font-size:1.4rem;font-weight:900;cursor:pointer}
    button:hover{background:#b71c1c}
    .info{text-align:center;margin:20px 0;color:#666;font-size:1.1rem}
    .bottom-nav{position:fixed;bottom:0;left:0;right:0;background:white;display:flex;justify-content:space-around;padding:14px 0;box-shadow:0 -5px 20px rgba(0,0,0,0.1)}
    .nav-item{text-align:center;color:#999;font-size:0.9rem;cursor:pointer}
    .nav-item.active{color:#d41e1e;font-weight:bold}
    .nav-item i{font-size:1.8rem;display:block;margin-bottom:4px}
  </style>
</head>
<body>

  <div class="header">Demande de retrait</div>

  <div class="container">

    <div class="solde-card">
      <div style="font-size:1.1rem;color:#ccc">Solde disponible</div>
      <div class="solde"><?php echo number_format($solde); ?> FCFA</div>
    </div>

    <?php if ($message) echo $message; ?>

    <div class="card">
      <h2 style="text-align:center;color:#d41e1e;margin-bottom:20px">Retrait par Mobile Money</h2>
      <form method="post">
        <input type="number" name="montant" placeholder="Montant à retirer (min 1200)" 
               required min="1000" max="<?php echo $solde; ?>">
        <button type="submit">Demander le retrait</button>
      </form>

      <div class="info">
        Délai de paiement : <strong>24h maximum</strong><br>
        Frais de retrait : <strong>5 FCFA</strong>
      </div>
    </div>

  </div>

  <!-- BARRE DE MENU -->
  <div class="bottom-nav">
    <div class="nav-item" onclick="location.href='acceuil.php'"><i class="fas fa-home"></i>Accueil</div>
    <div class="nav-item" onclick="location.href='products.php'"><i class="fas fa-tools"></i>Produits</div>
    <div class="nav-item active"><i class="fas fa-wallet"></i>Portefeuille</div>
    <div class="nav-item" onclick="location.href='referall.php'"><i class="fa fa-users"></i>Équipe</div>
    <div class="nav-item" onclick="location.href='moi.php'"><i class="fas fa-user-circle"></i>Moi</div>
  </div>

</body>
</html>