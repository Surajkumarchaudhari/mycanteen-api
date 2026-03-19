<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "db.php";

/* Get data */
$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$category = $_POST['category'];
$display_on = $_POST['display_on'];   // ✅ NEW

/* Update query */
$sql = "UPDATE food_items 
SET name='$name', 
    price='$price', 
    category='$category', 
    display_on='$display_on'   /* ✅ NEW */
WHERE id='$id'";

/* Execute */
if(mysqli_query($conn,$sql)){

    echo json_encode([
        "status"=>"success",
        "message"=>"Food updated successfully"
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>"Update failed"
    ]);

}

?>