<?php
echo "<h2>Agenda de Contactos</h2>";

if (file_exists("datos-4-P3.txt")) {
    $contenido = file_get_contents("datos-4-P3.txt");
    echo "<pre>$contenido</pre>"; // muestra el texto tal cual, con saltos de línea
} else {
    echo "<p>El archivo <strong>datos-4-P3.txt</strong> no existe aún.</p>";
}

echo "<p><a href='Ejer-4-P3.html'>Volver</a></p>";
?>
