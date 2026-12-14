# Gestione biblioteca scolastica

Progetto web per registrare i prestiti di una biblioteca scolastica e interrogare il relativo database MySQL.

## Funzionalità

La pagina `prestito.php` permette di registrare un nuovo prestito inserendo il codice inventario della copia e selezionando l'utente.

Prima di registrare il prestito, il programma verifica che:

- la copia esista e sia disponibile;
- l'utente non abbia prestiti scaduti e non restituiti;
- l'utente non abbia già raggiunto il limite di tre prestiti attivi.

Se i controlli sono superati, il prestito viene registrato con scadenza dopo 30 giorni e lo stato della copia viene aggiornato a `prestito`. Le operazioni sono eseguite all'interno di una transazione.

## Database

Il file [`database/schema.sql`](database/schema.sql) crea le tabelle del database:

- `autore`
- `libro`
- `scrive`
- `copia`
- `utente`
- `prestito`

Lo schema definisce chiavi primarie, chiavi esterne, vincoli `CHECK`, valori obbligatori e stato delle copie.

## Query SQL

Il file [`database/query_biblioteca.sql`](database/query_biblioteca.sql) contiene query per:

1. elencare i libri di un autore e contare le copie disponibili;
2. individuare i prestiti scaduti e non ancora restituiti, con i giorni di ritardo;
3. trovare i cinque libri più prestati nell'anno scolastico 2026/27;
4. calcolare la media dei prestiti per studente, suddivisa per classe.

## Struttura del progetto

```text
gestione-biblioteca-scolastica/
├── prestito.php
├── README.md
└── database/
    ├── schema.sql
    └── query_biblioteca.sql
```

## Tecnologie utilizzate

- PHP con PDO
- HTML
- SQL
- MySQL

## Requisiti

Per eseguire il progetto servono:

- un server web con PHP, per esempio Apache tramite XAMPP;
- un database MySQL chiamato `biblioteca`.

Dopo aver creato e selezionato il database `biblioteca`, importare prima `database/schema.sql` per creare le tabelle. Le query in `database/query_biblioteca.sql` possono essere eseguite successivamente, dopo aver inserito i dati.

La connessione presente in `prestito.php` è configurata per un ambiente locale:

```text
Host: localhost
Database: biblioteca
Utente: root
Password: vuota
```

Prima di pubblicare o utilizzare il progetto in un ambiente reale, modificare le credenziali e non inserire password reali nel repository GitHub.
