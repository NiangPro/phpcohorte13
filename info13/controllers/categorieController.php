<?php 

//traitement

if(isset($_POST["ajouter"])){
    extract($_POST);

    $img_name = uniqid().".jpg";
    $img = $_FILES["image"]["tmp_name"];

    if(ajouterUneCategorie($nom, $img_name)){

        move_uploaded_file($img, "images/".$img_name);

        return header("Location: ?page=categorie");
    }


    
}
if(isset($_GET["idcategorie"])){
    if(supprimerUneCategorie($_GET["idcategorie"])){
        header("Location: ?page=categorie");
    }
}


//variables
$categories= recupererToutesLesCategories();


//redirection ou frontend
if (isset($_GET["type"])) {
    require_once("views/addcategorie.php");
}else{

    require_once("views/categorie.php");
}