<?php
$fahrenheit = 98.6;

// Fórmula: C = (F - 32) * 5 / 9
$celsius = ($fahrenheit - 32) * 5 / 9;

echo "Temperatura em Fahrenheit: $fahrenheit °F\n";
echo "Temperatura em Celsius: " . number_format($celsius, 2, ',', '.') . " °C\n";
?>