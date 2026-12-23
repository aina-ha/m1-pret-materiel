<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$sql = "SELECT etat, COUNT(*) AS nombre
        FROM equipements
        GROUP BY etat";

$resultats = $pdo->query($sql)->fetchAll();

$stats = [
    'Disponible' => 0,
    'Prêté' => 0,
    'En panne' => 0
];

foreach ($resultats as $ligne) {
    $stats[$ligne['etat']] = (int) $ligne['nombre'];
}

$titre = 'Accueil';
$pageActive = 'accueil';

require __DIR__ . '/inc/header.php';
?>

<main class="container my-4">
    <h2>Tableau de bord</h2>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="h5">Disponibles</h3>
                    <p class="text-success fs-3">
                        <?= $stats['Disponible'] ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="h5">Prêtés</h3>
                    <p class="text-warning fs-3">
                        <?= $stats['Prêté'] ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h3 class="h5">En panne</h3>
                    <p class="text-danger fs-3">
                        <?= $stats['En panne'] ?>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <a href="liste.php" class="btn btn-primary">
        Voir les équipements
    </a>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>