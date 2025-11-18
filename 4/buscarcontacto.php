<?php
$nombreBuscado= $_POST['nombre'];
$archivo = 'contactos.txt';
$file = fopen($archivo, 'r');
$encontrado = false; //si no esta en false
while (!feof($file)) {
    $linea = trim(fgets($file));
    if (!empty($linea)) {
        //buscar el patron "nombre:correo"
        $partes=explode(':', $linea);
        if (strcmp($nombreBuscado, $partes[0]) == 0) {
            echo "Nombre: " . $partes[0] . "<br>";
            echo "Trabajo: " . $partes[1] . "<br>";
            echo "Telefono: " . $partes[2] . "<br>";
            echo "direccion: " . $partes[3] . "<br>";
            echo "otras: " . $partes[4] . "<br>";
            $encontrado = true;
        }
    }
}
fclose($file);
if (!$encontrado) {
    echo "No se encontró ningun correo para el nombre $nombreBuscado.";
}
?>