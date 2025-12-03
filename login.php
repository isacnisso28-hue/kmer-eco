<?php
session_start();

// === CONNEXION BDD ===
$conn = mysqli_connect("localhost", "root", "", "bde");
if (!$conn) {
    die("Erreur de connexion à la base de données");
}
mysqli_set_charset($conn, "utf8");

// === VARIABLES POUR MESSAGES ===
$erreur = "";
$success = "";

// === TRAITEMENT DU FORMULAIRE DE CONNEXION ===
if (isset($_POST['login_btn'])) {

    $phone_raw =$_POST['phone'];
    $password  = $_POST['password'];

    if (empty($phone_raw) || empty($password)) {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        // Recherche de l'utilisateur
        $query = "SELECT * FROM users WHERE phone = '$phone_raw' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Vérification du mot de passe
            if ($password === $user['password']) {

                // Connexion réussie
                $_SESSION['connecte'] = true;
                $_SESSION['id_cli']    = $user['id'];
                $_SESSION['tel']       = $user['phone'];
                $_SESSION['lien']      = $user['referral_code'];     // code parrainage
                $_SESSION['solde']     = $user['Tolal_invested'];

                $success = "Connexion réussie ! Bienvenue sur Kmer-eco";
                
                // Redirection vers le dashboard
                header("Location: acceuil.php"); // ou products.php, dashboard.php, etc.
                exit();
            } else {
                $erreur = "Mot de passe incorrect";
            }
        } else {
            $erreur = "Ce numéro n'est pas enregistré";
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connexion - Kmer-eco</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family:'Inter',sans-serif;
      background: linear-gradient(135deg, #7c1a1a, #9b1f1f);
      min-height:100vh;
      display:flex; align-items:center; justify-content:center;
      padding:20px;
    }
    .login-box {
      background:white;
      width:100%; max-width:420px;
      border-radius:20px;
      overflow:hidden;
      box-shadow:0 20px 50px rgba(0,0,0,0.4);
    }
    .header {
      background:#a81313;
      color:white;
      text-align:center;
      padding:25px;
      font-size:2rem;
      font-weight:900;
    }
    .form-container {
      padding:40px 30px;
    }
    h2 { text-align:center; color:#333; margin-bottom:10px; }
    p { text-align:center; color:#666; margin-bottom:30px; }
    input {
      width:100%;
      padding:16px;
      margin:12px 0;
      border:2px solid #ddd;
      border-radius:12px;
      font-size:1rem;
    }
    input:focus {
      outline:none;
      border-color:#d41e1e;
      box-shadow:0 0 0 4px rgba(212,30,30,0.2);
    }
    .btn {
      width:100%;
      background:#d41e1e;
      color:white;
      padding:18px;
      font-size:1.3rem;
      font-weight:900;
      border:none;
      border-radius:12px;
      cursor:pointer;
      transition:0.3s;
    }
    .btn:hover {
      background:#b71c1c;
      transform:translateY(-3px);
    }
    .msg {
      padding:15px;
      margin:20px 0;
      border-radius:10px;
      text-align:center;
      font-weight:bold;
    }
    .error { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; }
    .success { background:#e8f5e8; color:#2e7d32; border:1px solid #c8e6c9; }
    .footer {
      text-align:center;
      padding:20px;
      color:#aaa;
      font-size:0.9rem;
    }
    .footer a { color:#d41e1e; font-weight:bold; text-decoration:none; }
  </style>
</head>
<body>

  <div class="login-box">
    <div class="header">Kmer-eco</div>

    <div class="form-container">
      <h2>Connexion</h2>
      <p>Accédez à votre compte</p>

      <?php if($erreur): ?>
        <div class="msg error"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="msg success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="text" name="phone" placeholder="Numéro de téléphone" value="<?= htmlspecialchars($phone_raw ?? '') ?>" required />
        <input type="password" name="password" placeholder="Mot de passe" value="<?= htmlspecialchars($password ?? '') ?>" required minlength="8"/>
        <button type="submit" name="login_btn" class="btn">SE CONNECTER</button>
      </form>

      <div class="footer">
        Pas de compte ? <a href="rejister.php">Créer un compte</a>
      </div>
    </div>
  </div>

</body>
</html>