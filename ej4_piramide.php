<?php
/*
 Ejercicio 4 - Bucle Anidado (Pirámide)
 Imprime un patrón de asteriscos en forma de pirámide
*/

function imprimirPiramide($filas) {
    for ($i = 1; $i <= $filas; $i++) {
        // imprimir espacios
        for ($j = $i; $j < $filas; $j++) {
            echo " ";
        }
        // imprimir asteriscos
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "\n";
    }
}

$filas = 5;
echo "Pirámide de $filas filas:\n";
imprimirPiramide($filas);
?>
