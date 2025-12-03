<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le mot de passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <button onclick="history.back()" style="float:left;background:none;border:none;font-size:24px;">←</button>
        <h1>Modifier le mot de passe</h1>
    </header>

    <main style="padding:20px; background:#8B1E1E; min-height:80vh;">
        <form style="background:white;color:#333;padding:30px;border-radius:16px;">
            <label>Ancien mot de passe</label><br>
            <input type="password" style="width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ccc;"><br><br>

            <label>Nouveau mot de passe</label><br>
            <input type="password" style="width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ccc;"><br><br>

            <label>Confirmer le nouveau</label><br>
            <input type="password" style="width:100%;padding:12px;margin:10px 0;border-radius:8px;border:1px solid #ccc;"><br><br>

            <button type="submit" style="background:#A02323;color:white;padding:14px;width:100%;border:none;border-radius:12px;font-size:16px;">
                Enregistrer
            </button>
        </form>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>