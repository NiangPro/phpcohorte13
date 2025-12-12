<?php 
 

$personnes = [
   ["prenom" => "modou", "nom" => "Ba", "age" => 45],
    ["prenom" => "fatou", "nom" => "fall", "age" => 19],
    ["prenom" => "abdou", "nom" => "diallo", "age" => 35]
];

// echo $personnes[1]["nom"];

// foreach($personnes as $personne){
//     foreach($personne as $k => $v){
//         echo "$k: $v <br>";
//     }
// }

foreach($personnes as $key => $p){
    echo "Information de la personne N°".($key+1)."<br>";
    echo "Prenom: ".$p["prenom"]."<br>";
    echo "Nom: ".$p["nom"]."<br>";
    echo "Age: ".$p["age"]."<br>";
}