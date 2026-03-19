<?php

include "db.php";

$user_name = $_GET['user_name'];

$result = mysqli_query($conn,"
SELECT * FROM orders 
WHERE user_name='$user_name'
ORDER BY id DESC
");

$data=[];

while($row=mysqli_fetch_assoc($result)){
$data[]=$row;
}

echo json_encode($data);

?>