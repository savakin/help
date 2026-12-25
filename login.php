<?php 
session_start();
$con = mysqli_connect("localhost","root","","proba");
mysqli_set_charset($con, "utf8mb4");

if($_POST)
{
    $log = $_POST["Login"];
    $pas = $_POST["Password"];

    $result = mysqli_query($con,"SELECT * FROM user WHERE Login = '$log' AND Password = '$pas'");
    $polz = mysqli_fetch_assoc($result); 

    if($polz){
        $_SESSION["Login"] = $polz["Login"];
        $_SESSION["Password"] = $polz["Password"];
        $_SESSION["Role"] = $polz["Role"];
        header("Location: main.php");
    }
    else{
        $error = "Неверный логин или пароль";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
</head>
<body>
    
    <form method="POST">
        <h2>Авторизация</h2>

        <label>Логин:</label> <br>
        <input type="text" name="Login"> <br> <br>
        
        <label>Пароль:</label> <br>
        <input type="text" name="Password"> <br> <br>
        
        <?php if(isset($error)) echo $error; ?> <br>

        <button>Войти</button> <br> <br>

        <a href="registr.php">Зарегистрироваться</a>

    </form>

</body>
</html>