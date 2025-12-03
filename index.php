<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kmer-eco - Recyclage de plastique & Cash</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-bg {
            background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('img/tri-bouteilles.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Hero Section -->
    <section class="hero-bg h-screen flex items-center justify-center text-white relative">

        <!-- Logo fixe en haut à gauche -->
        <div class="absolute top-4 left-4 md:top-8 md:left-8 z-50">
            <img src="img/logo.jfif" alt="Kmer-eco" class="w-20 h-20 md:w-28 md:h-28 drop-shadow-2xl">
        </div>

        <div class="text-center px-6 max-w-4xl mx-auto z-10">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 drop-shadow-2xl">
                Recyclez. Tranformez. Gagnez.
            </h1>
            <p class="text-2xl md:text-3xl mb-10 drop-shadow-lg">
                Actif au cameroun depuis 2018, Kmer-eco vous presente son site d'investissement
            </p>
            <div class="space-x-4">
                <a href="login.php" class="bg-red-600 hover:bg-red-700 text-white text-xl font-bold py-4 px-10 rounded-lg shadow-lg transition">
                    Se connecter
                </a>
                <br><br><br>
                <a href="rejister.php" class="bg-white text-red-600 hover:bg-gray-100 text-xl font-bold py-4 px-10 rounded-lg shadow-lg transition" >
                    S'inscrire
                </a>
            </div>
        </div>
    </section>

    <!-- Photo partenaires -->
    <section class="py-20 bg-gray-100">
        <div class="max-w-6xl mx-auto text-center px-6">
            <h2 class="text-4xl font-bold mb-10">Ils nous font confiance</h2>
            <img src="img/partenaires-officiel.jpg" alt="Partenaires Kmer-eco" class="rounded-xl shadow-2xl mx-auto max-w-full h-auto">
            <p class="text-xl mt-8 text-gray-600">
                Ministères, ONG internationales, entreprises locales… ensemble pour un Cameroun sans plastique.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-6xl mx-auto text-center px-6">
            <img src="img/logo-Kmer-eco-red.JPG" alt="Kmer-eco" class="h-16 mx-auto mb-4">
            <p>© 2025 Kmer-eco - Tous droits réservés</p>
            <p class="mt-2">Contact : contact@Kmer-eco.cm | +237 688 658 325</p>
        </div>
    </footer>
</body>
</html>