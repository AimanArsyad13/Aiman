<?php

// Candidate details
$name = "Minah";
echo "Name: Minah";
echo "<br>";

$citizenship = "Malaysian";
echo "Citizenship: Malaysian";
echo "<br>";

$age = 19;
echo "Age: 19";
echo"<br>";

// Check if both conditions are met
if ($citizenship == "Malaysian" && $age >= 18) {
    echo "Eligible to vote";
} else {
    echo "Not eligible";
}

?>