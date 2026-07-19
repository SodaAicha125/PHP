<?php
// --- LOGIQUE DE TÉLÉCHARGEMENT ---
if (isset($_POST['file_to_download']) && !empty($_POST['file_to_download'])) {
    $dir = "uploads/";
    $filename = basename($_POST['file_to_download']);
    $filepath = $dir . $filename;

    if (file_exists($filepath)) {
        if (ob_get_length()) ob_end_clean();
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo "<script>alert('Fichier introuvable.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sélection de fichiers</title>
    <link rel="stylesheet" href="style_download.css">
</head>
<body>

    <div class="container">
        <h1>Téléchargement</h1>
        <form method="POST" action="">
            <label for="file">Choisissez un fichier :</label><br><br>
            
            <select name="file_to_download" id="file" style="width: 100%; padding: 5px;">
                <option value="">-- Sélectionnez un fichier --</option>
                <?php
                $dir = "uploads/";
                $files = array_diff(scandir($dir), array('.', '..'));
                foreach ($files as $file) {
                    echo "<option value='$file'>$file</option>";
                }
                ?>
            </select>
            
            <br><br>
            <button type="submit" style="padding: 10px 20px;">Télécharger</button>
        </form>
    </div>
</body>
</html>