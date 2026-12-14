<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: prestiti.php');
    exit;
}

verify_csrf();
$idPrestito = (int)($_POST['id_prestito'] ?? 0);

try {
    $pdo = db();
    $pdo->beginTransaction();

    $st = $pdo->prepare('SELECT inventario, data_restituzione FROM prestito WHERE id_prestito = ? FOR UPDATE');
    $st->execute([$idPrestito]);
    $prestito = $st->fetch();

    if (!$prestito) {
        throw new Exception('Prestito non trovato.');
    }
    if ($prestito['data_restituzione']) {
        throw new Exception('Questo libro è già stato restituito.');
    }

    $pdo->prepare('UPDATE prestito SET data_restituzione = CURDATE() WHERE id_prestito = ?')
        ->execute([$idPrestito]);
    $pdo->prepare("UPDATE copia SET stato = 'disponibile' WHERE inventario = ?")
        ->execute([$prestito['inventario']]);

    $pdo->commit();
    header('Location: prestiti.php?filtro=restituiti&msg=' . urlencode('Restituzione registrata.'));
} catch (Throwable $ex) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: prestiti.php?msg=' . urlencode('Errore: ' . $ex->getMessage()));
}
exit;
