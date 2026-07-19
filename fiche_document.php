<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:index.php");
    exit();
}
require_once('../connexion_db/conn_db.php');

// Requête pour lister tous les thèmes (pour le <select>)
$sql_theme = "select * from theme";
$query_theme = mysqli_query($conn, $sql_theme) or die(mysqli_error($conn));

// Récupération de l'id du document par GET (doit correspondre au lien : ?id=...)
$id = $_GET['id'];

// Récupération du document à éditer (requête préparée pour éviter l'injection SQL)
$sql_fiche = "select * from document where id_document=?";
$stmt_fiche = mysqli_prepare($conn, $sql_fiche);
mysqli_stmt_bind_param($stmt_fiche, "i", $id);
mysqli_stmt_execute($stmt_fiche);
$query_fiche = mysqli_stmt_get_result($stmt_fiche);
$fiche = mysqli_fetch_array($query_fiche);

if (!$fiche) {
    die("Document introuvable.");
}
extract($fiche);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Formulaire de modification</title>
    <link rel="stylesheet" href="style_form.css">
</head>
<body>

<form method="post" action="modif_doc.php" enctype="multipart/form-data">
    <h2>Modification d'un fichier</h2>

    <div class="field">
        <label>Titre</label>
        <input type="text" name="titre">
    </div>

    <div class="field">
        <label>Auteur</label>
        <input type="text" name="auteur" >
    </div>

    <div class="field">
        <label>Résumé</label>
        <textarea name="resume"></textarea>
    </div>

    <div class="field">
        <label>Thème</label>
        <select name="id_theme">
            <option value="">Sélectionnez</option>
            <?php
            while ($doc = mysqli_fetch_row($query_theme)) {
                echo "<option value='$doc[0]' ";
                echo ($doc[0] == $theme) ? "selected" : "";
                echo ">$doc[1]</option>";
            }
            ?>
        </select>
    </div>
    <div class="field">
        <label>Fichier actuel : <?php echo htmlspecialchars($nom_fichier) ?></label>
    </div>
    <div class="field">
        <label>Ou choisir un fichier déjà présent sur le serveur :</label>
        <select name="file_existant" id="file" style="width: 100%; padding: 5px;">
            <option value="">-- Ne pas changer --</option>
            <?php
            $dir = "uploads/";
            $files = array_diff(scandir($dir), array('.', '..'));
            foreach ($files as $file) {
                $sel = ($file == $nom_fichier) ? "selected" : "";
                echo "<option value='" . htmlspecialchars($file) . "' $sel>" . htmlspecialchars($file) . "</option>";
            }
            ?>
        </select>
    </div>

    <div class="field">
        <input type="hidden" name="id_document" value="<?= $id_document ?>">
        <input id="bouton" type="submit" name="bModif" value="Modifier">
    </div>
</form>
</body>
</html>