
<!DOCTYPE html>
<html>
<head>
    <title>Intro</title>
</head>
<body>

<?php
    echo "<h1>Welcome to PHP Programming!</h1>";
?>

<?php
// Display my name and favourite programming language 
echo "My name is Joseph Banda.<br>";
echo  "My favourite programming language is Python because it is beginner-friendly and easy to read.<br>";
?>

<?php
//Sum of two numbers 
$num1 = 8;
$num2 = 4;
$sum = $num1 + $num2;
echo "The sum of $num1 + $num2 is $sum";
?>

<?php
//Display todays date 
echo "<br>Today is " . date("l, F d, Y");
?>

<?php 
//Lucky number 
 $luckynum = rand(1,100);
 echo "<br>Your lucky number today is $luckynum";
?>
</body>
</html>
