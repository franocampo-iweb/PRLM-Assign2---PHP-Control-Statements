<?php
$name = 'Fran';
$costs = 3;
$nutrition = [
    'fat' => 13,
    'sugar' => 30,
    'salt' => 6.0,
];

$message = match(true) {
    $costs < 3   => "Very affordable candy!",
    $costs == 3  => "Standard price candy.",
    $costs > 3   => "Premium candy!",
    default      => "Price unknown.",
};

$nutritionList = "";
foreach ($nutrition as $key => $value) {
    $nutritionList .= ucfirst($key) . ": $value% <br>";
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Variables & Arrays</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h1>The Candy Store</h1>
        <h2>Welcome <?php echo $name; ?></h2>
        <p>The costs of your candy is $ <?php echo $costs; ?> per pack.</p>
        <p><strong><?php echo $message; ?></strong></p>
        <h2>Nutrition (per 100g)</h2>

        <p><?php echo $nutritionList; ?></p>

    </body>
        <?php include 'includes/footer.php' ?>
</html>
