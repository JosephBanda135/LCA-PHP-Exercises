<?php 
$globalVar = "I am global";

function showGlobal() {
    global $globalVar; 
    echo $globalVar;
}

showGlobal(); 
?>

<?php 
function showLocal() {
    $localVar = "only exist in here";
    echo $localVar;
}

showLocal();
// echo $localVar would cause an error, $localVar only exists inside showLocal()
?>

<?php 
function countCalls() {
    static $count = 0;
    $count++;
    echo $count . "<br>";
}

countCalls(); 
countCalls(); 
countCalls(); 
?>