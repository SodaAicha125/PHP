<?php
//Appel du fichier de connexion
require_once('connexion_db/conn_db.php');
//Définition de la requête
$sql_theme="select * from theme";
//Exécution de la requête
$query_theme=mysqli_query($conn,$sql_theme) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une fiche</title>
    <link rel="stylesheet" href="style_info.css">
</head>
<body>

    <form action="ajout_fiche.php" method="post" enctype="multipart/form-data">
        <h2>Ajouter une fiche documentaire</h2>
        <div class="field">
            <label>Thème</label>
            <select name="theme" required>
                 <?php
            //exploitation des données
            while($theme=mysqli_fetch_row($query_theme)){
                echo"<option value='$theme[0]'>".$theme[1]."</option>";
            }
            ?>

            </select>
        </div>

        <div class="field">
            <label>Titre</label>
            <input type="text" name="titre" required>
        </div>

        <div class="field">
            <label>Auteur(s)</label>
            <input type="text" name="auteur" placeholder="auteur1,auteur2,..." required>
        </div>

        <div class="field">
            <label>Résumé</label>
            <textarea name="resume" rows="6"></textarea>
        </div>

        <div class="field">
            <label>Mots clés</label>
            <input type="text" name="mot_cle" placeholder="mot1,mot2,..." required>
        </div>

        <div class="field">
            <label>Fichier</label>
            <input type="file" name="nom_fichier" >
        </div>

        <div>
            <input id="bouton" type="submit" name="bInscrire" value="Parcourir">
            <input id="bouton" type="reset" name="bReset" value="Reinitialiser">

        </div>
    </form>
</body>
</html>