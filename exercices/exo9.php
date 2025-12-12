<?php 

echo "<pre>";

$choix = 1;
    echo "
        MENU PRINCIPAL

    1- Sports
    2- Couleur
    3- Musique

    Faites votre choix : $choix
    ";

    switch($choix){
        case 1: 
            $choix = 'a';
            echo "
                MENU DE SPORTS

                a- Football
                b- BasketBall

                Faites votre choix: $choix
            ";

            switch ($choix) {
                case 'a':
                    $choix = 1;
                    echo "
                            MENU DE FOOTBALL

                            1- homme
                            2- femme

                            Faites votre choix: $choix
                        ";
                        switch ($choix) {
                            case 1:
                                echo "Vous avez choisi le sport football homme";
                                break;
                            case 2: 
                                echo "Vous avez choisi le sport football femme";
                                break;
                            default:
                                # code...
                                break;
                        }
                    break;
                
                default:
                     echo "Choix indisponible";
                    break;
            }
            break;

        default: 
            echo "Choix indisponible";
            break;
    }

echo "</pre>";