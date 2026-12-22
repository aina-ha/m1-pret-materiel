cat > index.php <<'PHP'
<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = 'accueil';

require __DIR__ . '/inc/header.php';
?>

<main class="container my-4">
    <h2>Accueil</h2>
    <p>Bienvenue sur l'application de prêt de matériel.</p>

    <a class="btn btn-primary" href="liste.php">
        Voir les équipements
    </a>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
PHP