<?php
// Base de données simulée : auteurs + leurs œuvres associées (titre + lien)
$donnees = [
    "Victor Hugo" => [
        ["titre" => "Les Misérables", "lien" => "https://fr.wikipedia.org/wiki/Les_Mis%C3%A9rables"],
        ["titre" => "Notre-Dame de Paris", "lien" => "https://fr.wikipedia.org/wiki/Notre-Dame_de_Paris_(roman)"],
        ["titre" => "Les Contemplations", "lien" => "https://fr.wikipedia.org/wiki/Les_Contemplations"],
    ],
    "Albert Camus" => [
        ["titre" => "L'Étranger", "lien" => "https://fr.wikipedia.org/wiki/L%27%C3%89tranger_(Camus)"],
        ["titre" => "La Peste", "lien" => "https://fr.wikipedia.org/wiki/La_Peste_(roman)"],
        ["titre" => "Le Mythe de Sisyphe", "lien" => "https://fr.wikipedia.org/wiki/Le_Mythe_de_Sisyphe"],
    ],
    "Jules Verne" => [
        ["titre" => "Vingt mille lieues sous les mers", "lien" => "https://fr.wikipedia.org/wiki/Vingt_Mille_Lieues_sous_les_mers"],
        ["titre" => "Le Tour du monde en 80 jours", "lien" => "https://fr.wikipedia.org/wiki/Le_Tour_du_monde_en_quatre-vingts_jours"],
        ["titre" => "Voyage au centre de la Terre", "lien" => "https://fr.wikipedia.org/wiki/Voyage_au_centre_de_la_Terre"],
    ],
    "Molière" => [
        ["titre" => "Le Malade imaginaire", "lien" => "https://fr.wikipedia.org/wiki/Le_Malade_imaginaire"],
        ["titre" => "Tartuffe", "lien" => "https://fr.wikipedia.org/wiki/Tartuffe_ou_l%27Imposteur"],
        ["titre" => "L'Avare", "lien" => "https://fr.wikipedia.org/wiki/L%27Avare"],
    ],
    "Antoine de Saint-Exupéry" => [
        ["titre" => "Le Petit Prince", "lien" => "https://fr.wikipedia.org/wiki/Le_Petit_Prince"],
        ["titre" => "Vol de nuit", "lien" => "https://fr.wikipedia.org/wiki/Vol_de_nuit_(roman)"],
        ["titre" => "Terre des hommes", "lien" => "https://fr.wikipedia.org/wiki/Terre_des_hommes_(livre)"],
    ],
];

$auteurs = array_keys($donnees);

// Récupération de l'auteur sélectionné
$auteurChoisi = isset($_GET['auteur']) ? $_GET['auteur'] : '';

// Recherche des œuvres liées à l'auteur choisi
$resultats = [];
if ($auteurChoisi !== '' && array_key_exists($auteurChoisi, $donnees)) {
    $resultats = $donnees[$auteurChoisi];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche par Auteur</title>
    <link rel="stylesheet" href="style_auteur.css">
</head>
<body>

    <div class="container">
        <h1>Rechercher un auteur</h1>

        <form method="GET" action="">
            <label for="auteur-select">Auteurs disponibles :</label>
            <select name="auteur" id="auteur-select" onchange="this.form.submit()">
                <option value="">-- Sélectionnez un auteur --</option>
                <?php foreach ($auteurs as $a): ?>
                    <option value="<?php echo htmlspecialchars($a); ?>"
                        <?php echo ($a === $auteurChoisi) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($a); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <noscript>
                <button type="submit">Rechercher</button>
            </noscript>
        </form>

        <div class="resultats">
            <?php if ($auteurChoisi === ''): ?>
                <p class="aucun">Sélectionnez unauteur pour voir ses œuvres.</p>
            <?php elseif (empty($resultats)): ?>
                <p class="aucun">Aucune œuvre trouvée pour cet auteur.</p>
            <?php else: ?>
                <h2>Œuvres de "<?php echo htmlspecialchars($auteurChoisi); ?>"</h2>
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
