<?php
/*
 Ejercicio 1 - Lista Invertida
 Toma un array de números y devuelve una nueva lista en orden inverso
*/

function listaInvertida($array) {
    return array_reverse($array);
}

$numeros = [1, 2, 3, 4, 5];
echo "Lista original:\n";
print_r($numeros);

echo "\nLista invertida:\n";
print_r(listaInvertida($numeros));
?>
