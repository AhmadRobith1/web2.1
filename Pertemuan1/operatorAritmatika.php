<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $result = 10 + 10;
    var_dump($result);
    echo "<br>";
    $result = 10 % 3;
    var_dump($result);
    
    echo "<br>";
    echo "<br>";
    echo "<br>";
    
// Operator Perbandingan
    var_dump("10" == 10);
    echo "<br>";
    var_dump("10" === 10);
    echo "<br>";
    var_dump("10" > 9);
    echo "<br>";
    var_dump("10" >= 10);
    
    echo "<br>";
    echo "<br>";
    echo "<br>";
    
    
    // operator Logika
    var_dump(true && true);
    echo "<br>";
    var_dump(true && false);
    echo "<br>";
    var_dump(true || true);
    echo "<br>";
    var_dump(true xor true);
    echo "<br>";
    var_dump(!true);
    
    ?>
</body>
</html>