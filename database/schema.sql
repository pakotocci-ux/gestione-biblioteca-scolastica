CREATE TABLE autore (
  id_autore INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  cognome VARCHAR(50) NOT NULL
);

CREATE TABLE libro (
  isbn CHAR(13) PRIMARY KEY,
  titolo VARCHAR(200) NOT NULL,
  anno SMALLINT CHECK (anno BETWEEN 1450 AND 2100),
  editore VARCHAR(100),
  genere VARCHAR(50)
);

CREATE TABLE scrive (
  isbn CHAR(13),
  id_autore INT,
  PRIMARY KEY (isbn, id_autore),
  FOREIGN KEY (isbn) REFERENCES libro(isbn) ON DELETE CASCADE,
  FOREIGN KEY (id_autore) REFERENCES autore(id_autore)
);

CREATE TABLE copia (
  inventario VARCHAR(10) PRIMARY KEY,
  isbn CHAR(13) NOT NULL,
  stato ENUM('disponibile','prestito','danneggiata') DEFAULT 'disponibile',
  FOREIGN KEY (isbn) REFERENCES libro(isbn)
);

CREATE TABLE utente (
  id_utente INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  cognome VARCHAR(50) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  tipo CHAR(1) NOT NULL CHECK (tipo IN ('S','D')),
  classe VARCHAR(5),
  CHECK ((tipo='S' AND classe IS NOT NULL) OR tipo='D')
);

CREATE TABLE prestito (
  id_prestito INT AUTO_INCREMENT PRIMARY KEY,
  inventario VARCHAR(10) NOT NULL,
  id_utente INT NOT NULL,
  data_inizio DATE NOT NULL,
  data_scadenza DATE NOT NULL,
  data_restituzione DATE NULL,
  CHECK (data_scadenza > data_inizio),
  FOREIGN KEY (inventario) REFERENCES copia(inventario),
  FOREIGN KEY (id_utente) REFERENCES utente(id_utente)
);
