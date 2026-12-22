<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

function valeur(array $source, string $cle): string
{
    return isset($source[$cle]) && is_string($source[$cle])
        ? trim($source[$cle]) : '';
}

function dateValide(string $date): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    [$annee, $mois, $jour] = explode('-', $date);

    return checkdate((int) $mois, (int) $jour, (int) $annee);
}

$emprunteur = '';
$email = '';
$equipement_id = valeur($_GET, 'equipement');
$date_sortie = '';
$date_retour_prevue = '';
$remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = valeur($_POST, 'emprunteur');
    $email = valeur($_POST, 'email');
    $equipement_id = valeur($_POST, 'equipement_id');
    $date_sortie = valeur($_POST, 'date_sortie');
    $date_retour_prevue = valeur($_POST, 'date_retour_prevue');
    $remarques = valeur($_POST, 'remarques');

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if (!dateValide($date_sortie)) {
        $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
    }

    if (!dateValide($date_retour_prevue)) {
        $erreurs[] = "La date de retour est obligatoire et doit être valide.";
    }

    if (dateValide($date_sortie) && dateValide($date_retour_prevue)
        && $date_retour_prevue < $date_sortie) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    $id = filter_var($equipement_id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);

    if ($id === false) {
        $erreurs[] = "Veuillez sélectionner un équipement.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM equipements
             WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute(['id' => $id]);

        if (!$stmt->fetch()) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );

            $stmt->execute(['id' => $id]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est plus disponible.";
            } else {

                $stmt = $pdo->prepare(
                    "INSERT INTO prets
                    (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                    VALUES
                    (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)"
                );

                $stmt->execute([
                    'equipement_id' => $id,
                    'emprunteur' => $emprunteur,
                    'email' => $email,
                    'date_sortie' => $date_sortie,
                    'date_retour_prevue' => $date_retour_prevue,
                    'remarques' => $remarques
                ]);

                $pdo->commit();

                header('Location: detail.php?id=' . $id, true, 303);
                exit;
            }

        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";
        }
    }
}

$equipements = $pdo->query(
    "SELECT * FROM equipements
     WHERE etat = 'Disponible'
     ORDER BY reference"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur"
               class="form-control" value="<?= e($emprunteur) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email"
               class="form-control" value="<?= e($email) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement_id" class="form-select" required>

          <option value="">Choisir un équipement</option>

          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>"
                <?= (string) $eq['id'] === $equipement_id ? 'selected' : '' ?>>
              <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>

        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie"
                 class="form-control" value="<?= e($date_sortie) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label for="date_retour_prevue" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour_prevue" name="date_retour_prevue"
                 class="form-control" value="<?= e($date_retour_prevue) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques"
                  class="form-control" rows="3"><?= e($remarques) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

    </form>
  </main>

  <footer class="text-center text-muted border-top py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>