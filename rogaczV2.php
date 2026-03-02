<?php
//zadanie 3: Przedziały
$liczba = 10;

if (($liczba >= 1 && $liczba <= 10) || ($liczba >= 17 && $liczba <= 21)) {
    echo "Liczba $liczba należy do przedziału.";
} else {
    echo "Liczba $liczba nie należy do przedziału.";
}
?>

<?php
//zadanie 4: Liczba mniejsza, większa lub równa 0
$liczba = -10;

if ($liczba >= 0) {
    if ($liczba == 0) {
        echo "Liczba $liczba jest równa zero.";
    } else {
        echo "Liczba $liczba jest większa od zera.";
    }
} else {
    echo "Liczba $liczba jest mniejsza od zera.";
}
?>




<?php
//zadanie 5: Sprawdzanie wieku 
$wiek = readline("Podaj swój wiek: ");


$wiek = (int)$wiek;

if ($wiek < 11) {

    echo "Masz:  $wiek lat jesteś dzieckiem.";
} elseif ($wiek >= 11 && $wiek <= 17) {

    echo "Masz: $wiek lat jesteś nastolatkiem.";
} else {

    echo "Masz: $wiek lat jesteś dorosły.";
}

?>


<?php
// zadanie 6: Sprawdzanie siły hasła
$haslo = readline("Podaj hasło: ");

$dlugosc = strlen($haslo);

if ($dlugosc < 5) {

    echo "Hasło '$haslo' jest bardzo słabe zmien zanim ci ukradną konto";
} elseif ($dlugosc >= 5 && $dlugosc <= 8) {

    echo "Hasło '$haslo' Jest okej";
} elseif ($dlugosc >= 9 && $dlugosc <= 11) {

    echo "Hasło '$haslo' jest prawie tak silne jak ja";
} else {

    echo "Hasło '$haslo' jest bardzo silne.";
}
?>


<?php
// zadanie 8: wyznaczanie najmniejszej z trzech liczb

$liczba1 = (float)readline("Podaj pierwszą liczbę: ");
$liczba2 = (float)readline("Podaj drugą liczbę: ");
$liczba3 = (float)readline("Podaj trzecią liczbę: ");


$min = $liczba1;

if ($liczba2 < $min) {
    $min = $liczba2;
}

if ($liczba3 < $min) {
    $min = $liczba3;
}

echo "Najmniejsza liczba to: $min";
?>