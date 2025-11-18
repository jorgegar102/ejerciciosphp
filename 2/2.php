<?php
$total1=0;
$total2=0;
$numero=5;
print " <h2> Jugador 1 dados </h2>";

for ($i = 0; $i < $numero; $i++) {
    $dado = rand(1,6);
    print "<img src='../img/$dado.jpg' height='140'>";
    $total1 = $total+$dado;
}
print "<br>              ";
print " <h2> Jugador 2 dados </h2>";
print "<br>               ";

for ($i = 0; $i < $numero; $i++) {
    $dado = rand(1,6);
    print "<img src='../img/$dado.jpg' height='140'>";
    $total2 = $total+$dado;
}

print "<br>               ";
print "<br>               ";
print "<br>               ";
if ($total1 > $total2) {
    print"El jugador 1 ha ganado";
}
elseif ($total1 < $total2) {
    print"El jugador 2 ha ganado";
}
elseif ($total1 = $total2) {
    print"Han quedado empate";
}
?>