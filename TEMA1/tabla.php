<?php

function multiplicacion($a) {
    for ($i = 0; $i <= 10; $i++) {
        echo $a . " x " . $i . " = " . ($a * $i) . "\n";
    }   
}

$N = 10;

multiplicacion($N);
