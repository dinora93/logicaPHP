<?php
function frecuenciaCaracteres($cadena) {
    $frecuencia = array();
    $longitud = strlen($cadena);
    
    for ($i = 0; $i < $longitud; $i++) {
        $caracter = $cadena[$i];
        
        
        if (isset($frecuencia[$caracter])) {
            $frecuencia[$caracter]++;
        } else {
            
            $frecuencia[$caracter] = 1;
        }
    }
    
    return $frecuencia;
}

// Ejemplos de uso
echo "=== FRECUENCIA DE CARACTERES (CON FUNCIÓN) ===\n\n";

// Ejemplo 1
$texto1 = "Ejercicios frecuencia";
$resultado1 = frecuenciaCaracteres($texto1);
echo "Texto: '$texto1'\n";
echo "Frecuencia: \n";
print_r($resultado1);
echo "\n";

?>