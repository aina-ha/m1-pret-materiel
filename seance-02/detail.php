<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

$equipement = false;
$prets = [];

if ($id !== false) {
    $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();
}

if (!$equipement) {
    http_response_code(404);
} else {
    $stmt = $pdo->prepare(
        "SELECT * FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC"
    );

    $stmt->execute(['id' => $id]);
    $prets = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-light border-bottom">
      <div class="container">
        <h1 class="mb-0">
          <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        </h1>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navigation"
                aria-controls="navigation" aria-expanded="false"
                aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
          <div class="navbar-nav">
            <a class="nav-link active" href="liste.php">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">

    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>

      <div class="alert alert-danger">
        Équipement introuvable.
      </div>

    <?php else: ?>

      <div class="card mb-4">
        <div class="card-body">

          <h2>
            <?= e($equipement['reference']) ?> ·
            <?= e($equipement['designation']) ?>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
              <span class="badge text-bg-success">Disponible</span>
            <?php elseif ($equipement['etat'] === 'Prêté'): ?>
              <span class="badge text-bg-warning">Prêté</span>
            <?php else: ?>
              <span class="badge text-bg-danger">En panne</span>
            <?php endif; ?>
          </h2>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary"
               href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">
              Emprunter
            </a>
          <?php endif; ?>

        </div>
      </div>

      <h3>Historique des prêts</h3>

      <?php if (empty($prets)): ?>
        <p>Aucun prêt enregistré.</p>
      <?php else: ?>

        <ul class="list-group">

          <?php foreach ($prets as $pret): ?>

            <li class="list-group-item">
              <strong><?= e($pret['emprunteur']) ?></strong>

              <div>Date de sortie : <?= e($pret['date_sortie']) ?></div>

              <div>Retour prévu : <?= e($pret['date_retour_prevue']) ?></div>

              <?php if ($pret['date_retour_effective'] !== null): ?>
                <div>Retour effectif : <?= e($pret['date_retour_effective']) ?></div>
              <?php else: ?>
                <div>Prêt en cours</div>
              <?php endif; ?>

              <?php if (!empty($pret['remarques'])): ?>
                <div>Remarques : <?= e($pret['remarques']) ?></div>
              <?php endif; ?>

            </li>

          <?php endforeach; ?>

        </ul>

      <?php endif; ?>

    <?php endif; ?>

  </main>

  <footer class="text-center text-muted border-top py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>