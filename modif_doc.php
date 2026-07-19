<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:index.php");
    exit();
}
require_once('../connexion_db/conn_db.php');
if (isset($_POST['bModif'])) {
    $id_document = $_POST['id_document'];
    $theme       = $_POST['id_theme'];
    $titre       = $_POST['titre'];
    $auteur      = $_POST['auteur'];
    $resume      = $_POST['resume'];

    // Récupération du nom de fichier actuel (valeur par défaut si rien ne change)
    $sql_current = "select nom_fichier from document where id_document=?";
    $stmt_current = mysqli_prepare($conn, $sql_current);
    mysqli_stmt_bind_param($stmt_current, "i", $id_document);
    mysqli_stmt_execute($stmt_current);
    $res_current = mysqli_stmt_get_result($stmt_current);
    $row_current = mysqli_fetch_assoc($res_current);
    $nom_fichier = $row_current['nom_fichier'];

    // 1. Priorité : un nouveau fichier a-t-il été uploadé ?
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] == 0) {
        $cheminTemporaire = $_FILES['fichier']['tmp_name'];
        $nom_original = basename($_FILES['fichier']['name']);
        $nom_original = str_replace(' ', '_', $nom_original);
        $dossierDestination = "uploads/" . $nom_original;
        if (move_uploaded_file($cheminTemporaire, $dossierDestination)) {
            $nom_fichier = $nom_original;
        } else {
            echo "<p style='color: red;'>Erreur : Impossible de sauvegarder le fichier uploadé.</p>";
        }
    // 2. Sinon, l'utilisateur a-t-il choisi un fichier existant ?
    } elseif (!empty($_POST['file_existant'])) {
        $nom_fichier = $_POST['file_existant'];
    }
    // 3. Sinon, on garde $nom_fichier tel quel (aucun changement)
    // Mise à jour en base (requête préparée)
    $sql_update = "update document set theme=?, titre=?, auteur=?, resume=?, nom_fichier=? where id_document=?";
    $stmt = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt, "sssssi", $theme, $titre, $auteur, $resume, $nom_fichier, $id_document);
    mysqli_stmt_execute($stmt) or die(mysqli_error($conn));
    header("location:liste_document.php");
    exit();
}
?>