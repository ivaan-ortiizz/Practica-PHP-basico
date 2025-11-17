<?php
echo "<h2>Contenido del archivo datos.txt</h2>";

if (file_exists("datos.txt")) {
    $contenido = file_get_contents("datos.txt");
    echo "<pre>$contenido</pre>"; // ya no necesitas htmlspecialchars
} else {
    echo "<p>El archivo <strong>datos.txt</strong> no existe aún.</p>";
}

echo "<p><a href='Alumno-P3.html'>Volver</a></p>";
?>
