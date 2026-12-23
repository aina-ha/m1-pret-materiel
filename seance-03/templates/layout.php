<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>

    <?php $chemin = chemin_courant(); ?>

    <header>
        <nav class="navbar navbar-expand-md bg-light border-bottom">
            <div class="container">

                <a class="navbar-brand" href="<?= e(url('/')) ?>">
                    <?= e(NOM_APPLICATION) ?>
                </a>

                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navigation"
                        aria-controls="navigation" aria-expanded="false"
                        aria-label="Afficher la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navigation">
                    <div class="navbar-nav">

                        <a class="nav-link <?= $chemin === '/equipements' || str_starts_with($chemin, '/equipements/') ? 'active' : '' ?>"
                           href="<?= e(url('/equipements')) ?>">
                            Équipements
                        </a>

                        <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"
                           href="<?= e(url('/prets/nouveau')) ?>">
                            Nouveau prêt
                        </a>

                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        <?= $contenu ?>
    </main>

    <footer class="text-center text-muted border-top py-3">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
