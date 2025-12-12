<?php
$note=-3;

if($note>=0 && $note<10){
    echo "Echec";
}elseif($note>=10 && $note<=12){
    echo "passable";
}elseif($note>=13 && $note<=15){
    echo "Assez bien";
}elseif($note>=16 && $note<=18){
    echo "Bien";
}elseif($note>=19 && $note<=20){
    echo "Tres bien";
}else{
    if($note<0){
        echo "la note doit etre superieur a 0";
    }else{
        echo "la note doit etre comprise entre 0 et 20";
    }
}
?>