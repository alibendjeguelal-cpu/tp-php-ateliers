<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';


    if (isset($_POST['id'])) {
        $id = $_POST['id'];
    }
 else {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }
}

$atelier = trouverAtelier($ateliers, $id);
$places = 0;
if ($atelier != null) {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
} else {
    http_response_code(404);
}

$prenom = '';
$nbPlaces = '';
$erreurs = [];
$succes = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $atelier != null && $places > 0) {

    if (isset($_POST['prenom'])) {
        $prenom = trim($_POST['prenom']); // on enlève les espaces autour
    }
    if (isset($_POST['places'])) {
        $nbPlaces = trim($_POST['places']);
    }

    if ($prenom == '') {
        $erreurs[] = 'Veuillez indiquer votre prénom.';
    }

    if (!ctype_digit($nbPlaces)) {
        $erreurs[] = 'Le nombre de places doit être un nombre entier.';
    } else {
        $nb = (int) $nbPlaces;
        if ($nb < 1 || $nb > 3) {
            $erreurs[] = 'Le nombre de places doit être compris entre 1 et 3.';
        } elseif ($nb > $places) {
            $erreurs[] = 'Il reste seulement ' . $places . ' place(s) pour cet atelier.';
        }
    }

    if (count($erreurs) == 0) {
        $succes = true;
    }
}

$titrePage = 'participation';
require PROJECT_ROOT . '/fragments/navbar.php';
?>

<h2>Demande de participation</h2>

<?php if ($atelier == null) { ?>
    <p>Cet atelier n'existe pas.</p>

<?php } elseif ($places == 0) { ?>
    <p>L'atelier <?php echo $atelier['titre']; ?> est complet.</p>

<?php } elseif ($succes) { ?>
    <h3>Récapitulatif</h3>
    <p>Prénom : <?php echo htmlspecialchars($prenom); ?></p>
    <p>Atelier : <?php echo $atelier['titre']; ?></p>
    <p>Places demandées : <?php echo htmlspecialchars($nbPlaces); ?></p>

<?php } else { ?>
    <p>Atelier : <strong><?php echo $atelier['titre']; ?></strong></p>

    <?php if (count($erreurs) > 0) { ?>
        <ul>
            <?php foreach ($erreurs as $erreur) { ?>
                <li><?php echo $erreur; ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <form method="post" action="participation.php">
        <input type="hidden" name="id" value="<?php echo $atelier['id']; ?>">
        <p>
            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" value="<?php echo htmlspecialchars($prenom); ?>">
        </p>
        <p>
            <label for="places">Nombre de places (1 à 3) :</label>
            <input type="text" name="places" id="places" value="<?php echo htmlspecialchars($nbPlaces); ?>">
        </p>
        <p><button type="submit">Envoyer</button></p>
    </form>
<?php } ?>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>