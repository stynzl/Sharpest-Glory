<?php
$uname = $_GET['uname'];
$pwd = $_GET['pwd'];


include("connection.php");

$conn = new mysqli($servername, $username, $password, $dbname);
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
        $uid = $row['uid'];
        $dbuname = $row['username'];
        $dbpwd = $row['password'];


        if($uname == $dbuname){
                if($pwd == $dbpwd){
                    header('location: dashboard.php');
                }else{
                    header('location: index.php?error=wrongpassword');
                }
        }else{ 
            header('location: index.php?error=wrongusername');
        }
}

?>



