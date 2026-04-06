
<?php
include("connexion.php");

$codeProjet = $nomProjet = $dateLancement = $duree = $codLocalite = "";
$editMode = false;

if (isset($_GET['edit'])) {
    $editMode = true;
    $codeProjet = $_GET['edit'];
    $req = "SELECT * FROM projet WHERE codeProjet='$codeProjet'";
    $res = mysqli_query($conn, $req);
    if ($row = mysqli_fetch_assoc($res)) {
        $nomProjet = $row['nomProjet'];
        $dateLancement = $row['dateLancement'];
        $duree = $row['duree'];
        $codLocalite = $row['codLocalite'];
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>SAISIE DES PROJETS</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <h2>SAISIE DES PROJETS</h2>

        <form action="<?php echo $editMode ? 'modifier.php' : 'enregistrement.php'; ?>" method="POST">
            Code projet : <br>
            <input type="text" name="codeProjet" value="<?php echo $codeProjet; ?>" <?php if($editMode) echo 'readonly'; ?>><br><br>

            Nom du projet : <br>
            <input type="text" name="nomProjet" value="<?php echo $nomProjet; ?>"><br><br>

            Date de lancement : <br>
            <input type="date" name="dateLancement" value="<?php echo $dateLancement; ?>"><br><br>

            Durée : <br>
            <input type="number" name="duree" value="<?php echo $duree; ?>"><br><br>

            Localité : <br>
            <select name="codLocalite">
                <option value="">--Choisir--</option>
                <option value="1" <?php if($codLocalite=="1") echo "selected"; ?>>Cotonou</option>
                <option value="2" <?php if($codLocalite=="2") echo "selected"; ?>>Porto-Novo</option>
                <option value="3" <?php if($codLocalite=="3") echo "selected"; ?>>Parakou</option>
            </select>
            <br><br>

            <input type="reset" value="Effacer">
            <input type="submit" value="<?php echo $editMode ? 'Modifier' : 'Enregistrer'; ?>">
        </form>

        <br><br>

        <?php
        include("liste.php");
        ?>

    </body>
</html>