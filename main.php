<?php 

session_start();
$con = mysqli_connect("localhost","root","","proba");
mysqli_set_charset($con, "utf8mb4");
$res = mysqli_query($con,"SELECT * FROM uslugi");
if($_POST)
{
    $name = $_POST["name"];
    $cena = $_POST["cena"];
    $time = $_POST["time_min"];
    $categ = $_POST["category"];

    mysqli_query($con,"INSERT INTO `uslugi`(`name`, `cena`, `time_min`, `category`) VALUES ('$name','$cena','$time','$categ')");
    header("Location: ". $_SERVER["PHP_SELF"]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <style>
        table{
            border-collapse: collapse;
        }
        td, th{
            border: 1px solid gray;
        }
    </style>
</head>
<body>
    
    <?php 
        if($_SESSION["Role"] == "Admin"):
    ?>
    <form method="POST">

        <label>Название:</label> <br>
        <input type="text" name="name"> <br> <br>
        
        <label>Цена:</label> <br>
        <input type="text" name="cena"> <br> <br>
        
        <label>Продолжительность(мин):</label> <br>
        <input type="text" name="time_min"> <br> <br>

        <label>Категория:</label> <br>
        <input type="text" name="category"> <br> <br>

        <?php if(isset($error)) echo $error; ?> <br>

        <button>Добавить</button> <br> <br>

        <a href="login.php">Выйти</a>

    </form>
     <?php endif; ?>   
    <table>
        <tr>
            <th>Id</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Продолжительность(мин)</th>
            <th>Категория</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <th><?= $row["Id"] ?></th>
            <th><?= $row["name"] ?></th>
            <th><?= $row["cena"] ?></th>
            <th><?= $row["time_min"] ?></th>
            <th><?= $row["category"] ?></th>
        </tr>
         <?php endwhile; ?>   
    </table>

</body>
</html>