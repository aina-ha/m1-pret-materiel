<?php

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary'
    };
}

function url(string $chemin = '/', array $parametres = []): string
{
    $adresse = '/' . ltrim($chemin, '/');

    if (!empty($parametres)) {
        $adresse .= '?' . http_build_query($parametres);
    }

    return $adresse;
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();

    require RACINE . '/templates/' . $gabarit . '.php';

    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin, int $code = 303): void
{
    header('Location: ' . url($chemin), true, $code);
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'code' => $code,
        'message' => $message
    ], 'Erreur');

    exit;
}
