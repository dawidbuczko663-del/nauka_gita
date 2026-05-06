<?php
function srednia(array $liczby)
{
    $suma = 0;
    foreach ($liczby as $liczba) {
        $suma += $liczba;
    }

    return $suma / count($liczby);
}
