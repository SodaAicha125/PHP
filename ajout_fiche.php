<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fichier bien reçu</title>
    <link rel="stylesheet" href="style_ajout.css">
</head>
<body>
    
</body>
</html>
<?php
//Appel du fichier de connexion
require_once('connexion_db/conn_db.php');

//Récupération des données par post
if (isset($_POST['bInscrire'])){
$theme=htmlspecialchars(addslashes($_POST['theme']) ) ;
//Définition de la requête
$sql_libelle="select * from theme where id_theme='$theme'";
//Exécution de la requête
$query_libelle=mysqli_query($conn,$sql_libelle) or die(mysqli_error($conn));
while($theme_libelle=mysqli_fetch_row($query_libelle)){
        $libelle=$theme_libelle[1];
}


$titre=$_POST['titre'];
$auteur=$_POST['auteur'];
$resume=$_POST['resume'];
$mot_cle=$_POST['mot_cle'];


// 1. Vérification du bon déroulement de l'envoi
if (isset($_FILES['nom_fichier']) && $_FILES['nom_fichier']['error'] == 0) {
    
    // Extraction des informations indispensables du fichier et stockage des variables qui viennent d'être envoyé.
    $nomFichier = $_FILES['nom_fichier']['name']; // Le nom d'origine
    $cheminTemporaire = $_FILES['nom_fichier']['tmp_name'];// L'emplacement temporaire sur le serveur
    
    // Définition du chemin de destination finale sur le serveur
    $dossierDestination = "uploads/" . $nomFichier;
    
            $nom_original = basename($_FILES['nom_fichier']['name']);

$nom_original = str_replace(' ', '_', $nom_original);

    // 2. Déplacement du fichier du dossier temporaire vers le dossier cible
    if (move_uploaded_file($cheminTemporaire, $dossierDestination)) {
        
        // Affichage du message de succès formaté comme demandé
        echo"<h2>Merci $libelle! qui a comme titre $titre Votre fichier a été bien prise en compte</h2>";
        echo"<button><a href='liste_document.php'>voir la liste des documents</a></button>";
             
    } else {
        // Message d'erreur si le déplacement échoue (permissions, dossier manquant, etc.)
        echo "<p style='color: red;'>Erreur : Impossible de sauvegarder le fichier dans le dossier de destination.</p>";
    }

} 
       
    // 4. Insertion des données dans la base de données
    // (On s'assure d'insérer le nom du fichier que l'on vient de générer)
       // $sql_insert = "INSERT INTO document ( theme, titre, auteur, resume, mot_cle, nom_fichier) 

    $sql_insert = "INSERT INTO document 
               VALUES ('null','$titre', '$resume', '$nom_original', '$theme', '$auteur', '$mot_cle')";
    $query_insert=mysqli_query($conn,$sql_insert) or die(mysqli_error($conn));
}
?>
    