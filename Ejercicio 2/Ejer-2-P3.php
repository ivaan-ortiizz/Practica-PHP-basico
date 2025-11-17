<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
<?php

    $dado1 = rand(1,6);
    $dado2 = rand(1,6);
    $dado3 = rand(1,6);
    $dado4 = rand(1,6);
    $dado5 = rand(1,6);
    $dado6 = rand(1,6);
    $dado7 = rand(1,6);
    $dado8 = rand(1,6);
    $dado9 = rand(1,6);
    $dado10 = rand(1,6);

    $sumaJ1= $dado1+$dado2+$dado3+$dado4+$dado5;
    $sumaJ2= $dado6+$dado7+$dado8+$dado9+$dado10;

    echo "<h1>Jugador 1</h1>";

    print"<img src='../img/$dado1.jpg' height=140>";
    print"<img src='../img/$dado2.jpg' height=140>";
    print"<img src='../img/$dado3.jpg' height=140>";
    print"<img src='../img/$dado4.jpg' height=140>";
    print"<img src='../img/$dado5.jpg' height=140>";

    echo "<h1>Jugador 2</h1>";
    
    print"<img src='../img/$dado6.jpg' height=140>";
    print"<img src='../img/$dado7.jpg' height=140>";
    print"<img src='../img/$dado8.jpg' height=140>";
    print"<img src='../img/$dado9.jpg' height=140>";
    print"<img src='../img/$dado10.jpg' height=140>";
    
    echo "<h1>Resultado</h1>";
    if($sumaJ1 > $sumaJ2){
        print"<p>¡JUGADOR 1 GANA!</p>";
    }
    
    elseif($sumaJ2 > $sumaJ1){
        print"<p>¡JUGADOR 2 GANA!</p>";
    }
    
    else{
        print"<p>EMPATE</p>";
    }

?>
</body>
</html>