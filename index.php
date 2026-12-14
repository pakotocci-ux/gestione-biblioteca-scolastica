<?php
require_once __DIR__ . '/includes/layout.php';

try {
    $pdo = db();
    $stats = $pdo->query("SELECT
        (SELECT COUNT(*) FROM libro) AS libri,
        (SELECT COUNT(*) FROM copia WHERE stato = 'disponibile') AS copie_disponibili,
        (SELECT COUNT(*) FROM prestito WHERE data_restituzione IS NULL) AS prestiti_attivi,
        (SELECT COUNT(*) FROM prestito WHERE data_restituzione IS NULL AND data_scadenza < CURDATE()) AS prestiti_scaduti,
        (SELECT COUNT(*) FROM utente) AS utenti")->fetch();

    $recenti = $pdo->query("SELECT p.data_inizio, p.data_scadenza, p.data_restituzione,
            l.titolo, u.nome, u.cognome
        FROM prestito p
        JOIN copia c ON c.inventario = p.inventario
        JOIN libro l ON l.isbn = c.isbn
        JOIN utente u ON u.id_utente = p.id_utente
        ORDER BY p.id_prestito DESC
        LIMIT 5")->fetchAll();
    $errore = null;
} catch (Throwable $ex) {
    $stats = ['libri' => 0, 'copie_disponibili' => 0, 'prestiti_attivi' => 0, 'prestiti_scaduti' => 0, 'utenti' => 0];
    $recenti = [];
    $errore = 'Database non ancora collegato. Crea config.php dai dati dell’hosting e importa schema.sql e dati-esempio.sql.';
}

page_start('Home', 'index');
?>
<section class="hero">
    <div>
        <p class="eyebrow">Catalogo e prestiti</p>
        <h1>La biblioteca della scuola, online.</h1>
        <p>Consulta i libri disponibili, registra un prestito e controlla scadenze e statistiche.</p>
        <div class="actions">
            <a class="button" href="libri.php">Vedi il catalogo</a>
            <a class="button secondary" href="prestito.php">Registra un prestito</a>
        </div>
    </div>
    <div class="hero-card" aria-hidden="true">📖</div>
</section>

<?php flash($errore, 'error'); ?>

<section class="stats" aria-label="Statistiche principali">
    <article><strong><?= (int)$stats['libri'] ?></strong><span>Libri in catalogo</span></article>
    <article><strong><?= (int)$stats['copie_disponibili'] ?></strong><span>Copie disponibili</span></article>
    <article><strong><?= (int)$stats['prestiti_attivi'] ?></strong><span>Prestiti attivi</span></article>
    <article><strong><?= (int)$stats['prestiti_scaduti'] ?></strong><span>Prestiti scaduti</span></article>
    <article><strong><?= (int)$stats['utenti'] ?></strong><span>Utenti registrati</span></article>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>Ultimi prestiti</h2>
        <a href="prestiti.php">Vedi tutti</a>
    </div>
    <?php if (!$recenti): ?>
        <p class="empty">Non ci sono ancora prestiti da mostrare.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Libro</th><th>Utente</th><th>Inizio</th><th>Scadenza</th><th>Stato</th></tr></thead>
                <tbody>
                <?php foreach ($recenti as $p): ?>
                    <tr>
                        <td><?= e($p['titolo']) ?></td>
                        <td><?= e($p['cognome'] . ' ' . $p['nome']) ?></td>
                        <td><?= e(data_it($p['data_inizio'])) ?></td>
                        <td><?= e(data_it($p['data_scadenza'])) ?></td>
                        <td><?= $p['data_restituzione'] ? 'Restituito' : 'Attivo' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php page_end(); ?>
