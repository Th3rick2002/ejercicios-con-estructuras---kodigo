<?php

// ejercicio 1
echo " Problema de Lista Invertida\n";

function invertedList($array)
{
    return array_reverse($array);
}

$list = [1, 2, 3, 4, 5];
echo "\nlista de números:\n";
print_r($list);
echo "\nlista de números invertida:\n";
print_r(invertedList($list));



// ejercicio 2
echo "\n Problema de Suma de Números Pares\n";

function sumEvenNumbers($array)
{
    $sum = 0;
    foreach ($array as $number) {
        if ($number % 2 == 0) {
            $sum += $number;
        }
    }
    return $sum;
}

$Numbers = [1, 2, 3, 4, 5];

echo "\nlista de números: \n";
print_r($Numbers);
print_r("La suma es: " . sumEvenNumbers($Numbers));



// ejercicio 3
echo "\n Problema de Frecuencia de Caracteres\n";

function frequencyCharacters($string)
{
    $frequency = [];
    foreach (str_split($string) as $character)
    {
        if (!array_key_exists($character, $frequency)) $frequency[$character] = 0;

        $frequency[$character] += 1;
    }
    return $frequency;
}

echo "\nlista de caracteres y su frecuencia: \n";
print_r(frequencyCharacters("banana"));

// ejercicio 4
echo "\n Problema de Bucle Anidado";

function printTriangle()
{
    for ($i = 1; $i <= 10; $i++) {
        echo "\n";
        for ($j = 1; $j <= $i; $j++) {
            echo "*";
        }
    }
}

printTriangle();