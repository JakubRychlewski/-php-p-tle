<?php
/*
if (warunek) {
    Instrukcje
}
*/
$a = 7; // przypisujemy wartość zmiennej $a
if ($a%2 > 0) // reszta z dzielenia przez 2
{
  echo "Liczba nieparzysta";
}
if ($a%2 == 0) // brak reszty z dzielenia przez 2
{
  echo "Liczba parzysta";
}

// Inny zapis:
if ($a%2 > 0) // reszta z dzielenia przez 2
  echo "Liczba nieparzysta";
if ($a%2 == 0) // brak reszty z dzielenia przez 2
  echo "Liczba parzysta";

if ($a%2 > 0) // reszta z dzielenia przez 2
{
  echo "Liczba nieparzysta";
}
else // brak reszty z dzielenia przez 2
{
  echo "Liczba parzysta";
}

// Alternatywnie elseif jeżeli chcemy dać else z innym warunkiem
if ($a%8 == 0) // liczba podzielna przez osiem
  echo "Liczba podzielna przez osiem";

elseif ($a%4 == 0) // liczba podzielna przez cztery
  echo "Liczba podzielna przez 4, ale nie przez 8";


// Switchcase

switch ($a) 
{
case 1:
  echo "Wartość zmiennej a to 1";
  break;

case 2:
  echo "Wartość zmiennej a to 2";
  break;

case 3:
  echo "Wartość zmiennej a to 3";
  break;

case 72:
  echo "Wartość zmiennej a to 72";
  break;

default:
  echo "Żadna z powyższych";
  break;
}
/*
Bardzo istotnym elementem w poprawnym konstruowaniu switch’a są słówka break. 
break jest niezbędny po zakończeniu pisania instrukcji dla danego przypadku.
*/

// Pętla while
$zmienna = 200;
while($zmienna < 101) // warunek kontynuacji pętli
{
  echo $zmienna;
  $zmienna++;
} 
// Pod warunkiem że warunek sie zgadza to będzie się powtarzać.


//Do while

do // instrukcje do wykonania
{
  echo $zmienna;
  $zmienna++;
} 
while($zmienna < 101) // warunek kontynuacji pętli
// Różnica między zwykłą while a do while jest to, że w wypadku do while do sie wykona raz przed sprawdzeniem nawet jak warunek sie nie zgadza.

// Pętla for
for($i=0; $i < 100; $i++)
{
  // instrukcje do wykonania
  // z każdą iteracją
}


?>