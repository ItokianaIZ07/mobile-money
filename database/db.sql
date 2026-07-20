CREATE TABLE bareme(
    id INTEGER PRIMARY KEY,
    montant_min INTEGER UNIQUE,
    montant_max INTEGER UNIQUE,
    frais REAL
);

CREATE TABLE compte(
    id INTEGER PRIMARY KEY,
    numero TEXT UNIQUE,
    solde REAL
);

CREATE TABLE numeroPrefix(
    id INTEGER PRIMARY KEY,
    prefix TEXT UNIQUE
);

CREATE TABLE typeMouvement(
    id INTEGER PRIMARY KEY,
    type TEXT UNIQUE
);

CREATE TABLE historique (
    id INTEGER PRIMARY KEY,
    montant REAL NOT NULL,
    idTypeMouvement INTEGER,
    idSource INTEGER,
    idDestinataire INTEGER,
    type TEXT NOT NULL CHECK (type IN ('DEBIT', 'CREDIT')),
    date DATETIME,
    FOREIGN KEY (idTypeMouvement) REFERENCES typeMouvement(id),
    FOREIGN KEY (idSource) REFERENCES compte(id),
    FOREIGN KEY (idDestinataire) REFERENCES compte(id)
);