<html>
    <head>
        <title>My Login Page</title>
    </head>
    <body>
        
        <div>
            <form action="login.php" method="get">
                <label>Login Form</label>
                <br>
                <input name="uname" placeholder="USERNAME" type="text"/>
                <input name="pwd" placeholder="PASSWORD" type="password"/>
                <input type="submit"/>
            </form>
        </div>
        <br>

        <?php
        if (!empty($_GET['error'])) {
            echo "Wrong Username or password";
        }

        ?>

    </body>
</html>