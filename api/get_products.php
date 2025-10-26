<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../db.php';

// collecting parameters 
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'created_at';
$sort_order = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'DESC';
$product_per_page = 8;
$page = (int)($_GET['page'] ?? 1);
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$category_id = ($_GET['category'] ?? 'all');


// sorting safety
$allowed_sort_columns = ['created_at', 'name', 'price'];
$allowed_sort_order = ['ASC', 'DESC'];

if(!in_array($sort_by, $allowed_sort_columns)) {
    $sort_by = 'created_at';
}
if(!in_array($sort_order, $allowed_sort_order)) {
    $sort_order = 'DESC';
}

// preparing sql conditions for search and category
$sql_where = "";
$params = [];
$types = '';
$conditions = [];

// add a search condition
if (!empty($search_term)) {
    $conditions[] = "(name LIKE ? OR description LIKE ?)";
    $like_term = "%" . $search_term . "%";
    $params[] = $like_term;
    $params[] = $like_term;
    $types .= 'ss';
}

// add a category condition 
if ($category_id !== 'all' && is_numeric($category_id)) {
    $conditions[] = "category_id = ?";
    $params[] = (int)$category_id;
    $types .= 'i';
}

//combine conditions if any exist
if (!empty($conditions)) {
    $sql_where = " WHERE " . implode(' AND ', $conditions);
}

// request for count, already with search
$count_sql = "SELECT COUNT(id) as total FROM products" . $sql_where;
$stmt_count = $connect_db->prepare($count_sql);
if (!empty($types)) {
    $stmt_count->bind_param($types, ...$params);
}
$stmt_count->execute();
$total_products = $stmt_count->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_products / $product_per_page);

// request for selection of products, with search, sorting and pagination
$offset = ($page - 1) * $product_per_page;
$sql = "SELECT * FROM products" . $sql_where . " ORDER BY $sort_by $sort_order LIMIT ? OFFSET ?";

$select_params = $params;
$select_types = $types;

// add parameters for pagination, limit and offset
$select_params[] = $product_per_page;
$select_params[] = $offset;
$select_types .= 'ii';

// exucute the main query with safety parameters
$stmt = $connect_db->prepare($sql);

if (!empty($select_types)) {
    $stmt->bind_param($select_types, ...$select_params);
}
$stmt->execute();
$result = $stmt->get_result();

// collect result of request in array
$products = [];
while ($product = $result->fetch_assoc()) {
    $products[] = $product;
}

// response - json
header('Content-Type: application/json');

// send response to client 
echo json_encode([
    'products' => $products,
    'totalPages' => $total_pages,
    'currentPage' => $page
]);