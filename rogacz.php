<?php
$liczba = 7;

if ($liczba % 2 == 0) {
    echo "Liczba $liczba jest parzysta.";
} else {
    echo "Liczba $liczba jest nieparzysta.";
}
?>




<?php

$a = readline("Podaj liczbę: ");

$b = readline("Podaj liczbę: ");

if ($a % $b == 0) {

    echo "Liczba $a jest podzielna przez $b.";
} else {

    echo "Liczba $a nie jest podzielna przez $b.";
}
?>