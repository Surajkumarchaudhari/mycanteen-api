<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

include "db.php";

$data = $_POST;

if (!isset($data['id'])) {
    echo json_encode(["status" => "error", "message" => "ID is required"]);
    exit;
}

$id = intval($data['id']);

// First get the image name to delete the file
$query = "SELECT image FROM food_items WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$food = $result->fetch_assoc();

if ($food && $food['image']) {
    $imagePath = "uploads/" . $food['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath); // Delete image file
    }
}

// Delete from database
$sql = "DELETE FROM food_items WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Food deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete"]);
}

$stmt->close();
$conn->close();
?>