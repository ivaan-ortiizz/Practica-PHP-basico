<?php
$nombre = $_POST['nombre'];
$trabajo = $_POST['trabajo'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$otras = $_POST['otras'];

// Creamos la línea de texto para guardar
$texto = "Contacto: $nombre | Trabajo: $trabajo | Teléfono: $telefono | Dirección: $direccion | Otras: $otras";

// Guardamos en el archivo
$archivo = fopen("datos-4-P3.txt", "a");
fwrite($archivo, $texto . "\n");
fclose($archivo);

// Mostramos confirmación y botón para ver el archivo
echo "<p>Contacto guardado correctamente.</p>";
echo "<form action='Mostrar-4-P3.php' method='post'>
        <button type='submit'>Mostrar contactos</button>
      </form>";
echo "<p><a href='Ejer-4-P3.html'>Volver</a></p>";
?>
