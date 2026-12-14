<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$atelier = null;
if (isset($_GET['id'])) {
    $atelier = trouverAtelier($ateliers, $_GET['id']);
}

if ($atelier == null) {
    http_response_code(404); 
    $titrePage = 'Atelier introuvable';
} else {
    $titrePage = $atelier['titre'];
}

require PROJECT_ROOT . '/fragments/navbar.php';
?>

<?php if ($atelier == null) { ?>
    <p>Désolé, cet atelier n'existe pas.</p>
<?php } else {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
?>
    <h2><?php echo $atelier['titre']; ?></h2>
    <p>Jour : <?php echo $atelier['jour']; ?></p>
    <p>Capacité : <?php echo $atelier['capacite']; ?></p>
    <p>Inscrits : <?php echo $atelier['inscrits']; ?></p>
    <p>Places restantes : <?php echo $places; ?></p>
    <p>Statut : <?php echo statutAtelier($places); ?></p>

    <?php if ($places > 0) { ?>
        <p><a href="participation.php?id=<?php echo $atelier['id']; ?>">Demander à participer</a></p>
    <?php } ?>
<?php } ?>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>
