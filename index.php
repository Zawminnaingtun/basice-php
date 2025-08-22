<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello</h1>
    <p>
    <?php 
    $name = "Zaw Zaw";
    echo $name;
    ?>
    </p>
    <p>
        Today is
        <?php
        echo date("Y-m-d H:i:s");
        // echo date("l , F js Y");
        ?>
    </p>
</body>
</html>