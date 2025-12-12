<?php 

if (isset($_POST["register"])) {
    # code...
    echo "bienvenue ".$_POST["prenom"];
}else{
    echo "Veuillez d'abord renseigner le formulaire";
}