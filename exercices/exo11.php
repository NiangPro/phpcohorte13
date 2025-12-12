<?php 

function calculerMoyenne($tab){
    $moy = array_sum($tab) / count($tab);

    if ($moy < 10) {
        echo "Echec";
    }elseif($moy <12){
        echo "Passable";
    }elseif($moy < 14){
        echo "Assez bien";
    }elseif($moy < 16){
        echo "bien";
    }else{
        echo "Tres bien";
    }
}

calculerMoyenne([12, 9, 16, 12]);