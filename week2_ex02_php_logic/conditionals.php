<?php
$budget = 5000;
$groceries = 2800;
$transport = 800;
$entertainment = 450;

$balance = $budget - $groceries - $transport - $entertainment;

echo "My remaining balance is R" . $balance. "<br>";

?>

<?php 
$age = 20;

if ($age < 12) {
   $category = "Child";
} elseif ($age >= 12 && $age <= 17 ) {
    $category = "Teen";
} elseif ( $age >= 18 && $age <= 64) {
    $category = "Adult";
}else {
    $category = "Senior";
}

echo "Age category is ". $category . "<br>";
?>

<?php 
$principal = 10000;
$rate = 0.05;   // 5% as a decimal
$time = 3;

$interest = $principal * $rate * $time;
$total = $principal + $interest;

echo "Interest: R" . $interest . "<br>Total amount: R" . $total . "<br>";
?>

<?php 
$voterAge = 16;
$isRegistered = true; 

if ($voterAge >= 18 && $voterAge <= 35 && $isRegistered) {
    echo "You are eligible to vote.";
} else {
    echo "You are not eligible to vote.";
}
?>