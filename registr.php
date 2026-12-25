<?php 

session_start();
$con = mysqli_connect("localhost","root","","proba");
mysqli_set_charset($con, "utf8mb4");

if($_POST)
{
    $log = $_POST["Login"];
    $pas = $_POST["Password"];
    $email = $_POST["Email"];

    mysqli_query($con,"INSERT INTO `user`( `Login`, `Password`, `Email`) VALUES ('$log','$pas','$email')");
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    
    <form method="POST">
        <h2>Зарегистрироваться</h2>

        <label>Логин:</label> <br>
        <input type="text" name="Login"> <br> <br>
        
        <label>Пароль:</label> <br>
        <input type="text" name="Password"> <br> <br>
        
        <label>Email:</label> <br>
        <input type="text" name="Email"> <br> <br>

        <?php if(isset($error)) echo $error; ?> <br>

        <button>Зарегистрироваться</button> <br> <br>

        <a href="login.php">Авторизоваться</a>

    </form>

</body>
</html>