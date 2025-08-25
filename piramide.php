<?php
echo "=== PIRÁMIDE DE ASTERISCOS ===\n";

$filas = 5;
echo "Pirámide de $filas filas:\n\n";


for ($i = 1; $i <= $filas; $i++) {
    // Imprime espacios en blanco
    for ($j = 1; $j <= $filas - $i; $j++) {
        echo " ";
    }
    
    // Imprimimos los asteriscos
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        echo "*";
    }
    
    echo "\n";
}

?>