<?php
$nama = "Aiman";
$umur = 19;
$berat = 90.0;
$isStudent = true;

$nama ="Aiman";



/* DFP40443: Full Stack Web Development
Activity: My First PHP Script
Name: Fareez
*/
// This line prints a message to the browser
echo "Hello World!";
# You can also include HTML tags inside echo
echo "<h1>=========full satck development class=========</h1>";
echo "<br>";
echo "<h2>Selamat Datang $nama</h2>";

echo "<hr>";



//Dislpay output
echo "<br>";
echo $umur;
echo "<br>";
echo $berat;
echo "<br>";
echo $isStudent=true;
echo "<br>";

echo "Nama: $nama"; 
echo "<br>";
// Defining constant
define("SITE_URL","https://pkt.mypolycc.edu.my");
// Using constant
echo 'Thank you for visiting - ' . SITE_URL;

// 1. Defining constant (Fixed Value)
define("TAX_RATE", 0.067); // 6% tax sales

// 2. Declaring variable (can change)
$itemName = "Keyboard";
$price = 2500;

// 3 calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;

//4. output
echo  "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price > "<br>";
echo "Total with Tax: RM " . $totalPrice;

?>