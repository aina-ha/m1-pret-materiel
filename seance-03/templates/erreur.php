<h2>Erreur <?= (int) $code ?></h2>

<div class="alert alert-danger">
    <?= e($message) ?>
</div>

<a href="<?= e(url('/')) ?>" class="btn btn-primary">
    Retour à l'accueil
</a>
