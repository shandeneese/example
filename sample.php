<?php 
$a = 10;
$b = 20;
$c = 30;
$d = 40;

$add = $a + $b;
$sub = $c - $b;
$mult = $a * $d;
$div = $d / $b;

$total = $add + $sub + $mult + $div;
$average = $total / 4;

echo "Addition of 10 and 20 is: $add";
echo "<br>Subtraction of 30 and 20 is: $sub";
echo "<br>Multipliaction of 10 and 40 is: $mult";
echo "<br>Division of 40 and 20 is: $div";
echo "<br>Total of all operations is: $total";
echo "<br>Average of all result is: $average";

?>
