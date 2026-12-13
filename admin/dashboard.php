<?php
include("connection.php");

$sql = "SELECT * FROM itemInventory";
$result = $conn->query($sql);
?>
<html>
    <head>
        <title>My Dashboard</title>
    </head>
    <body>
        <h1>WELCOME TO THE DASHBOARD</h1>
        <table border="1">
            <tr>
                <th>Item Number</th>
                <th>Item Name</th>
                <th>Item Description</th>
                <th>Item Price</th>
                <th>Actions</th>
            </tr>
        
            <?php
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['itemNumber'] . "</td>";
                    echo "<td>" . $row['itemName'] . "</td>";
                    echo "<td>" . $row['itemDescription'] . "</td>";
                    echo "<td>" . $row['itemPrice'] . "</td>";
                    echo "<td>EDIT | <a href='deleteprod.php?itemNumber=".$row['itemNumber']."'>DELETE</a></td>";
                    echo "</tr>";

                }
            ?>
        </table>
        <hr>
        <h2>Add product</h2>
        <form action="addprod.php" method="post">
            <input name="itemname" type="text" />
            <input name="itemdescription" type="text" />
            <input name="itemprice" type="text" />
            <input type="submit" />
        </form>


    </body>
</html>