<?php
// Base de données simulée : ressources avec leurs mots-clés associés
$donnees = [
    "Les Misérables" => [
        "tags" => ["justice", "révolution", "pauvreté", "rédemption"],
        "lien" => "https://fr.wikipedia.org/wiki/Les_Mis%C3%A9rables",
    ],
    "L'Étranger" => [
        "tags" => ["absurde", "solitude", "justice"],
        "lien" => "https://fr.wikipedia.org/wiki/L%27%C3%89tranger_(Camus)",
    ],
    "Le Petit Prince" => [
        "tags" => ["amitié", "voyage", "philosophie"],
        "lien" => "https://fr.wikipedia.org/wiki/Le_Petit_Prince",
    ],
    "Vingt mille lieues sous les mers" => [
        "tags" => ["aventure", "voyage", "science"],
        "lien" => "https://fr.wikipedia.org/wiki/Vingt_Mille_Lieues_sous_les_mers",
    ],
    "Le Malade imaginaire" => [
        "tags" => ["comédie", "satire", "médecine"],
        "lien" => "https://fr.wikipedia.org/wiki/Le_Malade_imaginaire",
    ],
    "La Peste" => [
        "tags" => ["absurde", "solidarité", "épidémie"],
        "lien" => "https://fr.wikipedia.org/wiki/La_Peste_(roman)",
    ],
];

// Extraction de tous les mots-clés uniques (triés)
$motsCles = [];
foreach ($donnees as $oeuvre => $infos) {
    foreach ($infos['tags'] as $tag) {
        $motsCles[$tag] = true;
    }
}
$motsCles = array_keys($motsCles);
sort($motsCles);

// Récupération du mot-clé sélectionné
$motCleChoisi = isset($_GET['motcle']) ? $_GET['motcle'] : '';

// Recherche des œuvres contenant ce mot-clé
$resultats = [];
if ($motCleChoisi !== '' && in_array($motCleChoisi, $motsCles)) {
    foreach ($donnees as $oeuvre => $infos) {
        if (in_array($motCleChoisi, $infos['tags'])) {
            $resultats[] = ["titre" => $oeuvre, "lien" => $infos['lien']];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche par Mot-clé</title>
    <link rel="stylesheet" href="style_mot.css">
</head>
<body>

    <div class="container">
        <h1>Rechercher par mot-clé</h1>

        <form method="GET" action="">
            <label for="motcle-select">Mots-clés disponibles :</label>
            <select name="motcle" id="motcle-select" onchange="this.form.submit()">
                <option value="">-- Sélectionnez un mot-clé --</option>
                <?php foreach ($motsCles as $m): ?>
                    <option value="<?php echo htmlspecialchars($m); ?>"
                        <?php echo ($m === $motCleChoisi) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($m); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <noscript>
                <button type="submit">Rechercher</button>
            </noscript>
        </form>

        <div class="resultats">
            <?php if ($motCleChoisi === ''): ?>
                <p class="aucun">Sélectionnez un mot-clé pour voir les ressources associées.</p>
            <?php elseif (empty($resultats)): ?>
                <p class="aucun">Aucune ressource trouvée pour ce mot-clé.</p>
            <?php else: ?>
                <h2>Résultats pour "<?php echo htmlspecialchars($motCleChoisi); ?>"</h2>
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
