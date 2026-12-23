<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
</head>
<body>

    <h3>Select an Item:</h3>
    <a href="?drinks=Coffee">Coffee</a> ||
    <a href="?drinks=Tea">Tea</a> ||
    <a href="?drinks=Cappuccino">Cappuccino</a> ||
    <a href="?drinks=Orange">Orange</a>
    <hr>

    <?php
    $drinks = $_GET['drinks'] ?? "";
    $price = 0;

    switch ($drinks) {
        case "Coffee":
            $price = 1.00;
            break;

        case "Tea":
            $price = 0.80;
            break;

        case "Cappuccino":
            $price = 5.00;
            break;

        case "Orange":
            $price = 2.50;
            break;

        default:
            $drinks = "None selected";
            $price = 0;
    }

    // Calculate total for 15 items
    $total = $price * 15;

    // 1. Display the name of the item
    echo "Drinks: " . $drinks . "<br>";

    // 2. Display the price of the item (formatted to 2 decimal places)
    echo "Drinks Price: MYR " . number_format($price, 2) . "<br>";

    // 3. Display (item prices x 15)
    echo "Total (x 15): MYR " . number_format($total, 2);
    ?>

</body>
</html>