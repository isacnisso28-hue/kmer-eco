<?php
session_start();
$status = $_GET['status'] ?? 'pending';
?>
<!DOCTYPE html>
<html><head><title>Paiement Orange Money</title></head><body>
<h2><?= $status === 'SUCCESS' ? 'Paiement réussi ! Votre compte a été crédité.' : 'Paiement annulé ou échoué.' ?></h2>
<a href="acceuil.php">Retour à l'accueil</a>
</body></html>