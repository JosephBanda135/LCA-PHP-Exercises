<?php
function printGreeting($name) {
    echo "Hello, " . $name . "! Welcome. <br>";
}

printGreeting("Joseph");
?>

<?php 
function multiply($a, $b) {
    return $a * $b;

}

echo "4 x 5 = " . multiply(4, 5) . "<br>";
?>

<?php 
function arrayLooper($array) {
    foreach ($array as $item) {
        echo $item . "<br>";
    }
}
$fruits = ["Apple", "Banana", "Mango", "Orange"];
arrayLooper($fruits);

?>

<?php
function calculateDiscount($amount) {
    if ($amount > 1000) {
        $discountPercent = 0.10;
    } elseif ($amount >= 500 && $amount <= 999) {
        $discountPercent = 0.05;
    } elseif ($amount >= 250 && $amount <= 499) {
        $discountPercent = 0.02;
    } else {
        $discountPercent = 0;
    }

    return $discountPercent;
}

$amount = 750;
$discountRate = calculateDiscount($amount);
$discountValue = $amount * $discountRate;
$finalAmount = $amount - $discountValue;

echo "Discount: " . ($discountRate * 100) . "%<br>";
echo "Final amount: R" . $finalAmount;
?>