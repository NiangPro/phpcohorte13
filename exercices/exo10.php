<?php 

$n = 10;

if($n <= 0){
    echo "Veuillez entrer un nombre positif<br>";
}else{

    echo $n%2== 0 ? "$n est un nombre pair <br>" : "$n est un nombre impair<br>";
}



$fact = 1;
for ($i=1; $i <= $n ; $i++) { 
    $fact = $fact * $i;
}

echo "$n! = $fact";