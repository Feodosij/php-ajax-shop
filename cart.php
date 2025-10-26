<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';
require_once 'templates/header.php';

$cart_items = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);

    $ids_string = implode(',', $product_ids);

    $sql = "SELECT * FROM products WHERE id in ($ids_string)";

    $result = $connect_db->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            $product['quantity'] = $_SESSION['cart'][$product['id']]['quantity'];

            $cart_items[] = $product;

            $total_price += $product['price'] * $product['quantity'];
        }
    }
}
?>

<h1>Your cart</h1>

<?php if (empty($cart_items)) { ?>
    <p>The cart is empty <a href="index.php">Continue shopping!</a></p>
<?php } else { ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart_items as $item) { ?>
                <tr id="cart-item-<?php echo $item['id'] ?>">
                    <td><?php echo htmlspecialchars($item['name']) ?></td>
                    <td><?php echo $item['price'] ?></td>
                    <td><?php echo $item['quantity'] ?></td>
                    <td><?php echo $item['price'] * $item['quantity'] ?></td>
                    <td>
                        <button class="remove-from-cart-btn" data-product-id=<?php echo $item['id'] ?>>
                            remove
                        </button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="cart-total">
        <h3>Total amount: $<span id="total-price"><?php echo $total_price ?></span></h3>
        <button id="clear-cart-btn">Clear cart</button>
    </div>

<?php } ?>

<script src="assets/js/cart.js"></script>

<?php require_once 'templates/footer.php';
