<?php

header("Access-Control-Allow-Origin: *");

include "db.php";

$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$description = $_POST['description'];
$display_on = $_POST['display_on'];

/* IMAGE */
$imageName = $_FILES['image']['name'];
$tempName = $_FILES['image']['tmp_name'];

/* UNIQUE NAME (🔥 important) */
$imageName = time() . "_" . $imageName;

$uploadPath = "uploads/".$imageName;

/* DEBUG CHECK */
if(move_uploaded_file($tempName,$uploadPath)){

$sql = "INSERT INTO food_items(name,price,category,image,description,display_on)
VALUES('$name','$price','$category','$imageName','$description','$display_on')";

if(mysqli_query($conn,$sql)){

echo json_encode([
"status"=>"success",
"message"=>"Food added successfully"
]);

}else{

echo json_encode([
"status"=>"error",
"message"=>"DB error"
]);

}

}else{

echo json_encode([
"status"=>"error",
"message"=>"Image upload failed"
]);

}
?>