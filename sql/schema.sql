CREATE TABLE IF NOT EXISTS categorie (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL
);

-- INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');
INSERT INTO categorie (nom) VALUES ('Student''s');

CREATE TABLE IF NOT EXISTS produit (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL,
prix REAL,
description TEXT,
note INTEGER ENUM[1,2,3,4,5],
photo TEXT,
categorie_id INTEGER
);

-- INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
-- ("New Green Jacket", 75.00, "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiuski smod.", 4, "assets/images/close.png", 1),
-- ("New Blue Jacket", 175.00, "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiuski smod.", 3, "assets/images/close.png", 2),
-- ("New Yellow Jacket", 275.00, "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiuski smod.", 5, "assets/images/close.png", 3);