<?php
include "includes/header.php";
$user = 'Janrei';
$greet = 'Hello ';

if ($user) {
    $greet = "Welcome ". $user;
} else {
    echo "Welcome Guest";
}

$product = 'Chunky Chenille Yarn';
$cost = 10;


for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * ($i * 4);
    $totals = [$i => $subtotal - $discount];
}

foreach ($totals as $quantity => $price) {
    
}

include "includes/footer.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h2><?= $greet;?></h2>
    <h2>Chunky Chenille Yarn Discount</h2>

    <table>
        <th>Spools</th>
        <th>Price</th>
    </table>
</body>
</html>