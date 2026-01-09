<?php
 if(isset($_POST['submit']))
 {
     
    $email = $_POST['email'];
    $password = $_POST['password'];

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'database';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "INSERT INTO login(email,password) values('$email','$password')";

    mysqli_query($conn,$sql);
 }
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>  

    <div class="container">
        <h2>Login</h2>

        <form action="#" method="post">
            
            <div class="form-group">
                <input name="email" type="email" required>
                <label for="">Email</label>
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="form-group">
                <input name="password" type="password" required>
                <label for="">Password</label>
                <i class="fa-solid fa-lock"></i>
            </div>

            <p><a href="#">Forget Password</a></p>

            <input id="btn" type="submit" value="Login" name="submit">

            <p>Don't have a account? <a href="reg.php">Registration
            </a></p>

        </form>
    </div>

</body>
</html>