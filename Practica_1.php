<?php
echo "problema1 \n";
$numl = 4;
$num2 = 7;
$suma = $numl + $num2;
echo "La suma de $numl y $num2 es: $suma \n"; // La suma de 4 y 7 es: 11
echo "\n";

echo "problema2 \n";
$numl = 10;
$num2 = 3;
$resta = $numl - $num2;
echo "La resta de $numl y $num2 es: $resta \n"; // La resta de 10 y 3 es: 7
echo "\n";

echo "problema3 \n";
$numl = 5;
$num2 = 6;
$multiplicacion = $numl * $num2;
echo "La multiplicaciön de $numl y $num2 es: $multiplicacion \n"; // La de 5 y 6 es:30
echo "\n";

echo "problema4 \n";
$numl = 20;
$num2 = 4;
$division = $numl / $num2;
echo "La divisiön de $numl y $num2 es: $division \n"; // La divisiön de 20 y 4 es:5
echo "\n";

echo "problema5 \n";
$base = 2;
$exponente = 3;
$potencia = $base ** $exponente;
echo "La potencia de $base elevado a $exponente es: $potencia \n"; // La potencia de 2 elevado a 3 es: 8
echo "\n";

echo "problema6 \n";
$numl = 15;
$num2 = 4;
$modulo = $numl % $num2;
echo "El módulo de $numl y $num2 es: $modulo \n"; // EL móduLo de 15 y 4 es: 3
echo "\n";

echo "problema7 \n";
$numero = 4.6;
$redondeado = round($numero);
$redondeado_arriba = ceil($numero);
$redondeado_abajo = floor($numero);
echo "El número redondeado es: $redondeado \n"; // EL número redondeado es: 5
echo "El número redondeado hacia arriba es:$redondeado arriba \n"; // EL nümero redondeado hacia arriba es: 5
echo "El nümero redondeado hacia abajo es: $redondeado abajo \n"; // EL nümero redondeado hacia abajo es: 4
echo "\n";
?>