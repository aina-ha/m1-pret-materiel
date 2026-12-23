<p>
    <a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a>
</p>

<div class="card mb-4">
    <div class="card-body">

        <h2>
            <?= e($equipement['reference']) ?> ·
            <?= e($equipement['designation']) ?>

            <span class="badge <?= e(classe_etat($equipement['etat'])) ?>">
                <?= e($equipement['etat']) ?>
            </span>
        </h2>

        <?php if ($equipement['etat'] === 'Disponible'): ?>

            <a class="btn btn-primary"
               href="<?= e(url('/prets/nouveau', [
                   'equipement' => (int) $equipement['id']
               ])) ?>">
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

                    <form method="post"
                          action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                          class="mt-2">

                        <button type="submit" class="btn btn-outline-success btn-sm">
                            Enregistrer le retour
                        </button>

                    </form>

                <?php endif; ?>

                <?php if (!empty($pret['remarques'])): ?>

                    <div>Remarques : <?= e($pret['remarques']) ?></div>

                <?php endif; ?>

            </li>

        <?php endforeach; ?>

    </ul>

<?php endif; ?>
