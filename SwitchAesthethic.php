<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Picker</title>
</head>
<body>

    <a href="SwitchAesthethic.php?color=red">Red</a> ||
    <a href="SwitchAesthethic.php?color=blue">Blue</a> ||
    <a href="SwitchAesthethic.php?color=purple">Purple</a> ||
    <a href="SwitchAesthethic.php?color=others">Others</a>
    <hr>

    <?php
    $favColor = $_GET['color'] ?? "";

    switch ($favColor) {
        case "red":
            echo '<p style="color: red;">Your favorite color is red!</p>';
            break;

        case "blue":
            echo '<p style="color: blue;">Your favorite color is blue!</p>';
            break;

        case "purple":
            echo '<p style="color: purple;">Your favorite color is purple!</p>';
            break;

        default:
            echo '<p style="color: ;">Your favorite color is neither purple, red nor blue!</p>';
    }
    ?>
<hr>
</body>
</html>