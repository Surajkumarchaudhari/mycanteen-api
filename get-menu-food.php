<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Cache-Control, Pragma, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Max-Age: 86400");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "db.php";

if (!$conn) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . mysqli_connect_error()
    ]);
    exit();
}

$sql = "SELECT * FROM food_items 
        WHERE display_on = 'menu' OR display_on = 'both'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = [
            "id" => isset($row['id']) ? $row['id'] : '',
            "name" => isset($row['name']) && $row['name'] !== '' ? $row['name'] : (isset($row['food_name']) ? $row['food_name'] : 'Item'),
            "price" => isset($row['price']) && $row['price'] !== '' ? $row['price'] : (isset($row['food_price']) ? $row['food_price'] : 0),
            "category" => isset($row['category']) && $row['category'] !== '' ? $row['category'] : 'snacks',
            "description" => isset($row['description']) && $row['description'] !== '' ? $row['description'] : 'Delicious food available',
            "image" => isset($row['image']) && $row['image'] !== '' ? $row['image'] : (isset($row['photo']) ? $row['photo'] : ''),
            "display_on" => isset($row['display_on']) && $row['display_on'] !== '' ? $row['display_on'] : 'menu'
        ];
    }

    echo json_encode([
        "status" => "success",
        "data" => $data,
        "count" => count($data)
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Query failed: " . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>