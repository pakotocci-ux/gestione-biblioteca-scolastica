# Gestione biblioteca scolastica

Sito web PHP/MySQL per consultare il catalogo di una biblioteca scolastica, registrare prestiti e restituzioni e visualizzare statistiche.

## Pagine del sito

- `index.php` — home con numeri principali e ultimi prestiti.
- `libri.php` — catalogo ricercabile per titolo, autore, ISBN o genere, con copie disponibili.
- `prestito.php` — registrazione di un nuovo prestito.
- `prestiti.php` — prestiti attivi, scaduti e restituiti, con pulsante di restituzione.
- `statistiche.php` — libri più prestati, media per classe e prestiti scaduti.
- `login.php` / `logout.php` — accesso amministratore facoltativo per proteggere prestiti e restituzioni.

## Regole dei prestiti

Prima di registrare un prestito, il programma verifica che:

- la copia esista e sia disponibile;
- l'utente non abbia prestiti scaduti e non restituiti;
- l'utente non abbia già raggiunto il limite di tre prestiti attivi.

Se i controlli sono superati, il prestito viene registrato con scadenza dopo 30 giorni e lo stato della copia viene aggiornato a `prestito`. Registrazione e restituzione sono eseguite dentro transazioni.

## Struttura del progetto

```text
gestione-biblioteca-scolastica/
├── index.php
├── libri.php
├── prestito.php
├── prestiti.php
├── restituisci.php
├── statistiche.php
├── login.php
├── logout.php
├── config.example.php
├── .htaccess
├── .gitignore
├── assets/
│   ├── style.css
│   └── app.js
├── includes/
│   ├── auth.php
│   ├── db.php
│   └── layout.php
└── database/
    ├── schema.sql
    ├── dati-esempio.sql
    └── query_biblioteca.sql
```

## Database

`database/schema.sql` crea le tabelle `autore`, `libro`, `scrive`, `copia`, `utente` e `prestito`, con chiavi primarie, chiavi esterne e vincoli.

`database/dati-esempio.sql` inserisce libri, copie, utenti finti e tre prestiti di prova: uno attivo, uno scaduto e uno restituito.

`database/query_biblioteca.sql` contiene query per:

1. elencare i libri di un autore e contare le copie disponibili;
2. individuare i prestiti scaduti e non ancora restituiti, con i giorni di ritardo;
3. trovare i cinque libri più prestati nell'anno scolastico 2026/27;
4. calcolare la media dei prestiti per studente, suddivisa per classe.

## Pubblicazione gratuita su InfinityFree

GitHub Pages non può eseguire PHP e MySQL: il repository contiene il codice, mentre il sito funzionante va pubblicato su un hosting PHP/MySQL come InfinityFree.

1. Crea un account InfinityFree e un sottodominio gratuito.
2. Nel pannello InfinityFree crea un database MySQL e annota host, nome database, utente e password.
3. Apri phpMyAdmin, seleziona il database appena creato e importa prima `database/schema.sql`, poi `database/dati-esempio.sql`.
4. Copia `config.example.php` con il nome `config.php`.
5. In `config.php` inserisci host, nome database, utente e password forniti da InfinityFree.
6. Carica nella cartella `htdocs` tutti i file e le cartelle del progetto, compreso il nuovo `config.php`. La cartella `database` può restare nel repository; non è necessario caricarla sul sito.
7. Apri l'indirizzo del sottodominio: deve comparire la home della biblioteca.

Non caricare mai `config.php` su GitHub: contiene la password del database. Il file `.gitignore` serve proprio a escluderlo.

## Protezione delle operazioni

In `config.php` è possibile impostare `ADMIN_PASSWORD_HASH`. Se è valorizzato, registrazione dei prestiti e restituzioni richiedono la password amministratore. Se resta vuoto, il sito funziona in modalità dimostrativa e chiunque può usare quelle operazioni: in quel caso vanno usati solo dati finti.

Per generare l'hash si può usare PHP:

```php
echo password_hash('la-tua-password', PASSWORD_DEFAULT);
```

## Uso in locale

Servono un server web con PHP, per esempio XAMPP, e un database MySQL chiamato `biblioteca`. Senza `config.php`, il progetto usa i valori locali predefiniti:

```text
Host: localhost
Database: biblioteca
Utente: root
Password: vuota
```

Dopo aver creato e selezionato il database `biblioteca`, importare `database/schema.sql` e, se si vuole provare subito il sito, `database/dati-esempio.sql`.

## Tecnologie utilizzate

- PHP con PDO
- HTML e CSS
- JavaScript
- SQL e MySQL

## Copyright e utilizzo

© 2026 Pasquale Tocci. Tutti i diritti riservati. Il codice è pubblicato esclusivamente per consultazione e presentazione del portfolio; copia, modifica, distribuzione e riutilizzo richiedono autorizzazione scritta. Vedi il file LICENSE.
