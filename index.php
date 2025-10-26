<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

$categories_result = $connect_db->query("SELECT * FROM categories ORDER BY name ASC");

require_once 'templates/header.php';

?>

<h1>Product catalog</h1>

<div class="controls">
    <div class="search_inner">
        <label for="search-input">Search:</label>
        <input type="text" id="search-input" placeholder="Name or description...">
    </div>

    <div class="sort-category_iner">
        <label for="category-filter">Category:</label>
        <select name="category-filter" id="category-filter">
            <option value="all">All categories</option>
            <?php if ($categories_result && $categories_result->num_rows > 0) {
                while ($category = $categories_result->fetch_assoc()) { ?>
                    <option value="<?php echo $category['id'] ?>">
                        <?php echo htmlspecialchars($category['name']) ?>
                    </option>
                <?php }
            } ?>
        </select>
    </div>

    <div class="sort_by_order_container">
        <div class="sort-by_inner">
            <label for="sort-by">Sort by:</label>
            <select name="sort-by" id="sort-by">
                <option value="created_at">Date</option>
                <option value="price">Price</option>
                <option value="name">ABC</option>
            </select>
        </div>

        <div class="sort-order_inner">
            <label for="sort-order">Order:</label>
            <select name="sort-order" id="sort-order">
                <option value="DESC">DESC</option>
                <option value="ASC">ASC</option>
            </select>
        </div>
    </div>
</div>

<div id="product_grid" class="product_grid"></div>

<nav id="pagination_container"></nav>

<div id="loader" ...>...</div>

<?php
require_once 'templates/footer.php';