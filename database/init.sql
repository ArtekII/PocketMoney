PRAGMA foreign_keys = ON;

CREATE TABLE utilisateur(
    id_utilisateur INTEGER PRIMARY KEY,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL
);

CREATE TABLE budget_mensuel(
    id_budget INTEGER PRIMARY KEY,
    id_utilisateur INTEGER NOT NULL,
    date_mois TEXT NOT NULL,
    montant INTEGER NOT NULL CHECK (montant >= 0),
    report_epargne INTEGER NOT NULL DEFAULT 0
        CHECK (report_epargne >= 0),
    cloture INTEGER NOT NULL DEFAULT 0
        CHECK (cloture IN (0, 1)),

    UNIQUE(id_utilisateur, date_mois),

    FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur)
);

CREATE TABLE mouvement_monnaie(
    id_mouvement INTEGER PRIMARY KEY,
    id_budget INTEGER NOT NULL,
    montant INTEGER NOT NULL CHECK (montant <> 0),
    description TEXT,
    date_mouvement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    annulee INTEGER NOT NULL DEFAULT 0
        CHECK (annulee IN (0, 1)),

    FOREIGN KEY (id_budget)
        REFERENCES budget_mensuel(id_budget)
);

CREATE INDEX idx_budget_date
ON mouvement_monnaie(id_budget, date_mouvement);