PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    ordre INTEGER DEFAULT 0
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_categorie INTEGER NOT NULL,
    nom VARCHAR(150) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

INSERT INTO categorie (nom, description, image, ordre) VALUES
('Femmes', 'Des détails soignés, du jour au soir.', 'assets/images/women-01.jpg', 1),
('Hommes', 'Des basiques solides et quelques audaces.', 'assets/images/men-02.jpg', 2),
('Enfants', 'Confortable, résistant, prêt pour la récré.', 'assets/images/kid-01.jpg', 3),
('Accessoires', NULL, 'assets/images/baner-right-image-04.jpg', 4);

INSERT INTO produit (id_categorie, nom, prix, image) VALUES
(1, 'New Green Jacket', 75.00, 'assets/images/women-01.jpg'),
(1, 'Classic Dress', 45.00, 'assets/images/women-02.jpg'),
(1, 'Spring Collection', 130.00, 'assets/images/women-03.jpg'),
(2, 'Classic Spring', 120.00, 'assets/images/men-01.jpg'),
(2, 'Air Force 1 X', 90.00, 'assets/images/men-02.jpg'),
(2, 'Love Nana ''20', 150.00, 'assets/images/men-03.jpg'),
(3, 'School Collection', 80.00, 'assets/images/kid-01.jpg'),
(3, 'Summer Cap', 12.00, 'assets/images/kid-02.jpg'),
(3, 'Classic Kid', 30.00, 'assets/images/kid-03.jpg');