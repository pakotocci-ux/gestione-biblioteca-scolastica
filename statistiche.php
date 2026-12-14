<?php
require_once __DIR__ . '/includes/layout.php';

$top = [];
$classi = [];
$scaduti = [];
$errore = null;

try {
    $pdo = db();
    $top = $pdo->query("SELECT l.titolo, COUNT(*) AS n_prestiti
        FROM prestito p
        JOIN copia c ON c.inventario = p.inventario
        JOIN libro l ON l.isbn = c.isbn
        WHERE p.data_inizio BETWEEN '2026-09-01' AND '2027-08-31'
        GROUP BY l.isbn, l.titolo
        ORDER BY n_prestiti DESC, l.titolo
        LIMIT 5")->fetchAll();

    $classi = $pdo->query("SELECT classe, AVG(n) AS media_prestiti
        FROM (
            SELECT u.id_utente, u.classe, COUNT(p.id_prestito) AS n
            FROM utente u
            LEFT JOIN prestito p ON p.id_utente = u.id_utente
            WHERE u.tipo = 'S'
            GROUP BY u.id_utente, u.classe
        ) t
        GROUP BY classe
        ORDER BY classe")->fetchAll();

    $scaduti = $pdo->query("SELECT u.cognome, u.nome, u.email, l.titolo,
            DATEDIFF(CURDATE(), p.data_scadenza) AS giorni_ritardo
        FROM prestito p
        JOIN utente u ON u.id_utente = p.id_utente
        JOIN copia c ON c.inventario = p.inventario
        JOIN libro l ON l.isbn = c.isbn
        WHERE p.data_restituzione IS NULL AND p.data_scadenza < CURDATE()
        ORDER BY giorni_ritardo DESC")->fetchAll();
} catch (Throwable $ex) {
    $errore = 'Impossibile calcolare le statistiche. Controlla la configurazione del database.';
}

page_start('Statistiche', 'statistiche');
?>
<section class="page-title">
    <p class="eyebrow">Analisi</p>
    <h1>Statistiche della biblioteca</h1>
    <p>Libri più prestati, medie per classe e prestiti scaduti.</p>
</section>

<?php flash($errore, 'error'); ?>

<div class="two-columns">
    <section class="panel">
        <h2>5 libri più prestati</h2>
        <p class="muted">Anno scolastico 2026/27</p>
        <?php if (!$top): ?><p class="empty">Nessun dato disponibile.</p><?php endif; ?>
        <ol class="ranking">
            <?php foreach ($top as $row): ?>
                <li><span><?= e($row['titolo']) ?></span><strong><?= (int)$row['n_prestiti'] ?></strong></li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="panel">
        <h2>Media prestiti per classe</h2>
        <?php if (!$classi): ?><p class="empty">Nessun dato disponibile.</p><?php endif; ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Classe</th><th>Media per studente</th></tr></thead>
                <tbody>
                <?php foreach ($classi as $row): ?>
                    <tr><td><?= e($row['classe']) ?></td><td><?= e(number_format((float)$row['media_prestiti'], 2, ',', '.')) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<section class="panel">
    <h2>Prestiti scaduti</h2>
    <?php if (!$scaduti): ?>
        <p class="empty">Nessun prestito scaduto.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Utente</th><th>Email</th><th>Libro</th><th>Ritardo</th></tr></thead>
            <tbody>
            <?php foreach ($scaduti as $row): ?>
                <tr>
                    <td><?= e($row['cognome'] . ' ' . $row['nome']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e($row['titolo']) ?></td>
                    <td><span class="badge ko"><?= (int)$row['giorni_ritardo'] ?> giorni</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php page_end(); ?>
