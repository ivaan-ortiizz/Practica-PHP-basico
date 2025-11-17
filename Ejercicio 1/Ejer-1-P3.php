<body>
<?php
$alto = $_REQUEST['alto'];
$ancho = $_REQUEST['ancho'];

print"<p>Alto: $alto</p>";
print"<p>Alto: $ancho</p>";

    for($i = 1; $i <= $alto; $i++){
        for($j = 1; $j <= $ancho; $j++){
            print "*";
        }
        print"<br>";
    }
    print"</p>";
?>
</body>