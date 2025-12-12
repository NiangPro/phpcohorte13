<?php 


$personne = ["Fatima", "Diop",  23];

$person = [
    "prenom" => 'Fatima',
    "nom" => 'Diop',
    'age' => 23
];


echo $personne[1]."<br>";

echo $person["prenom"];

foreach($person as $key => $valeur){
    echo "<br>$key =   $valeur *";
}