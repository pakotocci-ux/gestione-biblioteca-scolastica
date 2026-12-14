<?php
require_once __DIR__ . '/includes/layout.php';

if (!admin_required() || is_admin()) {
    header('Location: prestito.php');
    exit;
}

$errore = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (password_verify($_POST['password'] ?? '', ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['biblioteca_admin'] = true;
        header('Location: prestito.php');
        exit;
    }
    $errore = 'Password non corretta.';
}

page_start('Accesso amministratore');
?>
<section class="form-card">
    <p class="eyebrow">Area riservata</p>
    <h1>Accesso amministratore</h1>
    <p>La password serve per registrare prestiti e restituzioni.</p>
    <?php flash($errore, 'error'); ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <button type="submit">Accedi</button>
    </form>
</section>
<?php page_end(); ?>
