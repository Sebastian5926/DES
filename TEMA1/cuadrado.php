<?php
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 5; $j++) {
        if ($j == $i) {
            echo "X";
        } else {
            echo "O";
        }
    }
    echo "\n";
}

echo "\n";

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($j == 1) {
            echo "X";
        } else {
            echo "O";
        }
    }
    echo "\n";
}

echo "\n";

for ($i = 0; $i < 7; $i++) {
    for ($j = 0; $j < 7; $j++) {
        if ($j >=1 && $j <= 5 && $i >=1 && $i <= 5 )  {
            echo "X";
        } else {
            echo "O";
        }
    }
    echo "\n";
}