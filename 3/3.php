<?php

$eleccion = $_POST['mostrar'];
$ensenanza = $_POST['ensenanza'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$matriculado = $_POST['matriculado'];
$archivo = "datos.txt";

$matriculado = ($_POST['matriculado'] ?? "") === "on"
? "esta matriculado"  //?? hace que si existe use el on y sino use el "" que esta vacio 
: "no esta matriculado";

// Mostrar en pantalla
if ($eleccion == "Por Pantalla") {
    echo "El alumno $nombre, con telefono $telefono, $matriculado en $ensenanza";
     
    echo '<br><br>';
    echo '<button onclick="window.location.href=\'buscaralumno.html\'">Mostrar datos</button>';
}


if ($eleccion == "En Archivo datos.txt") {

    // Crear archivo si no existe
    if (!file_exists($archivo)) {
        $crear = fopen($archivo, 'w');
        fclose($crear);
    }

    // Escribir datos
    $file = fopen($archivo, 'a');
    fwrite($file, "$nombre:$telefono:$matriculado:$ensenanza" . PHP_EOL);
    fclose($file);

echo "Datos añadidos correctamente";
}

?>
