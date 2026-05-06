<?php
function srednia_wazona(array $liczby, array $wagi)
{
    $suma = 0;
    $suma_wag = 0;

    for ($i = 0; $i < count($liczby); $i++) {
        $suma += $liczby[$i] * $wagi[$i];
        $suma_wag += $wagi[$i];
    }

    return $suma / $suma_wag;
}

$liczby = [5, 3, 2];
$wagi = [7, 1, 3];

echo srednia_wazona($liczby, $wagi);
