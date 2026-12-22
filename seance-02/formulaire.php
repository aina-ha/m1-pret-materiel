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
            <a class="nav-link" href="liste.html">Équipements</a>
            <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <form action="#" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <option value="VP-001">Vidéoprojecteur</option>
          <option value="PC-001">Ordinateur portable</option>
          <option value="IM-001">Imprimante</option>
          <option value="TB-001">Tablette</option>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
      </div>

      <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-muted border-top py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>