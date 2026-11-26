<?php
include "includes/header.php";

$username = 'Janrei';
$pagbati = 'Hello '.$username;

$offer = [
    "Chunky Chenille Yarn", 5, 10, 7, 
];
$reg_price = 5 * 10;
$offer_price = 5 * 7;
$saving = $offer_price - $reg_price;

include "includes/footer.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yarn Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <h1>All Yarn Store</h1>
    <p><?= $pagbati;?></p>
    <div>
        <p>Save<br> PHP<?= $saving;?></p>
    </div>
    <p>Buy 5 Spools of Chunky Chenille Yarn for PHP <?= $offer_price;?><br> (Usual price is PHP <?= $reg_price;?>) </p>
</body>
</html>