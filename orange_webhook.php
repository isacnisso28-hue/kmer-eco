<?php
// orange_webhook.php
$pdo = new PDO("mysql:host=localhost;dbname=bde;charset=utf8", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$input = json_decode(file_get_contents('php://input'), true);

if ($input['status'] === 'SUCCESS') {
    $order_id = $input['order_id'];
    $montant = $input['amount'];
    $tx_id = $input['tx_id'] ?? $input['notif_token'];

    // Crédite le solde de l’utilisateur
    $stmt = $pdo->prepare("SELECT user_id, montant FROM depots WHERE order_id = ? AND status = 'pending'");
    $stmt->execute([$order_id]);
    $depot = $stmt->fetch();

    if ($depot) {
        $pdo->prepare("UPDATE users SET solde = solde + ? WHERE id = ?")->execute([$depot['montant'], $depot['user_id']]);
        $pdo->prepare("UPDATE depots SET status = 'success', transaction_id = ?, updated_at = NOW() WHERE order_id = ?")
            ->execute([$tx_id, $order_id]);
    }
}

http_response_code(200);
echo "OK";