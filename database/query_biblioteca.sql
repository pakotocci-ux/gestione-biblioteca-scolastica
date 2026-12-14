-- a) libri di un autore, con le copie disponibili
SELECT l.isbn, l.titolo,
       SUM(c.stato = 'disponibile') AS copie_disponibili
FROM autore a
JOIN scrive s ON s.id_autore = a.id_autore
JOIN libro l  ON l.isbn = s.isbn
LEFT JOIN copia c ON c.isbn = l.isbn
WHERE a.cognome = 'Calvino'
GROUP BY l.isbn, l.titolo;

-- b) prestiti scaduti e non restituiti
SELECT u.cognome, u.nome, u.email, l.titolo,
       DATEDIFF(CURDATE(), p.data_scadenza) AS giorni_ritardo
FROM prestito p
JOIN utente u ON u.id_utente = p.id_utente
JOIN copia c  ON c.inventario = p.inventario
JOIN libro l  ON l.isbn = c.isbn
WHERE p.data_restituzione IS NULL
  AND p.data_scadenza < CURDATE()
ORDER BY giorni_ritardo DESC;

-- c) i 5 libri più prestati nell'a.s. 2026/27
SELECT l.titolo, COUNT(*) AS n_prestiti
FROM prestito p
JOIN copia c ON c.inventario = p.inventario
JOIN libro l ON l.isbn = c.isbn
WHERE p.data_inizio BETWEEN '2026-09-01' AND '2027-08-31'
GROUP BY l.isbn, l.titolo
ORDER BY n_prestiti DESC
LIMIT 5;

-- d) media dei prestiti per studente, classe per classe
SELECT classe, AVG(n) AS media_prestiti
FROM (SELECT u.id_utente, u.classe, COUNT(p.id_prestito) AS n
      FROM utente u
      LEFT JOIN prestito p ON p.id_utente = u.id_utente
      WHERE u.tipo = 'S'
      GROUP BY u.id_utente, u.classe) t
GROUP BY classe;
