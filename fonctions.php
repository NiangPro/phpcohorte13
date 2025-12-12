<?php 

function direBonjour(){
    echo "Bonjour tout le monde<br>";
}

function direBonjourA($nom){
    echo "Bonjour $nom <br>";
}

function somme($a , $b){
    return $a+$b;
}


direBonjour();

direBonjourA("Malick");
$n = "Halima";

direBonjourA($n);

echo somme(5, 10);