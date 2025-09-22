<?php
$contador = 0;
$N = 20;

for($i = 0; $i <= $N; $i++) {
    if($i % 2 == 0 || $i % 3 == 0) {
        $contador++;
    }
}

echo "La cantidad de numeros divisibles entre 2 y 3 es: " . $contador;