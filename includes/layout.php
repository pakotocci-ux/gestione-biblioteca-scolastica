<?php
require_once __DIR__ . '/auth.php';

function page_start(string $title, string $active = ''): void
{
    $links = [
        'index' => ['index.php', 'Home'],
        'libri' => ['libri.php', 'Catalogo'],
        'prestito' => ['prestito.php', 'Nuovo prestito'],
        'prestiti' => ['prestiti.php', 'Prestiti'],
        'statistiche' => ['statistiche.php', 'Statistiche'],
    ];
    ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Biblioteca scolastica</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">
        <span class="brand-icon" aria-hidden="true">📚</span>
        <span>Biblioteca scolastica</span>
    </a>
    <nav aria-label="Navigazione principale">
        <?php foreach ($links as $key => [$url, $label]): ?>
            <a class="<?= $active === $key ? 'active' : '' ?>" href="<?= e($url) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <?php if (admin_required() && is_admin()): ?>
            <a href="logout.php">Esci</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php if (!admin_required()): ?>
        <div class="notice">Modalità dimostrativa: usa soltanto dati di esempio, non dati reali degli studenti.</div>
    <?php endif; ?>
    <?php
}

function page_end(): void
{
    ?>
</main>
<footer class="site-footer">Gestione biblioteca scolastica · PHP e MySQL</footer>
<script src="assets/app.js"></script>
</body>
</html>
    <?php
}

function flash(?string $message, string $type = 'success'): void
{
    if ($message) {
        echo '<div class="alert ' . e($type) . '">' . e($message) . '</div>';
    }
}
