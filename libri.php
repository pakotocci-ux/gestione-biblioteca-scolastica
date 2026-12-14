<?php
require_once __DIR__ . '/includes/layout.php';

$q = trim($_GET['q'] ?? '');
$libri = [];
$errore = null;

try {
    $sql = "SELECT l.isbn, l.titolo, l.anno, l.editore, l.genere,
            GROUP_CONCAT(DISTINCT CONCAT(a.nome, ' ', a.cognome) ORDER BY a.cognome SEPARATOR ', ') AS autori,
            COUNT(c.inventario) AS copie_totali,
            COALESCE(SUM(c.stato = 'disponibile'), 0) AS copie_disponibili
        FROM libro l
        LEFT JOIN scrive s ON s.isbn = l.isbn
        LEFT JOIN autore a ON a.id_autore = s.id_autore
        LEFT JOIN copia c ON c.isbn = l.isbn";
    $params = [];
    if ($q !== '') {
        $sql .= " WHERE l.titolo LIKE ? OR l.isbn LIKE ? OR a.nome LIKE ? OR a.cognome LIKE ? OR l.genere LIKE ?";
        $like = '%' . $q . '%';
        $params = [$like, $like, $like, $like, $like];
    }
    $sql .= " GROUP BY l.isbn, l.titolo, l.anno, l.editore, l.genere ORDER BY l.titolo";
    $st = db()->prepare($sql);
    $st->execute($params);
    $libri = $st->fetchAll();
} catch (Throwable $ex) {
    $errore = 'Impossibile leggere il catalogo. Controlla la configurazione del database.';
}

page_start('Catalogo libri', 'libri');
?>
<section class="page-title">
    <p class="eyebrow">Catalogo</p>
    <h1>Libri disponibili</h1>
    <p>Cerca per titolo, autore, ISBN o genere.</p>
</section>

<form class="search" method="get">
    <label for="q">Cerca nel catalogo</label>
    <div>
        <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="Esempio: Calvino">
        <button type="submit">Cerca</button>
        <?php if ($q !== ''): ?><a class="button secondary" href="libri.php">Mostra tutti</a><?php endif; ?>
    </div>
</form>

<?php flash($errore, 'error'); ?>

<?php if (!$libri && !$errore): ?>
    <p class="empty panel">Nessun libro trovato.</p>
<?php else: ?>
<section class="book-grid">
    <?php foreach ($libri as $libro): ?>
        <article class="book-card">
            <div class="book-cover" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($libro['titolo'], 0, 1))) ?></div>
            <div>
                <h2><?= e($libro['titolo']) ?></h2>
                <p class="muted"><?= e($libro['autori'] ?: 'Autore non indicato') ?></p>
                <dl>
                    <div><dt>ISBN</dt><dd><?= e($libro['isbn']) ?></dd></div>
                    <div><dt>Anno</dt><dd><?= e($libro['anno'] ?: '—') ?></dd></div>
                    <div><dt>Genere</dt><dd><?= e($libro['genere'] ?: '—') ?></dd></div>
                    <div><dt>Editore</dt><dd><?= e($libro['editore'] ?: '—') ?></dd></div>
                </dl>
                <p>
                    <span class="badge <?= (int)$libro['copie_disponibili'] > 0 ? 'ok' : 'ko' ?>">
                        <?= (int)$libro['copie_disponibili'] ?> copie disponibili
                    </span>
                    <span class="muted">su <?= (int)$libro['copie_totali'] ?> totali</span>
                </p>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php page_end(); ?>
