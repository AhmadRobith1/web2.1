<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $nama = "Ahmad Robith";
    $kampus = "Stmik";

    echo"Nama Saya : ";
    echo $nama;
    echo"<br>";
    echo"Kuliah di : ";
    echo $kampus;
    echo"<br>";
    $nama = null;
    $nama = "Andi";

    echo"Nama ".$nama."<br> Kampus saya di ".$kampus;
    ?>
</body>
</html>