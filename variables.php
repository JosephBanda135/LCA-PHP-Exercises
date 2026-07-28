<?php 
$name = "Joseph";
$age = 20 ;
$colour = "Green";
$hobby = "playing chess";

echo "My name is $name, I am $age years old. My favourite colour is $colour and my favourite hobby is $hobby.<br>";
?>

<?php 
$weight = 70; //kg
$height = 1.75; //metres
$bmi = $weight / ($height * $height);

if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi >= 18.5 && $bmi < 25) {
    $category = "Normal weight";
} elseif ($bmi >= 25 && $bmi < 30) {
    $category = "Overweight";
} else {
    $category = "Obese";
}

echo "Your BMI is: " . $bmi . "<br>Category: " . $category;
?>

<?php 
$myFloat = 9.87;
$myInt = intval($myFloat);

echo "<br>Float: $myFloat, Integer: $myInt <br>";
?>

<?php 
$x = 5;
echo "". gettype($x). "<br>"; 

$a = 2.9;
echo  "" .gettype($a). "<br>";

$b = "Thabo";
echo "" .gettype($b). "<br>";

$c = ["red","blue","green"];
echo  "" . gettype ($c). "<br>";
?>

