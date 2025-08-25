<?php

echo "=== SUMA DE NÚMEROS PARES ===\n";

$numeros = [2, 7, 15, 8, 12, 3, 20, 6, 9, 11];
echo "Array: " . implode(', ', $numeros) . "\n";


$suma = 0;

foreach ($numeros as $numero) {
    if ($numero % 2 == 0) {
        $suma += $numero;
        echo "Número par encontrado: $numero (Suma parcial: $suma)\n";
    }
}

echo "La suma total de números pares es: $suma\n";


$pares = [];
foreach ($numeros as $numero) {
    if ($numero % 2 == 0) {
        $pares[] = $numero;
    }
}

echo "Números pares: " . implode(', ', $pares) . "\n";
?>