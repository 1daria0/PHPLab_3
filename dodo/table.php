<?php
$dayOfWeek = date('N');

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>";
echo "<th>№</th>";
echo "<th>Фамилия Имя</th>";
echo "<th>График работы</th>";
echo "</tr>";

echo "<tr>";
echo "<td>1</td>";
echo "<td>John Styles</td>";
echo "<td>";

if ($dayOfWeek == 1 || $dayOfWeek == 3 || $dayOfWeek == 5) {
    echo "8:00-12:00";
} else {
    echo "Нерабочий день";
}

echo "</td>";
echo "</tr>";

echo "<tr>";
echo "<td>2</td>";
echo "<td>Jane Doe</td>";
echo "<td>";

if ($dayOfWeek == 2 || $dayOfWeek == 4 || $dayOfWeek == 6) {
    echo "12:00-16:00";
} else {
    echo "Нерабочий день";
}

echo "</td>";
echo "</tr>";

echo "</table>";

echo "<br>Текущий день недели (1-Пн, 7-Вс): " . $dayOfWeek;
?>