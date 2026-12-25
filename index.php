<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'salonkrasoti');
mysqli_set_charset($conn, "utf8mb4");
    $res = mysqli_query($conn, "SELECT * FROM uslugi");
if($_POST){
    $naz = $_POST['naz'];
    $kat = $_POST['kat'];
    $stoi = $_POST['stoim'];
    $prod = $_POST['prodol'];

    mysqli_query($conn, "INSERT INTO `uslugi`(`Nazvanie`, `Kategory`, `Stoimost_rub`, `Prodoljitelnost_min`) VALUES ('$naz','$kat','$stoi','$prod');");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги</title>
</head>
<style>
    table{
        border-collapse: collapse;
    }
    th,td{
        border: 1px solid gray;
        padding: 6px 12px;
    }
</style>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Стоимость</th>
            <th>Продолжительность</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= $row['ID_Uslugi'] ?></td>
            <td><?= $row['Nazvanie'] ?></td>
            <td><?= $row['Kategory'] ?></td>
            <td><?= $row['Stoimost_rub'] ?></td>
            <td><?= $row['Prodoljitelnost_min'] ?></td>
        </tr>
<?php endwhile; ?>
    </table>
    
    <?php 
    $result = mysqli_query($conn, "SELECT * FROM user");
    $polz = mysqli_fetch_assoc($result);
    if($polz && $_SESSION['role'] == 'Админ'): ?>
        <form method="POST">
        <label for="naz">Название</label><br>
        <input name="naz" type="text"><br>
        <label for="kat">Категория</label><br>
        <input name="kat" type="text"><br>
        <label for="stoim">Стоимость</label><br>
        <input name="stoim" type="text"><br>
        <label for="prodol">Продолжительность</label><br>
        <input name="prodol" type="text"><br>
        <button>Добавить</button>
    </form>
    <?php endif; ?>
    
</body>

</html>