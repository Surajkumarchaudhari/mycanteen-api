<?php

include "db.php";

$result = mysqli_query($conn,"
SELECT * FROM food_items 
WHERE display_on='home' OR display_on='both'
ORDER BY id DESC
");

$data=[];

while($row=mysqli_fetch_assoc($result)){
$data[]=$row;
}

echo json_encode($data);
?>