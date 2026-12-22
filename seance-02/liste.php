<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>

    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td>
          <td>Vidéoprojecteur</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>PC-001</td>
          <td>Ordinateur portable</td>
          <td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>IM-001</td>
          <td>Imprimante</td>
          <td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
        <tr>
          <td>TB-001</td>
          <td>Tablette</td>
          <td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-outline-primary btn-sm" href="detail.html">Voir</a></td>
        </tr>
      </tbody>
    </table>
    </div>
  </main>

  <footer class="text-center text-muted border-top py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>