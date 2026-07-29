<?php 
for ($i = 0; $i <= 10; $i++) {
    echo "i is equal to " . $i . "<br>";
}
?>

<?php 
$cities = ["Cape Town", "Johannesburg", "Durban", "Pretoria", "Bloemfontein"];

foreach ($cities as $city) {
    echo $city . "<br>";
}
?>

<?php 
$count = 10;

while ($count >= 0) {
    echo "Countdown is equal to: " . $count . "<br>";
    $count--;
}
?>

<?php 
$counter = 6;

do {
    echo "Counter is equal to: " . $counter . "<br>";
    $counter++;
} while ($counter <= 5);

// Even though the condition ($counter <= 5) is false from the start,
// this loop still runs once because do-while checks the condition
?>