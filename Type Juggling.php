<?php
$name = "Fran";
$item1 = "3";
$item2 = 2;
$costs = $item1 + $item2;

$count = 1;
$packs = "";

while ($count <= 5) {
    $packs .= "Candy Pack $count<br>";
    $count++;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width-device-width, initial-scale=1">
        <title>Type Juggling</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h1>The Candy Store</h1>

        <h2>Welcome <?php echo $name; ?></h2>

        <p>The cost of your candy is $ <?php echo $costs; ?> per pack.</p>

        <h3>Available Packs:</h3>
        <p><?php echo $packs; ?></p>
    </body>
        <?php include 'includes/footer.php' ?>
</html>
