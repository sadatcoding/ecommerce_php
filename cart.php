<?php
session_start();
include 'db.php';
// ajouter un produit au panier
if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = ['product_id' => $product_id, 'quantity' => $quantity];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="my-4">Votre Panier</h1>
        <?php
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            echo '<table class="table table-bordered">';
            echo '<thead><tr><th>Produit</th><th>Quantité</th><th>Prix Unitaire</th><th>Total</th></tr></thead>';
            echo '<tbody>';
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
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($product['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($quantity) . '</td>';
                    echo '<td>' . htmlspecialchars($price) . ' €</td>';
                    echo '<td>' . htmlspecialchars($total_item_price) . ' €</td>';
                    echo '</tr>';
                }
            }
            echo '</tbody>';
            echo '<tfoot><tr><th colspan="3">Total Général</th><th>' . htmlspecialchars($total_price) . ' €</th></tr></tfoot>';
            echo '</table>';
        } else {
            echo '<p>Votre panier est vide.</p>';
        }
        ?>
        <a href="index.php" class="btn btn-primary">Continuer vos achats</a>
    </div>