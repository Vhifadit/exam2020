<?php
$conn = mysqli_connect("localhost", "root", "", "suiviProjet");

if(!$conn){
    die("Erreur connexion : ".mysqli_connect_error());
}
?>