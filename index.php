<?php
    // 3) Dans index.php, faire un require once de data.php
    require_once './data.php';

    // 4) Créer une variable $tabData et lui assigner un tableau vide.
    $tabData = [];

    // 5) Ajouter à $tabData les constantes $USERS_HUMAN, $USERS_PET et $USERS_XENO 
    array_push($tabData, $USERS_HUMAN, $USERS_PET, $USERS_XENO);

    // 6) Créer la fonction afficherHumain()..
    function afficherHumain($usersList){
        echo '<div style="border: 4px solid black; padding: 0 20px; margin: 10px">';
        echo '<h1>Humains</h1>';
        foreach($usersList as $user){
            echo '<article style="border-top: 3px solid black">';
            echo '<h2>nom : '.$user['name'].'</h2>';
            echo '<p>email : '.$user['email'].'</p>';
            echo '<p>age : '.$user['age'].' ans</p>';
            echo '</article>';
        }
        echo '</div>';
    }

    // 8) Créer la fonction afficherAnimal()..
    function afficherAnimal($petList){
        echo '<div style="border: 4px solid black; padding: 0 20px; margin: 10px">';
        echo '<h1>Animaux de compagnie</h1>';
        foreach($petList as $pet){
            echo '<article style="border-top: 3px solid black">';
            echo '<h2>nom : '.$pet['name'].'</h2>';
            echo '<p>espece : '.$pet['espece'].'</p>';
            echo '<p>age : '.$pet['age'].' ans</p>';
            echo '<p>propriétaire : '.$pet['propriétaire'].'</p>';
            echo '</article>';
        }
        echo '</div>';
    }

    // 10) Créer la fonction afficherXeno()..
    function afficherXeno($xenoList){
        echo '<div style="border: 4px solid black; padding: 0 20px; margin: 10px">';
        echo '<h1>Xenos</h1>';
        foreach($xenoList as $xeno){
            echo '<article style="border-top: 3px solid black">';
            echo '<h2>nom : '.$xeno['name'].'</h2>';
            echo '<p>espece : '.$xeno['espece'].'</p>';
            echo '<p>age : '.$xeno['age'].' ans</p>';
            echo '<p>niveau de menace : '.$xeno['menace'].'</p>';
            echo '</article>';
        }
        echo '</div>';
    }

    // 12) Créer une fonction profil()..
    function profil($array){
        $type = "";
        foreach($array as $item){
            switch($item['type']){
                case 'humain':
                    afficherHumain($array);
                    break;
                case 'animal de compagnie':
                    afficherAnimal($array);
                    break;
                case 'Xeno':
                    afficherXeno($array);
                    break;
                default:
                    echo '<article style="border-bottom: 3px solid black">';
                    echo '<p>Type de Profil non Existant</p>';
                    echo '</article>';
                    break;
            }
        break;
        }
    }

    // 17) Créer une fonction profilAll()..
    function profilAll($array){
        foreach($array as $item){
            profil($item);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP - PHP : Algorithmie</title>
</head>
<body>
    <main>
        <?php
            // profil($USERS_HUMAN);
            // profil($USERS_PET);
            // profil($USERS_XENO);
            profilAll($tabData);
        ?>
    </main>
</body>
</html>