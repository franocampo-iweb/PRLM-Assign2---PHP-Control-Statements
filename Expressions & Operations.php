<?php
$items = 3;
$costs = 3;
$subtotal = $costs * $items;
$tax = ($subtotal / 100) * 12;
$total = $subtotal + $tax;

$message = "";
if ($subtotal > 20) {
    $message = "You get a FREE sample!";
} else {
    $message = "No free sample. Add more items!";
}
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width-device-width, initial-scale=1">
        <link rel="stylesheet" href="styles.css">
        <title>Expressions & Operations</title>
    </head>
    <body>
        <h1>Fragrance</h1>
        <h2>Shopping Cart</h2>
        <p>Items: <?= $items ?></p>
        <p>Costs Per Pack: P <?= $costs ?></p>
        <p>Subtotal: P <?= $subtotal ?></p>
        <p>Tax: P <?= $tax ?></p>
        <p>Total: P <?= $total ?></p>

        <h3><?= $message ?></h3>

        <p>Thank You For Purchasing!</p>
    </body>
        <?php include 'includes/footer.php' ?>
</html>
