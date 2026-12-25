<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'salonkrasoti');
mysqli_set_charset($conn, "utf8mb4");
if($_POST){
    $log = $_POST['log'];
    $pas = $_POST['pass'];
    $FIO = $_POST['FIO'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE Login = '$log'");
    $polz = mysqli_fetch_assoc($result);
if($polz){
    $error = "Такой логин уже существует";
}
else{
    mysqli_query($conn, "INSERT INTO `user` (`FIO`, `Login`, `Password`) VALUES ('$FIO', '$log', '$pas');");
    header("Location: log.php");
    exit;
}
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
        <label for="FI">ФИО</label><br>
        <input name="FIO" type="text"><br>
        <label for="login">Логин</label><br>
        <input name="log" type="text"><br>
        <label for="password">Пароль</label><br>
        <input name="pass" type="text"><br>
        <?php if(isset($error)) echo $error; ?>
        <button>Зарегистрироваться</button>
        <a href="log.php">Войти</a>

    </form>
</body>

</html>