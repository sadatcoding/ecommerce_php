<?php
session_start();
include 'db.php';
// Vérifier si le panier est vide
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-dark text-white p-3">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h3">E-commerce PHP</h1>
            <nav>
                <a href="index.php" class="text-white me-3">Accueil</a>
                <a href="cart.php" class="text-white">Panier (<?php echo count($_SESSION['cart']); ?>)</a>
            </nav>
        </div>
    </header>
    <div class="container my-4">
        <h1 class="mb-4">Produits dans votre panier</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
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
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Général</th>
                    <th><?php echo htmlspecialchars($total_price); ?> €</th>
                </tr>
            </tfoot>
        </table>
        <a href="checkout.php" class="btn btn-success">Passer à la caisse</a>
        <a href="index.php" class="btn btn-primary ms-2">Continuer vos achats</a>
    </div>
</body>
</html>