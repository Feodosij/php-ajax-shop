<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';
require_once 'templates/header.php';

$product_id = (int)($_GET['id'] ?? 0);

$product = null;

if ($product_id > 0) {

    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?";
            
    $stmt = $connect_db->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}
?>

<div class="product-page-container">
    <?php if ($product) { ?>
        <h1><?php echo htmlspecialchars($product['name']) ?></h1>
        <div class="product-details">
            <div class="product-image">
                <img src="assets/img/<?php echo htmlspecialchars($product['image'] ?? 'no-image.jpg') ?>" alt="<?php echo htmlspecialchars($product['name']) ?>"> 
            </div>

            <div class="product-info">
                <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name'] ?? 'Not specified') ?></p>
                <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2) ?></p>
                
                <h2>Description:</h2>
                <p><?php echo nl2br(htmlspecialchars($product['description'] ?? 'Description missing.')) ?></p>
                
                <button class="add-to-cart-btn" data-product-id="<?php echo $product['id'] ?>">
                    Add to cart
                </button>
            </div>
        </div>
    <?php } else { ?>
        <h1>Product not found</h1>
        <p>Unfortunately, there is no product with this ID.</p>
        <a href="index.php">Return to the catalog</a>
    <?php } ?>
</div>


<?php
require_once 'templates/footer.php';