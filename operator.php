<?php
echo "<h3>Operator</h3>";
echo "Arimethic Operator";
echo "<br>";

$a = 15;
$b = 4;

$x = $a + $b; // Addition = 19
echo "<br>";
echo $x;

$x = $a - $b; // Subtraction = 11
echo "<br>";
echo $x;

$x = $a / $b; // Division = 3.75
echo "<br>";
echo $x;

$x = $a * $b; // Multiplication = 60
echo "<br>";
echo $x;

$x = $a % $b; // Modulus (Reminder) = 3
echo "<br>";
echo $x;

$x = $a ** $b; // Exponentiation = 50,625
echo "<br>";
echo $x;
echo "<br>";

// Using Shorthand Assignment Operators
echo "Assignment Operator";
echo "<br>";

$x = 15; // Assigns the value 15
echo $x . "<br>";

$x += 15; // Addition assignment (x = x + 15)
echo $x . "<br>";

$x -= 15; // Subtraction assignment (x = x - 15)
echo $x . "<br>";

$x *= 15; // Multiplication assignment (x = x * 15)
echo $x . "<br>";

$x /= 15; // Division assignment (x = x / 15)
echo $x . "<br>";

$x %= 15; // Modulus assignment (x = x % 15)
echo $x . "<br>";


$age = 18;
$hasLicense = true;
// Comparison: ($age >= 18)
// Logical: &&
if ($age >= 18 && $hasLicense == true) {
echo "You are allowed to drive.";
} else {
    echo "You are not allowed to drive";
}
echo "<br>";

$language = "en";
$name = "Aiman";
if ($language == 'en') {
echo "Hi, Good Morning " .$name;
}

?>