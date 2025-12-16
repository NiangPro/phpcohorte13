<?php 
// echo __LINE__."<br>";
// echo __FILE__."<br>";

// $tab = explode("\\", __FILE__);

// $fichier = array_pop($tab);

// echo "Le fichier actuel est : $fichier <br>";
// try{

//     echo 5/0;
// }catch(DivisionByZeroError $e){
//     echo "Erreur: ".$e->getMessage()." a la ligne ".__LINE__;
// }

try{

    $db = new PDO("mysql:host=localhost;dbname=c13_info", "root", "");
}catch(PDOException $e){
    echo "Erreur: ".$e->getMessage()." a la ligne ".__LINE__ ."<br>";
}

function ajouterUneCategorie($nom, $image){
    global $db;
    try{
        $q = $db->prepare("INSERT INTO categories VALUES(null, :nom, :image)");
        return $q->execute([
            "nom" => $nom,
            "image" => $image
        ]);
    }catch(PDOException $e){
        echo "Erreur: ".$e->getMessage()." a la ligne ".__LINE__ ."<br>";
    }
}

function supprimerUneCategorie($id){
    global $db;
    try{
        $q = $db->prepare("DELETE FROM categories WHERE id=:identifiant");
        return $q->execute(["identifiant" => $id]);
    }catch(PDOException $e){
        echo "Erreur: ".$e->getMessage()." a la ligne ".__LINE__ ."<br>";
    }
}

function recupererToutesLesCategories(){
    global $db;
    try {
        $q = $db->prepare("SELECT * FROM categories");
        $q->execute();

        return $q->fetchAll();
    } catch(PDOException $e){
        echo "Erreur: ".$e->getMessage()." a la ligne ".__LINE__ ."<br>";
    }
}

