<?php
echo "<h3>Conditional Statement</h3>";

$language = "my";
$name = "Aiman";

if ($language == "en") {
    echo "Hi, Good Morning " . $name;
} elseif ($language == "my") {
    echo "Hai, Selamat Pagi " . $name;
} else {
    echo "Unknown Language";
}

echo "<hr>";

echo "<h3>Voting System</h3>";

$name = "Aiman";
$warga = true;
$age = 19;

if ($warga && $age >= 18) {
    echo $name . " Eligible to vote";
} else {
    echo "Not eligible";
}

$status = ($age >= 18) ? "Eligible" : "Not Eligible";
echo "<br>";
echo "Voting Status: " . $status;

?>