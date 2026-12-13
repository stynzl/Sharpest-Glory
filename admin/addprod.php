<?php
include('connection.php');

$itemname = $_POST['itemname'];
$itemdescription = $_POST['itemdescription'];
$itemprice = $_POST['itemprice'];

$sql = "INSERT INTO iteminventory (itemName, itemDescription, itemPrice)
VALUES ('$itemname', '$itemdescription', '$itemprice')";

if ($conn->query($sql) === TRUE) {
  header('location: dashboard.php');
}

?>