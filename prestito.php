<?php
$pdo = new PDO("mysql:host=localhost;dbname=biblioteca;charset=utf8mb4",
               "root", "", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inv = trim($_POST["inventario"]);
    $utente = (int)$_POST["id_utente"];
    try {
        $pdo->beginTransaction();

        // la copia esiste ed è disponibile? (riga bloccata fino al commit)
        $st = $pdo->prepare("SELECT stato FROM copia WHERE inventario = ? FOR UPDATE");
        $st->execute([$inv]);
        $stato = $st->fetchColumn();
        if ($stato !== "disponibile") throw new Exception("Copia non disponibile.");

        // l'utente ha prestiti scaduti?
        $st = $pdo->prepare("SELECT COUNT(*) FROM prestito
              WHERE id_utente = ? AND data_restituzione IS NULL AND data_scadenza < CURDATE()");
        $st->execute([$utente]);
        if ($st->fetchColumn() > 0) throw new Exception("L'utente ha prestiti scaduti.");

        // tetto di 3 prestiti attivi
        $st = $pdo->prepare("SELECT COUNT(*) FROM prestito
              WHERE id_utente = ? AND data_restituzione IS NULL");
        $st->execute([$utente]);
        if ($st->fetchColumn() >= 3) throw new Exception("Raggiunto il limite di 3 prestiti.");

        $pdo->prepare("INSERT INTO prestito (inventario, id_utente, data_inizio, data_scadenza)
                       VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY))")
            ->execute([$inv, $utente]);
        $pdo->prepare("UPDATE copia SET stato = 'prestito' WHERE inventario = ?")
            ->execute([$inv]);

        $pdo->commit();
        $msg = "Prestito registrato.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $msg = "Errore: " . htmlspecialchars($e->getMessage());
    }
}
$utenti = $pdo->query("SELECT id_utente, cognome, nome FROM utente ORDER BY cognome")->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head><meta charset="utf-8"><title>Nuovo prestito</title></head>
<body>
<h1>Registra prestito</h1>
<p><?= $msg ?></p>
<form method="post">
  <label>Codice inventario <input name="inventario" required></label><br>
  <label>Utente
    <select name="id_utente">
      <?php foreach ($utenti as $u): ?>
        <option value="<?= $u['id_utente'] ?>">
          <?= htmlspecialchars($u['cognome'] . ' ' . $u['nome']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </label><br>
  <button type="submit">Registra</button>
</form>
</body>
</html>
