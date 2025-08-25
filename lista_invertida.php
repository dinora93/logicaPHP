<?php
echo "=== LISTA INVERTIDA ===\n";

$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
echo "Array original: " . implode(', ', $numeros) . "\n";


$longitud = count($numeros);
$arrayInvertido = [];

for ($i = $longitud - 1; $i >= 0; $i--) {
    $arrayInvertido[] = $numeros[$i];
}


$arrayInvertido2 = array_reverse($numeros);
echo "Con array_reverse(): " . implode(', ', $arrayInvertido2) . "\n";
?>