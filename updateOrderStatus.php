<?php

include "db.php";

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query($conn,"
UPDATE orders SET status='$status' WHERE id='$id'
");

echo json_encode(["status"=>"success"]);

?>