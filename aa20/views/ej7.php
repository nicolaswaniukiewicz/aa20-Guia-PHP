<h2>Ejercicio 7: condicional (1..3)</h2>
<?php
$valor = rand(1, 3);
if ($valor == 1) {
  $palabra = "uno";
} elseif ($valor == 2) {
  $palabra = "dos";
} else {
  $palabra = "tres";
}
echo "<p>Se generó: <strong>$valor</strong> → <strong>$palabra</strong></p>";
?>
