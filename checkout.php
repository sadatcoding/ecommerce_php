<?php
session_start();
include 'db.php';
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// Enregistrer la commande
if (isset($_POST['confirm_order'])) {
    $user_id = $_SESSION['user_id'];
    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        $result = $conn->query("SELECT * FROM products WHERE id=$product_id");
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $price = $product['price'];
            $total_item_price = $price * $quantity;
            $total_price += $total_item_price;
        }
    }
    // Insertion de la commande
    if ($conn->query("INSERT INTO orders (user_id, total_price) VALUES ($user_id, $total_price)") === TRUE) {
        echo "<p>Commande enregistrée avec succès !</p>";
    } else {
        echo "<p>Erreur lors de l'enregistrement de la commande.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="my-4">Checkout</h1>
        <form method="POST" action="checkout.php">
            <button type="submit" name="confirm_order" class="btn btn-success">Confirmer la commande</button>
        </form>
        <a href="cart.php" class="btn btn-primary mt-3">Retour au panier</a>
    </div>
</body>
</html>