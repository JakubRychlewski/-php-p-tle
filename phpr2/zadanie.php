<?php
$x = -1;
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++){
        $x++;
        if ($x === 10){
            $x = 0;
            echo "<br>";
        }
        $wynik = $i * $j;
        if ($i * $j % 2 === 0){
            echo "<span style='color:blue;'>$wynik</span>" . " ";
        } else{
            echo "<span style='color:green;'>$wynik</span>" . " ";
        }
    }
}

?>
