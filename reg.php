<?php
 if(isset($_POST['submit']))
 {
     
     $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'database';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "INSERT INTO reg(name,email,password) values('$name','$email','$password')";

    mysqli_query($conn,$sql);
 }
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>  

    <div class="container">
        <h2>Sign Up</h2>

        <form action="#" method="post">
            
            <div class="form-group">
                <input name="name" type="name" required>
                <label for="">Name</label>
                <i class="fa-solid fa-envelope"></i>
            </div>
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

            <input id="btn" type="submit" value="Sign Up" name="submit">

            <p>Already have a account? <a href="login.php">Login
            </a></p>

        </form>
    </div>

</body>
</html>