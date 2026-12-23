<?php

function action_accueil(): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        "SELECT etat, COUNT(*) AS nombre
         FROM equipements
         GROUP BY etat"
    );

    $stmt->execute();

    $stats = [
        'Disponible' => 0,
        'Prêté' => 0,
        'En panne' => 0
    ];

    foreach ($stmt->fetchAll() as $ligne) {
        $stats[$ligne['etat']] = (int) $ligne['nombre'];
    }

    vue('accueil', ['stats' => $stats], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = isset($_GET['q']) && is_string($_GET['q'])
        ? trim($_GET['q']) : '';

    $stmt = $pdo->prepare(
        "SELECT * FROM equipements
         WHERE designation LIKE :q
         ORDER BY reference"
    );

    $stmt->execute(['q' => '%' . $q . '%']);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        "SELECT * FROM equipements WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC"
    );

    $stmt->execute(['id' => $id]);

    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail');
}

function action_formulaire(): void
{
    $valeurs = [
        'emprunteur' => '',
        'email' => '',
        'equipement_id' => valeur($_GET, 'equipement'),
        'date_sortie' => '',
        'date_retour_prevue' => '',
        'remarques' => ''
    ];

    afficher_formulaire($valeurs, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $erreurs = [];

    $valeurs = [
        'emprunteur' => valeur($_POST, 'emprunteur'),
        'email' => valeur($_POST, 'email'),
        'equipement_id' => valeur($_POST, 'equipement_id'),
        'date_sortie' => valeur($_POST, 'date_sortie'),
        'date_retour_prevue' => valeur($_POST, 'date_retour_prevue'),
        'remarques' => valeur($_POST, 'remarques')
    ];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if (!date_valide($valeurs['date_sortie'])) {
        $erreurs[] = "La date de sortie est obligatoire et doit être valide.";
    }

    if (!date_valide($valeurs['date_retour_prevue'])) {
        $erreurs[] = "La date de retour est obligatoire et doit être valide.";
    }

    if (date_valide($valeurs['date_sortie'])
        && date_valide($valeurs['date_retour_prevue'])
        && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {

        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }

    $id = filter_var($valeurs['equipement_id'], FILTER_VALIDATE_INT, [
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

    if (!empty($erreurs)) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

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

            afficher_formulaire($valeurs, $erreurs);
            return;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO prets
            (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
            VALUES
            (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)"
        );

        $stmt->execute([
            'equipement_id' => $id,
            'emprunteur' => $valeurs['emprunteur'],
            'email' => $valeurs['email'],
            'date_sortie' => $valeurs['date_sortie'],
            'date_retour_prevue' => $valeurs['date_retour_prevue'],
            'remarques' => $valeurs['remarques']
        ]);

        $pdo->commit();

        rediriger('/equipements/' . $id);

    } catch (PDOException $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $erreurs[] = "Une erreur est survenue lors de l'enregistrement du prêt.";

        afficher_formulaire($valeurs, $erreurs);
    }
}

function action_retour(int $id): void
{
    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "SELECT * FROM prets WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $pret = $stmt->fetch();

        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable.');
            return;
        }

        if ($pret['date_retour_effective'] !== null) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été rendu.');
            return;
        }

        $stmt = $pdo->prepare(
            "UPDATE prets
             SET date_retour_effective = :date
             WHERE id = :id AND date_retour_effective IS NULL"
        );

        $stmt->execute([
            'date' => date('Y-m-d'),
            'id' => $id
        ]);

        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt a déjà été rendu.');
            return;
        }

        $stmt = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible'
             WHERE id = :id AND etat = 'Prêté'"
        );

        $stmt->execute([
            'id' => $pret['equipement_id']
        ]);

        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            erreur(409, "L'état de cet équipement ne permet pas le retour.");
            return;
        }

        $pdo->commit();

        rediriger('/equipements/' . (int) $pret['equipement_id']);

    } catch (PDOException $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(500, 'Une erreur est survenue lors du retour.');
    }
}

function valeur(array $source, string $cle): string
{
    return isset($source[$cle]) && is_string($source[$cle])
        ? trim($source[$cle]) : '';
}

function date_valide(string $date): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    [$annee, $mois, $jour] = explode('-', $date);

    return checkdate((int) $mois, (int) $jour, (int) $annee);
}

function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare(
        "SELECT * FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    );

    $stmt->execute();

    vue('formulaire', [
        'valeurs' => $valeurs,
        'erreurs' => $erreurs,
        'equipements' => $stmt->fetchAll()
    ], 'Nouveau prêt');
}
