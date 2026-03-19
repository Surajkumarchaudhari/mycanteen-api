<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

/* Handle OPTIONS request (CORS preflight) */
if($_SERVER['REQUEST_METHOD'] === 'OPTIONS'){
    http_response_code(200);
    exit();
}

include "db.php";

/* Read raw input */
$input = file_get_contents("php://input");

/* Decode JSON */
$data = json_decode($input, true);

/* Check if JSON received */
if(!$data){
    echo json_encode([
        "status" => "error",
        "message" => "No data received"
    ]);
    exit;
}

/* Get values */
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

/* Validate input */
if($username === '' || $password === ''){
    echo json_encode([
        "status" => "error",
        "message" => "Username or Password missing"
    ]);
    exit;
}

/* Query database */
$sql = "SELECT * FROM admin WHERE username=? AND password=?";
$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

/* Check result */
if($result->num_rows > 0){

    echo json_encode([
        "status" => "success",
        "message" => "Login successful"
    ]);

}else{

    echo json_encode([
        "status" => "error",
        "message" => "Invalid username or password"
    ]);

}

$stmt->close();
$conn->close();

?>