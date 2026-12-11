<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$jour = '';
if (isset($_GET['jour'])) {
    $jour = $_GET['jour'];
}

$ateliersAffiches = [];
$erreurJour = '';

if ($jour == '') {
    $ateliersAffiches = $ateliers;
} elseif ($jour == '1' || $jour == '2') {
    foreach ($ateliers as $atelier) {
        if ($atelier['jour'] == $jour) {
            $ateliersAffiches[] = $atelier;
        }
    }
} else {
    $erreurJour = "Ce jour n'existe pas";
}

$nombreAteliers = count($ateliersAffiches);
$totalPlaces = 0;
foreach ($ateliersAffiches as $atelier) {
    $totalPlaces = $totalPlaces + placesRestantes($atelier['capacite'], $atelier['inscrits']);
}
$texteNombre = "Nombre d'ateliers affichés : " . $nombreAteliers;
$texteTotal = 'Total des places restantes : ' . $totalPlaces;

$atelierDecouvrir = null;
$i = 0;
while ($i < ($ateliersAffiches) && $atelierDecouvrir == null) {
    $a = $ateliersAffiches[$i];
    if (placesRestantes($a['capacite'], $a['inscrits']) > 0) {
        $atelierDecouvrir = $a;
    }
    $i++;
}

$titrePage = 'Programme des ateliers';
require PROJECT_ROOT . '/fragments/navbar.php';
?>

<h2>Programme</h2>

<p>
    <a href="index.php">Tous les jours</a>
    <?php
    for ($j = 1; $j <= 2; $j++) {
        echo ' | <a href="index.php?jour=' . $j . '">Jour ' . $j . '</a>';
    }
    ?>
</p>
<?php if ($erreurJour != '') { ?>
    <p><?php echo $erreurJour; ?></p>
<?php } else  ?>

    <p><?php echo $texteNombre; ?></p>
    <p><?php echo $texteTotal; ?></p>

    <h3>Atelier à découvrir</h3>
    <?php if ($atelierDecouvrir != null) { ?>
        <p><?php echo $atelierDecouvrir['titre']; ?></p>
    <?php } else { ?>
        <p>Aucun atelier.</p>
    <?php } ?>

    <ul>
        <?php foreach ($ateliersAffiches as $atelier) {
            $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
        ?>
            <li>
                <br><?php echo $atelier['titre']; ?></br>
                - Jour <?php echo $atelier['jour']; ?>
                - <?php echo $places; ?> place(s) restante(s)
                (<?php echo statutAtelier($places); ?>)
                <a href="ateliers/detail.php?id=<?php echo $atelier['id']; ?>">Voir la fiche</a>
            </li>
        <?php } ?>
    </ul>
<?php ?>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>