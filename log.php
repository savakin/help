<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'salonkrasoti');
mysqli_set_charset($conn, "utf8mb4");
if($_POST){
    $log = $_POST['log'];
    $pas = $_POST['pass'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE Login = '$log' AND Password = '$pas'");
    $polz = mysqli_fetch_assoc($result);
if($polz){
    $_SESSION['log'] = $polz['Login'];
    $_SESSION['pass'] = $polz['Password'];
    $_SESSION['role'] = $polz['Role'];
    header("Location: index.php");
    exit;

}
else{
    $error = "НЕВЕРНО";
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
        <label >Логин</label><br>
        <input name="log" type="text"><br>
        <label>Пароль</label><br>
        <input name="pass" type="text"><br>
        <?php if(isset($error)) echo $error; ?>
        <button>Войти</button>
        <a href="registration.php">Зарегистрироваться</a>

    </form>
</body>

</html>