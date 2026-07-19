<?php
session_start();
if (!isset($_SESSION['login'])) { // Si déjà connecté, on redirige
    header("location:liste_document.php");
    exit();
}

if (isset($_POST['Bconnexion'])) {
    require_once('../connexion_db/conn_db.php');

    // Récupération des données du formulaire
    $login = $_POST['login'];
    $mdp = $_POST['mdp'];
    $mdpHash = sha1($mdp);

    // Requête préparée (sécurisée contre l'injection SQL)
    $sql_admin = "select count(*) as nb from administrateur where login=? and mot_de_passe=?";
    $stmt = mysqli_prepare($conn, $sql_admin);
    mysqli_stmt_bind_param($stmt, "ss", $login, $mdpHash);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $auth = mysqli_fetch_object($result);

    // Authenitification réussi
    if ($auth->nb == 1) {
        $_SESSION['login'] = $login;
        header("location:liste_document.php");
        exit();
    } else {
        echo "<h3 style='text-align:center; color:red'>Login ou mot de passe incorrect</h3>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Authentification</title>
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>
<form method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>">
    <h2>Authentification</h2>
    <div class="field">
        <label>Login</label>
        <input type="text" name="login" required>
    </div>
    <div class="field">
        <label>Mot de passe</label>
        <input type="password" name="mdp" required>
    </div>
    <div class="field">
        <input id="bouton" type="submit" name="Bconnexion" value="Connexion">
    </div>
</form>
</body>
</html>