-- Dati finti per provare il sito. Importare dopo schema.sql.
-- Se si importa una seconda volta, le chiavi duplicate causeranno un errore:
-- è normale, significa che i dati di esempio sono già presenti.

INSERT INTO autore (id_autore, nome, cognome) VALUES
  (1, 'Italo', 'Calvino'),
  (2, 'Alessandro', 'Manzoni'),
  (3, 'Umberto', 'Eco'),
  (4, 'George', 'Orwell'),
  (5, 'J. K.', 'Rowling');

INSERT INTO libro (isbn, titolo, anno, editore, genere) VALUES
  ('9788804678546', 'Il barone rampante', 1957, 'Mondadori', 'Romanzo'),
  ('9788804685223', 'I promessi sposi', 1842, 'Mondadori', 'Romanzo storico'),
  ('9788845292613', 'Il nome della rosa', 1980, 'Bompiani', 'Romanzo storico'),
  ('9788804668233', '1984', 1949, 'Mondadori', 'Distopia'),
  ('9788831003383', 'Harry Potter e la pietra filosofale', 1997, 'Salani', 'Fantasy');

INSERT INTO scrive (isbn, id_autore) VALUES
  ('9788804678546', 1),
  ('9788804685223', 2),
  ('9788845292613', 3),
  ('9788804668233', 4),
  ('9788831003383', 5);

INSERT INTO copia (inventario, isbn, stato) VALUES
  ('INV001', '9788804678546', 'disponibile'),
  ('INV002', '9788804678546', 'prestito'),
  ('INV003', '9788804685223', 'disponibile'),
  ('INV004', '9788845292613', 'disponibile'),
  ('INV005', '9788804668233', 'prestito'),
  ('INV006', '9788831003383', 'disponibile'),
  ('INV007', '9788831003383', 'disponibile'),
  ('INV008', '9788804668233', 'danneggiata');

INSERT INTO utente (id_utente, nome, cognome, email, tipo, classe) VALUES
  (1, 'Giulia', 'Rossi', 'giulia.rossi@example.it', 'S', '4AI'),
  (2, 'Marco', 'Bianchi', 'marco.bianchi@example.it', 'S', '3BI'),
  (3, 'Sara', 'Verdi', 'sara.verdi@example.it', 'S', '5AI'),
  (4, 'Luca', 'Neri', 'luca.neri@example.it', 'D', NULL);

-- Un prestito attivo, uno scaduto e uno già restituito.
INSERT INTO prestito (inventario, id_utente, data_inizio, data_scadenza, data_restituzione) VALUES
  ('INV002', 1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY), NULL),
  ('INV005', 2, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL),
  ('INV003', 3, DATE_SUB(CURDATE(), INTERVAL 60 DAY), DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_SUB(CURDATE(), INTERVAL 35 DAY));
