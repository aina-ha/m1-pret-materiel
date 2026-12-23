<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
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
            <a class="nav-link <?= in_array($pageActive, ['liste', 'detail']) ? 'active' : '' ?>" href="liste.php">Équipements</a>
            <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>
