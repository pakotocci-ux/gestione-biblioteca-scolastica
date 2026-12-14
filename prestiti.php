<?php
require_once __DIR__ . '/includes/layout.php';

$filtro = $_GET['filtro'] ?? 'attivi';
if (!in_array($filtro, ['tutti', 'attivi', 'scaduti', 'restituiti'], true)) {
    $filtro = 'attivi';
}

$where = match ($filtro) {
    'attivi' => 'p.data_restituzione IS NULL',
    'scaduti' => 'p.data_restituzione IS NULL AND p.data_scadenza < CURDATE()',
    'restituiti' => 'p.data_restituzione IS NOT NULL',
    default => '1 = 1',
};

$prestiti = [];
$errore = null;
try {
    $prestiti = db()->query("SELECT p.id_prestito, p.inventario, p.data_inizio, p.data_scadenza,
            p.data_restituzione, l.titolo, u.nome, u.cognome, u.classe,
            DATEDIFF(CURDATE(), p.data_scadenza) AS giorni_ritardo
        FROM prestito p
        JOIN copia c ON c.inventario = p.inventario
        JOIN libro l ON l.isbn = c.isbn
        JOIN utente u ON u.id_utente = p.id_utente
        WHERE $where
        ORDER BY p.data_restituzione IS NOT NULL, p.data_scadenza, p.id_prestito DESC")->fetchAll();
} catch (Throwable $ex) {
    $errore = 'Impossibile leggere i prestiti. Controlla la configurazione del database.';
}

page_start('Prestiti', 'prestiti');
?>
<section class="page-title">
    <p class="eyebrow">Gestione</p>
    <h1>Prestiti</h1>
    <p>Controlla prestiti attivi, scadenze e restituzioni.</p>
</section>

<nav class="filters" aria-label="Filtra prestiti">
    <?php foreach (['attivi' => 'Attivi', 'scaduti' => 'Scaduti', 'restituiti' => 'Restituiti', 'tutti' => 'Tutti'] as $key => $label): ?>
        <a class="<?= $filtro === $key ? 'active' : '' ?>" href="prestiti.php?filtro=<?= e($key) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<?php flash($_GET['msg'] ?? null); ?>
<?php flash($errore, 'error'); ?>

<section class="panel">
    <?php if (!$prestiti && !$errore): ?>
        <p class="empty">Nessun prestito in questa categoria.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Libro</th><th>Utente</th><th>Inventario</th><th>Inizio</th><th>Scadenza</th><th>Stato</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($prestiti as $p): ?>
                <?php $scaduto = !$p['data_restituzione'] && (int)$p['giorni_ritardo'] > 0; ?>
                <tr>
                    <td><strong><?= e($p['titolo']) ?></strong></td>
                    <td><?= e($p['cognome'] . ' ' . $p['nome']) ?><?= $p['classe'] ? ' · ' . e($p['classe']) : '' ?></td>
                    <td><?= e($p['inventario']) ?></td>
                    <td><?= e(data_it($p['data_inizio'])) ?></td>
                    <td><?= e(data_it($p['data_scadenza'])) ?></td>
                    <td>
                        <?php if ($p['data_restituzione']): ?>
                            <span class="badge neutral">Restituito <?= e(data_it($p['data_restituzione'])) ?></span>
                        <?php elseif ($scaduto): ?>
                            <span class="badge ko">Scaduto da <?= (int)$p['giorni_ritardo'] ?> giorni</span>
                        <?php else: ?>
                            <span class="badge ok">Attivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$p['data_restituzione']): ?>
                        <form method="post" action="restituisci.php" data-confirm="Confermi la restituzione di questo libro?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_prestito" value="<?= (int)$p['id_prestito'] ?>">
                            <button class="small" type="submit">Restituisci</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php page_end(); ?>
