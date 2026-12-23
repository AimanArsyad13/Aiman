<?php
$favColor = $_GET['color'];
?>

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Color Picker</title>
</head>
<body bgcolor = "<?= $favColor ?>">

<a href = "FavColor.php?color=red">Red</a> ||
<a href = "FavColor.php?color=blue">Blue</a> ||
<a href = "FavColor.php?color=purple">Purple</a> ||
<a href = "FavColor.php?color=yellow">Yellow</a>

<hr>
<?php

switch ($favColor) {
case "red":
echo "Your favorite color is red!";
$bgcolor = "red";
break; // Stops the execution
case "blue":
echo "Your favorite color is blue!";
$bgcolor = "blue";
break;
case "purple":
echo "Your favorite color is purple!";
$bgcolor = "purple";
break;
case "yellow":
echo "Your favorite color is yellow!";
$bgcolor = "yellow";
break;
default:
echo "Your favorite color is neither red nor blue nor purple nor yellow!";
}


?>
</hr>
</body>
</html>