<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil - E-commerce PHP</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-dark text-white p-3">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h3">E-commerce PHP</h1>
            <nav>
                <a href="index.php" class="text-white me-3">Accueil</a>
                <a href="cart.php" class="text-white">Panier (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
            </nav>
        </div>
    </header>
    <div class="container my-4">
        <div class="row">
            <?php
            $result = $conn->query("SELECT * FROM products");
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    echo '<div class="col-md-4 mb-4">';
                    echo '<div class="card h-100">';
                    echo '<img src="' . htmlspecialchars($product['image']) . '" class="card-img-top" alt="' . htmlspecialchars($product['name']) . '">';
                    echo '<div class="card-body d-flex flex-column">';
                    echo '<h5 class="card-title">' . htmlspecialchars($product['name']) . '</h5>';
                    echo '<p class="card-text">' . htmlspecialchars($product['description']) . '</p>';
                    echo '<p class="card-text fw-bold">' . htmlspecialchars($product['price']) . ' €</p>';
                    echo '<form method="POST" action="cart.php" class="mt-auto">';
                    echo '<input type="hidden" name="product_id" value="' . htmlspecialchars($product['id']) . '">';
                    echo '<div class="mb-3">';
                    echo '<label for="quantity_' . htmlspecialchars($product['id']) . '" class="form-label">Quantité:</label>';
                    echo '<input type="number" id="quantity_' . htmlspecialchars($product['id']) . '" name="quantity" value="1" min="1" class="form-control">';
                    echo '</div>';
                    echo '<button type="submit" class="btn btn-primary w-100">Ajouter au panier</button>';
                    echo '</form>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p>Aucun produit disponible.</p>';
            }
            ?>
        </div>
        <a href="checkout.php" class="btn btn-success mt-3">Passer commande</a>
    </div>
</body>
</html>