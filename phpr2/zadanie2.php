<?php
    $x = 2;
    switch ($x){
        case 2:
            for($i = 1; $i <= 10; $i++){
                echo $i * $i . " ";
            }
            echo "<br>";
            break;
        case 3:
            for($i = 1; $i <= 10; $i++){
                echo $i * $i * $i . " ";
            }
            echo "<br>";
            break;
        case 4:
            for($i = 1; $i <= 10; $i++){
                echo $i * $i * $i * $i . " ";
            }
            echo "<br>";
            break;
        default:
            echo "Może być tylko 2, 3 albo 4";
            break;
    }
?>