<?php
session_start();

// === 1. RÉCUPÉRER LE CODE DE PARRAINAGE DANS L'URL ===
$code_parrain = null;
$parrain_id = null;

if (isset($_GET['ref']) && !empty(trim($_GET['ref']))) {
    $code_parrain = trim($_GET['ref']);

    // On va chercher l'ID du parrain grâce à son code
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=bde;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
        $stmt->execute([$code_parrain]);
        $parrain = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($parrain) {
            $parrain_id = $parrain['id'];
            // On garde le code dans un cookie pour ne pas le perdre si la page recharge
            setcookie("ref", $code_parrain, time() + (86400 * 30), "/"); // 30 jours
        }
    } catch (Exception $e) {
        // En cas d'erreur, on continue sans parrain
    }
}





// register.php - Version MySQLi

// === CONFIGURATION BDD ===
$host = 'localhost';
$dbname = 'bde';
$username = 'root';     // Change si besoin
$password = '';         // Mets ton mot de passe MySQL ici

// Connexion MySQLi
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}
// Si l'utilisateur recharge la page sans ?ref= dans l'URL, on récupère depuis le cookie
if (!$parrain_id && isset($_COOKIE['ref']) && !empty($_COOKIE['ref'])) {
    $code_parrain = $_COOKIE['ref'];
    // $stmt = $pdo->prepare("SELECT id FROM users WHERE referral_code = ?");
    // $stmt->execute([$code_parrain]);
     $reqe = "SELECT id FROM users WHERE  referral_code = '$code_parrain'";
      $result = mysqli_query($conn, $reqe);
    $parrain = mysqli_fetch_assoc($result);
    if ($parrain) {
        $parrain_id = $parrain['id'];
    }
}

// Pour les accents et caractères spéciaux
mysqli_set_charset($conn, "utf8");

$message = "";
$type_message = ""; // success ou error

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $phone = trim($_POST['phone'] ?? '');
    $passworde = $_POST['passworde'] ?? '';

    // Nettoyage et validation
    $phone = mysqli_real_escape_string($conn, $phone);

    if (empty($phone) || empty($passworde)) {
        $message = "Veuillez remplir tous les champs.";
        $type_message = "error";
    }
    else {
        // Vérifier si le numéro existe déjà
        $check_query = "SELECT phone FROM users WHERE phone = '$phone'";
        $result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($result) > 0) {
            $message = "Ce numéro est déjà enregistré.";
            $type_message = "error";
        } else {
            $code_parrainage = genererCodeParrainage();

            // Insertion
            $insert_query = "INSERT INTO users (phone, password, referral_code, total_invested, parrain_id) 
                             VALUES ('$phone', '$passworde', '$code_parrainage', 0.00, '$parrain_id')";

            if (mysqli_query($conn, $insert_query)) {
                $message = "Inscription réussie ! Redirection...";
                $type_message = "success";
                header("Refresh: 2; url=login.php");
            } else {
                $message = "Erreur serveur. Réessayez.";
                $type_message = "error";
            }
        }
    }
}
function genererCodeParrainage($longueur = 6) {
                $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $code = '';
                for ($i = 0; $i < $longueur; $i++) {
                    $code .= $caracteres[random_int(0, strlen($caracteres) - 1)];
                }
                return $code;
            }
// Fermer la connexion à la fin (facultatif ici car fin du script)
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kmer-eco - Inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #7c1a1a, #9b1f1f); }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen">

  <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md">

    <h2 class="text-3xl font-bold text-center text-red-600 mb-8">Créer un compte Kmer-eco</h2>

    <?php if($message): ?>
      <div class="text-center p-4 mb-6 rounded-lg <?php echo $type_message == 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
        <strong><?php echo htmlspecialchars($message); ?></strong>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-6">
        <label class="block text-gray-700 font-bold mb-2">Numéro de téléphone</label>
        <input type="text" name="phone" value=""  placeholder="Ex: 690000000" required maxlength="10" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-600">
        <div class="error" id="phoneError"></div>
      </div>

      <div class="mb-8">
        <label class="block text-gray-700 font-bold mb-2">Mot de passe</label>
        <input type="password" name="passworde" required minlength="8"
               class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-600" id="password">
               <div class="error" id="passwordError"></div>
      </div>
      <div class="mb-8">
        <label class="block text-gray-700 font-bold mb-2">Confirmer le mot de passe</label>
        <input type="password" name="passwo" required minlength="8"
               class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-red-600" id="confirm">
               <div class="error" id="passwordError"></div>
      </div>
      <input type="checkbox" name="age" id="age" require> j'ai plus de 18 ans <br>
      <input type="checkbox" name="cond" id="cond" require> j'accepte des <u>conditions d'utilisations </u>et les <u>politiques de confidentialites</u><br>
      <button type="submit" 
              class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 rounded-lg text-xl transition transform hover:scale-105">
        S'INSCRIRE
      </button>
    </form>

    <p class="text-center mt-8 text-gray-600">
      Déjà inscrit ? <a href="login.php" class="text-red-600 font-bold underline">Se connecter</a>
    </p>
  </div> <script src="assets/js/main.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.1.8/js/intlTelInput.min.js"></script>
  
      <script>
         const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm');
    const strengthText = document.getElementById('strengthText');

    password.addEventListener('input', () => {
      const val = password.value;
      if (val.length < 8) {
        strengthText.textContent = "Faible : minimum 8 caractères";
        strengthText.className = "password-strength error";
      } else if (/[A-Za-z].*\d|\d.*[A-Za-z]/.test(val)) {
        strengthText.textContent = "Bon !";
        strengthText.className = "password-strength success";
      } else {
        strengthText.textContent = "Moyen – ajoutez chiffres et lettres";
        strengthText.className = "password-strength";
      }
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let valid = true;

      // Vérif téléphone
      if (!iti.isValidNumber()) {
        document.getElementById('phoneError').style.display = 'block';
        valid = false;
      } else {
        document.getElementById('phoneError').style.display = 'none';
      }

      // Vérif mots de passe identiques
      if (password.value !== confirm.value || password.value.length < 8) {
        document.getElementById('confirmError').style.display = 'block';
        valid = false;
      } else {
        document.getElementById('confirmError').style.display = 'none';
      }

      if (valid) {
        alert("Compte créé avec succès ! 🎉\nRedirection vers le tableau de bord...");
        // Ici tu mettras ton appel API réel plus tard
        // window.location.href = "dashboard.html";
      }
    });
      </script>
</body>
</html>