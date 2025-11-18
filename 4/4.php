<?php
//obtener los datos del formulario
$nombre=$_POST['nombre'];
$trabajo=$_POST['trabajo'];
$telefono=$_POST['telefono'];
$direccion=$_POST['direccion'];
$otras=$_POST['otras'];

//control de errores
//comprobar que el archivo existe o crearlo si no existe

$archivo = 'contactos.txt';
if (!file_exists($archivo)) {
    fopen($archivo, 'w'); //crea el archivo
}

//abrir el archivo en modo escritura y agregar los datos

$file = fopen($archivo, 'a');
fwrite($file, "$nombre:$trabajo:$telefono:$direccion:$otras" . PHP_EOL);
fclose($file);
?>