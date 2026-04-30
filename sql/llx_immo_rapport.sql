-- Module immorapports (700009) - Rapports et KPIs
-- Configuration des rapports personnalises
CREATE TABLE IF NOT EXISTS llx_immo_rapport_config (
    rowid serial PRIMARY KEY,
    ref varchar(30) NOT NULL UNIQUE,
    label varchar(255),
    entity integer DEFAULT 1,
    type_rapport varchar(50), -- tresorerie, occupation, commercial
    periode varchar(20), -- mensuel, trimestriel, annuel
    filtres text, -- JSON des filtres
    colonnes text, -- JSON colonnes affichees
    graphique smallint DEFAULT 0, -- 0=non, 1=oui
    envoi_auto smallint DEFAULT 0, -- 0=non, 1=oui
    email_destinataires text,
    fk_user_creat integer,
    fk_user_modif integer,
    tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    date_creation datetime DEFAULT CURRENT_TIMESTAMP
);
