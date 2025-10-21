<h2>Ejercicio 8: tabla del 2</h2>

<h3>for</h3>
<?php
for ($i = 1; $i <= 10; $i++) {
  echo "<div>2 × $i = " . (2 * $i) . "</div>";
}
?>

<h3>while</h3>
<?php
$i = 1;
while ($i <= 10) {
  echo "<div>2 × $i = " . (2 * $i) . "</div>";
  $i++;
}
?>

<h3>do/while</h3>
<?php
$i = 1;
do {
  echo "<div>2 × $i = " . (2 * $i) . "</div>";
  $i++;
} while ($i <= 10);
?>
