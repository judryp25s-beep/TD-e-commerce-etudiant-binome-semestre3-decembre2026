CREATE TABLE categorie (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');


CREATE TABLE produit (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT ,
prix REAL ,
description TEXT ,
note INTEGER ,
photo TEXT ,
categorie_id INTEGER 
)
INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES 
('T-shirt', 19.99, 'A comfortable cotton t-shirt.', 4, ' ', 1),
('Jeans', 49.99, 'Stylish denim jeans.', 5, ' ', 1),
('Jacket', 89.99, 'Warm winter jacket.', 4, ' ', 1),
('Dress', 79.99, 'Elegant evening dress.', 5, ' ', 2),
('Skirt', 39.99, 'Casual summer skirt.', 4, ' ', 2),
('Blouse', 29.99, 'Light and airy blouse.', 4, ' ', 2),
(' Hoodie', 29.99, 'Warm hoodie for kids.', 4, ' ', 3),
('Sneakers', 49.99, 'Comfortable sneakers for kids.', 5, ' ', 3),
('T-shirt', 19.99, 'Fun and colorful t-shirt for kids.', 4, ' ', 3);
