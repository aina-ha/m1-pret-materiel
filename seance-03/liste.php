<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference";

$stmt = $pdo->prepare($sql);
$stmt->execute(['q' => '%' . $q . '%']);

$equipements = $stmt->fetchAll();

$titre = 'Équipements';
$pageActive = 'liste';

require __DIR__ . '/inc/header.php';
?>

<main class="container my-4">

  <h2>Équipements</h2>

  <form method="get" action="liste.php" class="mb-3">
    <div class="input-group">
      <input type="text" name="q" class="form-control"
             placeholder="Rechercher un équipement"
             value="<?= e($q) ?>">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
  </form>

  <?php if (empty($equipements)): ?>

    <p>Aucun équipement</p>

  <?php else: ?>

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

          <?php foreach ($equipements as $eq): ?>

            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td>
                <?php if ($eq['etat'] === 'Disponible'): ?>
                  <span class="badge text-bg-success"><?= e($eq['etat']) ?></span>
                <?php elseif ($eq['etat'] === 'Prêté'): ?>
                  <span class="badge text-bg-warning"><?= e($eq['etat']) ?></span>
                <?php else: ?>
                  <span class="badge text-bg-danger"><?= e($eq['etat']) ?></span>
                <?php endif; ?>
              </td>
              <td>
                <a class="btn btn-outline-primary btn-sm"
                   href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
              </td>
            </tr>

          <?php endforeach; ?>

        </tbody>
      </table>
    </div>

  <?php endif; ?>

</main>

<?php require __DIR__ . '/inc/footer.php'; ?>