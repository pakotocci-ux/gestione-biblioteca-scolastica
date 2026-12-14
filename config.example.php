<?php
// Copia questo file con il nome config.php e inserisci i dati forniti
// dall'hosting. Non caricare config.php su GitHub: contiene la password.

define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_NAME', 'if0_XXXXXXXX_biblioteca');
define('DB_USER', 'if0_XXXXXXXX');
define('DB_PASS', 'INSERISCI_LA_PASSWORD_DEL_DATABASE');

// Facoltativo ma consigliato per un sito pubblico.
// Genera l'hash con password_hash('la-tua-password', PASSWORD_DEFAULT)
// e incollalo qui. Se resta vuoto, registrazione e restituzione sono
// accessibili a chiunque: usalo solo per una dimostrazione con dati finti.
define('ADMIN_PASSWORD_HASH', '');
