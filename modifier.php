<?php
    include("connexion.php");

    $codeProjet = $_POST['codeProjet'];
    $nomProjet = $_POST['nomProjet'];
    $dateLancement = $_POST['dateLancement'];
    $duree = $_POST['duree'];
    $codLocalite = $_POST['codLocalite'];

    $req = "UPDATE projet 
            SET nomProjet='$nomProjet',
                dateLancement='$dateLancement',
                duree='$duree',
                codLocalite='$codLocalite'
            WHERE codeProjet='$codeProjet'";

    if(mysqli_query($conn,$req)){
        echo "Modification effectuée avec succès";
        echo "<br><a href='formulaire.php'>Retour</a>";
    }else{
        echo "Erreur : ".mysqli_error($conn);
    }
?>