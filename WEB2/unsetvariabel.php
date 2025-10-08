<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>unset variable</title>
</head>
<body>
    <?php
    $Nama="AURORA";
    unset($Nama);
    var_dump(isset($Nama));
    ?>
</body>
</html>