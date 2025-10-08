<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>isNull</title>
</head>
<body>
    <?php
    $Nama = "AURORA";
    $Nama = null;

    $isNull = is_null($Nama);
    var_dump($isNull);
    ?>
</body>
</html>