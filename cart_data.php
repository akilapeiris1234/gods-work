<?php

// Get the posted data
$data = json_decode(file_get_contents('php://input'), true);

// Check if 'products' data exists
if (isset($data['products']) && is_array($data['products'])) {
    
    $products = $data['products'];
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "product_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert each product into the database (example query)
    foreach ($products as $product) {
        $name = $conn->real_escape_string($product['name']);
        $price = $conn->real_escape_string($product['price']);
        $quantity = $conn->real_escape_string($product['quantity']);
        $timestamp = date('Y-m-d H:i:s');

        $sql = "INSERT INTO cart_items (product_name, price, quantity, timestamp) VALUES ('$name', '$price', '$quantity', '$timestamp')";

        if (!$conn->query($sql)) {
            echo json_encode(['success' => false, 'message' => 'Error inserting product']);
            exit;
        }
    }

    $conn->close();

    echo json_encode(['success' => true, 'message' => 'Checkout successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'No products found']);
}
?>


