<h2>Ejercicio 4: número aleatorio</h2>
<?php
$num = rand(1, 100);            // entero aleatorio 1..100
echo "<p>Valor generado: <strong>$num</strong></p>";
echo ($num <= 50)
  ? "<p>El número es <strong>menor o igual a 50</strong>.</p>"
  : "<p>El número es <strong>mayor a 50</strong>.</p>";
?>
