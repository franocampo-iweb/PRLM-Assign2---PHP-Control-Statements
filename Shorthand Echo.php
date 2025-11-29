<?php
$name = 'Fran';
$costs = 3;
$favorites = ['Chocolate', 'Toffee', 'Fudge'];

$selectedCandy = $favorites[2];

$message = "";

switch ($selectedCandy) {
    case 'Chocolate':
        $message = "Chocolate is rich and delicious!";
        break;

    case 'Toffee':
        $message = "Toffee is sweet and chewy!";
        break;

    case 'Fudge':
        $message = "Fudge is smooth and creamy!";
        break;

    default:
        $message = "That candy is not in our list.";
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Shorthand Echo</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h1>The Candy Store</h1>
        <h2>Welcome <?= $name ?></h2>

        <p>Your favorite type of candy is: <?= $selectedCandy ?>.</p>
        <p><?= $message ?></p>

        <p>The cost of your candy is $ <?= $costs ?> per pack.</p>
    </body>
        <?php include 'includes/footer.php' ?>
</html>
