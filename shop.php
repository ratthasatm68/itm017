
<?php
    date_default_timezone_set('Asia/Bangkok');
    $shopName = 'ITM coffee shop';
    $now = date('d/m/Y H:i:s');

    $feature = 'อเมริกาโน่';
    $price = 60;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?= $shopName ?>
    </h1>
    <p>
        Time now ... <?= $now ?>
    </p>
    <p>
        สินค้าแนะนำ <?= $feature ?> ราคา <?= $price ?> บาท
    </p>
</body>
</html>
