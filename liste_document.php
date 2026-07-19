<?php
session_start();
if(!isset($_SESSION['login'])){//Si la variable session n'a pas été créee
    header("location:index.php");
    exit();
}
// Appel du fichier de connexion à la base de données
require_once('../connexion_db/conn_db.php');

// Définition de la requête
$sql_doc = "SELECT document.id_document, document.titre, document.auteur, 
                   document.resume, document.mot_cle, document.nom_fichier, 
                   theme.libelle AS nom_theme
            FROM document
            INNER JOIN theme ON document.theme = theme.id_theme";

$query_doc = mysqli_query($conn, $sql_doc) or die(mysqli_error($conn));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des documents</title>
    <link rel="stylesheet" href="style_tab.css">
</head>
<body>
<table>
    <caption>Liste des documents</caption>
    <tr>
        <th>Thème</th>
        <th>Titre</th>
        <th>Auteur(s)</th>
        <th>Résumé</th>
        <th>Mots-clés</th>
        <th>Nom_Fichier</th>
        <th colspan="2">ACTES</th>
    </tr>
    <?php
    while ($fichiers = mysqli_fetch_assoc($query_doc)) {
        $id_document = $fichiers['id_document'];
        $titre       = htmlspecialchars($fichiers['titre']);
        $auteur      = htmlspecialchars($fichiers['auteur']);
        $resume      = htmlspecialchars($fichiers['resume']);
        $mot_cle     = htmlspecialchars($fichiers['mot_cle']);
        $nom_fichier = htmlspecialchars($fichiers['nom_fichier']);
        $nom_theme   = htmlspecialchars($fichiers['nom_theme']);

        echo "<tr>
                <td>$nom_theme</td>
                <td>$titre</td>
                <td>$auteur</td>
                <td>$resume</td>
                <td>$mot_cle</td>
                <td>$nom_fichier</td>
        <td><a href='fiche_document.php?id=$id_document'>Editer</a></td>
        <td><a href='supprim_doc.php?id=$id_document'
            onclick=\"return confirm('Voulez-vous vraiment supprimer ce document ?');\">Supprimer</a>
        </td>
    </tr>";
    }
    ?>
</table>
</body>
</html>