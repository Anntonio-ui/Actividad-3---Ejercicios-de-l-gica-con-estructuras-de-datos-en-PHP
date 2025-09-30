<?php
/*
 Ejercicio 3 - Frecuencia de Caracteres
 Devuelve un array asociativo mostrando la frecuencia de cada carácter
*/

function frecuenciaCaracteres($cadena) {
    $frecuencia = [];
    for ($i = 0; $i < strlen($cadena); $i++) {
        $caracter = $cadena[$i];
        if (!isset($frecuencia[$caracter])) {
            $frecuencia[$caracter] = 1;
        } else {
            $frecuencia[$caracter]++;
        }
    }
    return $frecuencia;
}

$texto = "kodigo";
echo "Cadena: $texto\n";
echo "Frecuencia de caracteres:\n";
print_r(frecuenciaCaracteres($texto));
?>
