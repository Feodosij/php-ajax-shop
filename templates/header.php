<?php require_once __DIR__ . '/../db.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>enima</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">EnimaShop</a>
                <a href="cart.php" class="cart-icon">
                    Cart (<span id="cart-count"><?php echo count($_SESSION['cart'] ?? []) ?></span>)
                </a>
            </nav>
        </div>
    </header>
    <main class="main_content">
        <div class="container">