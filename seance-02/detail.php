<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail équipement | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-light border-bottom">
      <div class="container">
        <h1 class="mb-0">
          <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        </h1>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navigation"
                aria-controls="navigation" aria-expanded="false"
                aria-label="Afficher la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
          <div class="navbar-nav">
            <a class="nav-link active" href="liste.html">Équipements</a>
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.html">← Retour à la liste</a>

    <div class="card mt-3">
      <div class="card-body">
        <h2>
          VP-001 · Vidéoprojecteur
          <span class="badge text-bg-success">Disponible</span>
        </h2>

        <p>Salle B12 · acheté en 2023</p>

        <a href="formulaire.html" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <h3 class="mt-4">Historique des prêts</h3>

    <ul>
      <li>Rakoto · 12/11 → 14/11</li>
      <li>Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="text-center text-muted border-top py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>