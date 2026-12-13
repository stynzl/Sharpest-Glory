<?php
include('connection.php');

$itemNumber = $_GET["itemNumber"];

$sql = "DELETE FROM iteminventory WHERE itemNumber=$itemNumber";

if ($conn->query($sql) === TRUE) {
  header('location: dashboard.php');
}

?>