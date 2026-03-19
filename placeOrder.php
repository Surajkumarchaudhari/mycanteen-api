<?php

include "db.php";

$user_name = $_POST['user_name'];
$food_name = $_POST['food_name'];
$quantity = $_POST['quantity'];
$total_price = $_POST['total_price'];

$sql = "INSERT INTO orders(user_name,food_name,quantity,total_price)
VALUES('$user_name','$food_name','$quantity','$total_price')";

mysqli_query($conn,$sql);

echo json_encode(["status"=>"success"]);

?>