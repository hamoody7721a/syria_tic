<?php
// includes/get-product.php
include 'config.php';

header('Content-Type: application/json');

$product_id = $_GET['id'] ?? 0;
$product = getProduct($product_id);

if ($product) {
    echo json_encode($product);
} else {
    echo json_encode(['error' => 'Product not found']);
}

?>
