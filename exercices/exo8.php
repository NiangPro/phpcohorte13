<?php 
$nombre=6;
$som=0;
$age = 10;

       echo  $age >= 18 ? "majeur" : "mineur";
for ($i=1; $i <$nombre ; $i++) { 
    if ($nombre % $i==0) {
        // $som=$som+$i;
        $som +=$i;
    }
}

if($nombre == $som){
    echo "$nombre est un nombre parfait";
}else{
    echo "$nombre n'est pas un nombre parfait";
}