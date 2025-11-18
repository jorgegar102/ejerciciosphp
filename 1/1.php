<?php
$ancho = trim(strip_tags($_REQUEST['num1']));
$alto = trim(strip_tags($_REQUEST['num2']));

print "El alto es :  $alto<br>";
print "El ancho es :  $ancho";

print "<h1>cuadrado</h1>";
    for ($i = 1; $i <= $alto; $i++) {
        for ($j = 1; $j <= $ancho; $j++) {
            print "*";
        }
        print "<br>";
        }
    print "</p>";
?>