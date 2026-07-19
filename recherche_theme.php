<?php
// Base de données simulée : thèmes + ressources associées
$donnees = [
    "Web Development" => [
        ["titre" => "HTML/CSS avancé", "lien" => "https://developer.mozilla.org/fr/docs/Web/CSS"],
        ["titre" => "Framework Laravel", "lien" => "https://laravel.com/docs"],
        ["titre" => "API REST avec Symfony", "lien" => "https://symfony.com/doc/current/index.html"],
    ],
    "Linux Administration" => [
        ["titre" => "Gestion des services systemd", "lien" => "https://www.freedesktop.org/wiki/Software/systemd/"],
        ["titre" => "Sécurisation SSH", "lien" => "https://www.ssh.com/academy/ssh"],
        ["titre" => "Scripts Bash avancés", "lien" => "https://www.gnu.org/software/bash/manual/"],
    ],
    "Embedded Systems" => [
    ["titre" => "Programmation Arduino", "lien" => "https://www.arduino.cc/reference/en/"],
    ["titre" => "RTOS sur STM32", "lien" => "https://www.freertos.org/"],
    ["titre" => "Protocoles I2C/SPI", "lien" => "https://www.i2c-bus.org/"],
],
    "Video Editing" => [
        ["titre" => "Montage sur DaVinci Resolve", "lien" => "https://www.blackmagicdesign.com/products/davinciresolve"],
        ["titre" => "Étalonnage colorimétrique", "lien" => "https://www.blackmagicdesign.com/products/davinciresolve/color"],
        ["titre" => "Export multi-formats", "lien" => "https://www.blackmagicdesign.com/products/davinciresolve"],
    ],
   "IP Telephony" => [
        ["titre" => "Configuration Asterisk", "lien" => "https://www.asterisk.org/"],
        ["titre" => "Protocole SIP", "lien" => "https://fr.wikipedia.org/wiki/Session_Initiation_Protocol"],
        ["titre" => "Qualité de service (QoS)", "lien" => "https://fr.wikipedia.org/wiki/Qualit%C3%A9_de_service"],
    ],
];

$themes = array_keys($donnees);
$themeChoisi = isset($_GET['theme']) ? $_GET['theme'] : '';
$resultats = [];

if ($themeChoisi !== '' && array_key_exists($themeChoisi, $donnees)) {
    $resultats = $donnees[$themeChoisi];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Sélection de Thèmes</title>
    <link rel="stylesheet" href="style_theme.css">
</head>
<body>

    <div class="container">
        <h1>Choisir un thème</h1>

        <form method="GET" action="">
            <label for="theme-select">Thèmes disponibles :</label>
            <select name="theme" id="theme-select" onchange="this.form.submit()">
                <option value="">-- Sélectionnez un thème --</option>
                <?php foreach ($themes as $t): ?>
                    <option value="<?php echo htmlspecialchars($t); ?>"
                        <?php echo ($t === $themeChoisi) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($t); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <noscript>
                <button type="submit">Rechercher</button>
            </noscript>
        </form>

        <div class="resultats">
            <?php if ($themeChoisi === ''): ?>
                <p class="aucun">Sélectionnez un thème pour voir les ressources associées.</p>
            <?php elseif (empty($resultats)): ?>
                <p class="aucun">Aucun résultat pour ce thème.</p>
            <?php else: ?>
                <h2>Ressources pour "<?php echo htmlspecialchars($themeChoisi); ?>"</h2>
                <ul>
                    <?php foreach ($resultats as $r): ?>
                        <li>
                            <a href="<?php echo htmlspecialchars($r['lien']); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo htmlspecialchars($r['titre']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
