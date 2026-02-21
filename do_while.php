<?php

$a = 0;
$b = 0;
$i = 0;

echo "Начальные значения: a = $a, b = $b<br>";
echo "------------------------<br>";

do {
   $a += 10;
   $b += 5;
   
   echo "Шаг $i: a = $a, b = $b<br>";
   
   $i++;
} while ($i <= 5);

echo "------------------------<br>";
echo "End of the loop: a = $a, b = $b";
?>