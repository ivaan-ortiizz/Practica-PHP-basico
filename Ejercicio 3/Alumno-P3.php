<?php
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$matriculado = isset($_POST['matriculado']) ? "sí" : "no";
$grado = $_POST['grado'];
$mostrar = $_POST['mostrar'];
 
$texto = "El alumno <strong>$nombre</strong>, con teléfono <strong>$telefono</strong>, <strong>está matriculado en $grado</strong>.";
 
if ($mostrar == "pantalla") {
    echo "<p>$texto</p>";
    echo "<p><a href='Alumno-P3.html'>Volver</a></p>";
} else {
    // Guardar en archivo datos.txt
    $archivo = fopen("datos.txt", "a");
    fwrite($archivo, $texto . "\n");
    fclose($archivo);
    echo "<p>Datos guardados correctamente en <strong>datos.txt</strong>.</p>";
    echo "<p><a href='Mostrar-P3.php'>Mostrar archivo</a></p>";
    echo "<p><a href='Alumno-P3.html'>Volver</a></p>";
}
?>