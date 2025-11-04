<?php

// Ejercicio 1: Lista Invertida
function invertirLista($array) {
    return array_reverse($array);
}

// Ejercicio 2: Suma de Números Pares
function sumaPares($numeros) {
    $suma = 0;
    foreach ($numeros as $numero) {
        if ($numero % 2 == 0) {
            $suma += $numero;
        }
    }
    return $suma;
}

// Ejercicio 3: Frecuencia de Caracteres
function frecuenciaCaracteres($cadena) {
    $frecuencia = [];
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

// Ejercicio 4: Pirámide de Asteriscos
function piramideAsteriscos($filas) {
    for ($i = 1; $i <= $filas; $i++) {
    
        for ($j = 1; $j <= $filas - $i; $j++) {
            echo " ";
        }

        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "\n";
    }
}

// --- PRUEBAS DE LOS EJERCICIOS ---

echo "=== EJERCICIO 1: Lista Invertida ===\n";
$arrayOriginal = [1, 2, 3, 4, 5];
$arrayInvertido = invertirLista($arrayOriginal);
echo "Original: " . implode(', ', $arrayOriginal) . "\n";
echo "Invertido: " . implode(', ', $arrayInvertido) . "\n\n";

echo "=== EJERCICIO 2: Suma de Números Pares ===\n";
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$resultadoSuma = sumaPares($numeros);
echo "Array: " . implode(', ', $numeros) . "\n";
echo "Suma de pares: " . $resultadoSuma . "\n\n";

echo "=== EJERCICIO 3: Frecuencia de Caracteres ===\n";
$texto = "programacion";
$frecuencia = frecuenciaCaracteres($texto);
echo "Texto: '$texto'\n";
echo "Frecuencia de caracteres:\n";
foreach ($frecuencia as $caracter => $cantidad) {
    echo "  '$caracter': $cantidad\n";
}
echo "\n";

echo "=== EJERCICIO 4: Pirámide de Asteriscos ===\n";
$alturaPiramide = 5;
piramideAsteriscos($alturaPiramide);

?>