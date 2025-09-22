<?php
echo "hola mundo! \n";
$Nombre = "Angel";
$Apellido = "Vargas";

echo "Hola mi nombre es " . $Nombre . " ". $Apellido;

$var1 = 1;
$var2 = 2;

if (sumar($var1, $var2)) {
    echo "\nhola mundo";
}

function sumar($a, $b) {
    if($a > $b) {
        return true;
    } else {
        return false;
    }
}

$edad = 19;

if($edad < 12) {
    echo "eres un niño";
} else if ($edad < 18) {
    echo "eres un adolecente";
} else if ($edad < 21) {
    echo "eres un adulto";
} else {
    echo "te vas a morir pronto";
}