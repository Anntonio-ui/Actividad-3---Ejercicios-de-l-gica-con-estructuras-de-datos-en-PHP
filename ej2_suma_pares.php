<?php
/*
 Ejercicio 2 - Suma de Números Pares
 Suma todos los números pares en un array de enteros
*/

function sumaNumerosPares($array) {
    $suma = 0;
    foreach ($array as $num) {
        if ($num % 2 == 0) {
            $suma += $num;
        }
    }
    return $suma;
}

$numeros = [1, 2, 3, 4, 5, 6];
echo "Array:\n";
print_r($numeros);

echo "\nSuma de números pares: " . sumaNumerosPares($numeros) . "\n";
?>
