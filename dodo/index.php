<?php

$a = 0;
$b = 0;

echo "Начальные значения: a = $a, b = $b<br>";
echo "------------------------<br>";

for ($i = 0; $i <= 5; $i++) {
   $a += 10;
   $b += 5;
   
   echo "Шаг $i: a = $a, b = $b<br>";
}

echo "------------------------<br>";
echo "End of the loop: a = $a, b = $b";
?>