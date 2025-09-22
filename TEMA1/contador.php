<?php
$numero = 0;
$contador = 0;

while($numero < 127) {
    $contador++;
    
    $numero = $numero + 2;
}

echo "La cantidad de numeros pares es: " . $contador;

