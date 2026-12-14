<?php
require_once __DIR__ . '/includes/layout.php';
require_admin();

$msg = null;
$tipoMsg = 'success';
$utenti = [];
$copie = [];

try {
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $inv = trim($_POST['inventario'] ?? '');
        $utente = (int)($_POST['id_utente'] ?? 0);

        try {
            $pdo->beginTransaction();

            // La copia esiste ed è disponibile? La riga resta bloccata fino al commit.
            $st = $pdo->prepare('SELECT stato FROM copia WHERE inventario = ? FOR UPDATE');
            $st->execute([$inv]);
            $stato = $st->fetchColumn();
            if ($stato !== 'disponibile') {
                throw new Exception('Copia non disponibile.');
            }

            // L'utente ha prestiti scaduti?
            $st = $pdo->prepare('SELECT COUNT(*) FROM prestito
                WHERE id_utente = ? AND data_restituzione IS NULL AND data_scadenza < CURDATE()');
            $st->execute([$utente]);
            if ((int)$st->fetchColumn() > 0) {
                throw new Exception("L'utente ha prestiti scaduti.");
            }

            // Tetto di 3 prestiti attivi.
            $st = $pdo->prepare('SELECT COUNT(*) FROM prestito
                WHERE id_utente = ? AND data_restituzione IS NULL');
            $st->execute([$utente]);
            if ((int)$st->fetchColumn() >= 3) {
                throw new Exception('Raggiunto il limite di 3 prestiti.');
            }

            $pdo->prepare('INSERT INTO prestito (inventario, id_utente, data_inizio, data_scadenza)
                VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY))')
                ->execute([$inv, $utente]);
            $pdo->prepare("UPDATE copia SET stato = 'prestito' WHERE inventario = ?")
                ->execute([$inv]);

            $pdo->commit();
            $msg = 'Prestito registrato con scadenza tra 30 giorni.';
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $msg = 'Errore: ' . $ex->getMessage();
            $tipoMsg = 'error';
        }
    }

    $utenti = $pdo->query('SELECT id_utente, cognome, nome, classe FROM utente ORDER BY cognome, nome')->fetchAll();
    $copie = $pdo->query("SELECT c.inventario, l.titolo
        FROM copia c
        JOIN libro l ON l.isbn = c.isbn
        WHERE c.stato = 'disponibile'
        ORDER BY l.titolo, c.inventario")->fetchAll();
} catch (Throwable $ex) {
    $msg = 'Database non ancora collegato. Crea config.php dai dati dell’hosting e importa schema.sql e dati-esempio.sql.';
    $tipoMsg = 'error';
}

page_start('Nuovo prestito', 'prestito');
?>
<section class="form-card wide">
    <p class="eyebrow">Gestione</p>
    <h1>Registra prestito</h1>
    <p>Seleziona una copia disponibile e l’utente. Il sistema controlla disponibilità, prestiti scaduti e limite di tre prestiti attivi.</p>

    <?php flash($msg, $tipoMsg); ?>

    <form method="post">
        <?= csrf_field() ?>
        <label for="inventario">Copia disponibile</label>
        <select id="inventario" name="inventario" required>
            <option value="">Scegli un libro</option>
            <?php foreach ($copie as $copia): ?>
                <option value="<?= e($copia['inventario']) ?>">
                    <?= e($copia['titolo']) ?> · inventario <?= e($copia['inventario']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="id_utente">Utente</label>
        <select id="id_utente" name="id_utente" required>
            <option value="">Scegli un utente</option>
            <?php foreach ($utenti as $u): ?>
                <option value="<?= (int)$u['id_utente'] ?>">
                    <?= e($u['cognome'] . ' ' . $u['nome']) ?><?= $u['classe'] ? ' · ' . e($u['classe']) : '' ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" <?= (!$copie || !$utenti) ? 'disabled' : '' ?>>Registra prestito</button>
    </form>

    <?php if (!$copie || !$utenti): ?>
        <p class="muted">Per provare il modulo servono almeno una copia disponibile e un utente nel database.</p>
    <?php endif; ?>
</section>
<?php page_end(); ?>
