
<?php
    include("connexion.php");

    $req = "SELECT projet.codeProjet, projet.nomProjet, projet.dateLancement, projet.duree, localite.nomLocalite
            FROM projet, localite
            WHERE projet.codLocalite = localite.codLocalite";

    $res = mysqli_query($conn,$req);

    echo "<h3>LISTE DES PROJETS</h3>";

    echo "<table border='1' width='80%'>
            <tr>
                <th>Code</th>
                <th>Nom Projet</th>
                <th>Date Lancement</th>
                <th>Durée</th>
                <th>Localité</th>
                <th>Action</th>
            </tr>";

    while($ligne = mysqli_fetch_assoc($res)){
        echo "<tr>
                <td>".$ligne['codeProjet']."</td>
                <td>".$ligne['nomProjet']."</td>
                <td>".$ligne['dateLancement']."</td>
                <td>".$ligne['duree']."</td>
                <td>".$ligne['nomLocalite']."</td>
                <td><a href='formulaire.php?edit=".$ligne['codeProjet']."'>Modifier</a></td>
            </tr>";
    }

    echo "</table>";
?>