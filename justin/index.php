<?php
    $number1 = 11;
    $number2 = 20;
    $number3 = 30;
    $number4 = 40;

    $addition = $number1 + $number2;
    $subtraction = $number3 - $number2;
    $multiplication = $number1 * $number4;
    $division = $number4 / $number2;

    $total = $addition + $subtraction + $multiplication + $division;
    $average = $total / 4;

    echo "The sum of $number1 and $number2 is: $addition <br>";
    echo "The difference between $number3 and $number2 is: $subtraction <br>";
    echo "The product of $number1 and $number4 is: $multiplication<br>";
    echo "The division of $number4 by $number2 is: $division<br>";
    echo "The total of all results is: $total<br>";
    echo "The average of all results is: $average<br>";

?>
