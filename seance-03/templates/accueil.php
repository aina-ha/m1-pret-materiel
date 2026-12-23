<h2>Tableau de bord</h2>

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h3 class="h5">Disponibles</h3>
                <p class="text-success fs-3">
                    <?= (int) $stats['Disponible'] ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h3 class="h5">Prêtés</h3>
                <p class="text-warning fs-3">
                    <?= (int) $stats['Prêté'] ?>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h3 class="h5">En panne</h3>
                <p class="text-danger fs-3">
                    <?= (int) $stats['En panne'] ?>
                </p>
            </div>
        </div>
    </div>

</div>

<a href="<?= e(url('/equipements')) ?>" class="btn btn-primary">
    Voir les équipements
</a>
