<?php 

require_once("models/database.php");
include_once("views/partials/header.php");

// routeur 
if (isset($_GET["page"])) {
    switch($_GET["page"]){
        case "categorie": 
            require_once("controllers/categorieController.php");
            break;
        default: 
            require_once("controllers/homeController.php");
            break;
    }
}else{

    include_once("controllers/homeController.php");
}


include_once("views/partials/footer.php");
