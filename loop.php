<?php

//forloop
for ($x =0; $x <= 10; $x += 2) {
echo "Even number: $x <br>";
}
echo "<br>";

//whileloop
$i = 3;
while ($i <= 10) {
echo "The number is: $i <br>";
$i++; // IMPORTANT: Increment to avoid infinite loop!
}
echo "<br>";

//do while loop

$b = 4;
do {
echo "The number is: $b  <br>";
$b++; // Increment
} while ($b <= 10);
echo "<br>";

// Foreach loop-Array
$students = ["Zakir", "Fikri", "Faiq", "Hazim" ,"Hakim"];
foreach ($students as $name) {
echo "Student Name: $name <br>";
}
echo "<br>";

//exercise
for ($i =1; $i <= 12; $i++) {
    $total = $i * 5;
echo "$i x 5 = $total <br>";
}

?>