<?php

//function
function greetStudent($name) {
    echo "Hello $name, welcome to Full Stack class!<br>";
    }
    greetStudent("Aiman");
    echo "<br>";

    function calculateTotal($price, $quantity) {
        $total = $price * $quantity;
        return $total; // Sends the result back
        }
        $bill = calculateTotal(10, 5);
        echo "Your Total Bill: RM " . $bill;
        echo "<br><br>";

        //calculate bmi
    function calculateBMI($weight, $height) {
        $bmi = $weight / ($height * $height);
        return round ($bmi, 2); // Bundarkan
        }
        $bmi = calculateBMI(90.5, 1.80);
        echo "Your BMI is :  " . $bmi;
?>