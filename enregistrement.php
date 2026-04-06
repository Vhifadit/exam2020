<?php
    include("connexion.php");

    $codeProjet = isset($_POST['codeProjet']) ? trim($_POST['codeProjet']) : "";
    $nomProjet = isset($_POST['nomProjet']) ? trim($_POST['nomProjet']) : "";
    $dateLancement = isset($_POST['dateLancement']) ? $_POST['dateLancement'] : "";
    $duree = isset($_POST['duree']) ? $_POST['duree'] : "";
    $codLocalite = isset($_POST['codLocalite']) ? $_POST['codLocalite'] : "";

    if($codeProjet=="" || $nomProjet=="" || $dateLancement=="" || $duree=="" || $codLocalite==""){
        echo "Veuillez remplir tous les champs";
        echo "<br><a href='formulaire.php'>Retour</a>";
    } else {

        $req = "INSERT INTO projet(codeProjet, nomProjet, dateLancement, duree, codLocalite)
                VALUES('$codeProjet','$nomProjet','$dateLancement','$duree','$codLocalite')";

        if(mysqli_query($conn,$req)){
            header("Location: formulaire.php");
            exit();
        } else {
            echo "Erreur : ".mysqli_error($conn);
        }
    }
?>