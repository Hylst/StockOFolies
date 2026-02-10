-- ============================================================================
-- Script d'insertion de données factices - Stock'o Folie
-- ============================================================================

-- Désactiver temporairement les vérifications de clés étrangères
SET FOREIGN_KEY_CHECKS = 0;

-- Vider les tables existantes
TRUNCATE TABLE movements;
TRUNCATE TABLE products_categories;
TRUNCATE TABLE products;
TRUNCATE TABLE categories;
TRUNCATE TABLE users;

-- Réactiver les vérifications
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- INSERTION DES CATÉGORIES
-- ============================================================================

-- Catégories principales (sans parent)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Électronique', NULL),
('Informatique', NULL),
('Maison & Jardin', NULL),
('Sport & Loisirs', NULL),
('Alimentation', NULL),
('Mode & Vêtements', NULL),
('Livres & Culture', NULL),
('Automobile', NULL),
('Bricolage', NULL),
('Jeux & Jouets', NULL);

-- Sous-catégories d'Électronique (parent_id = 1)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Smartphones', 1),
('Tablettes', 1),
('Audio & Hi-Fi', 1),
('TV & Vidéo', 1),
('Appareils photo', 1);

-- Sous-catégories d'Informatique (parent_id = 2)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Ordinateurs portables', 2),
('Ordinateurs fixes', 2),
('Accessoires PC', 2),
('Imprimantes', 2),
('Réseaux', 2);

-- Sous-catégories de Maison & Jardin (parent_id = 3)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Électroménager', 3),
('Cuisine', 3),
('Décoration', 3),
('Mobilier', 3),
('Jardin', 3);

-- Sous-catégories de Sport & Loisirs (parent_id = 4)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Fitness', 4),
('Cyclisme', 4),
('Sports nautiques', 4),
('Sports d\'hiver', 4),
('Camping', 4);

-- Sous-catégories d'Alimentation (parent_id = 5)
INSERT INTO categories (ctg_name, ctg_parent_id) VALUES
('Boissons', 5),
('Snacks & Confiseries', 5),
('Épicerie salée', 5),
('Épicerie sucrée', 5),
('Produits frais', 5);

-- ============================================================================
-- INSERTION DES UTILISATEURS
-- ============================================================================
-- Mot de passe par défaut pour tous : "Password123!"
-- Hash généré avec : password_hash('Password123!', PASSWORD_DEFAULT)

INSERT INTO users (usr_firstname, usr_lastname, usr_email, usr_password, usr_admin) VALUES
-- Administrateurs
('Admin', 'Système', 'admin@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Sophie', 'Durand', 'sophie.durand@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Marc', 'Lefebvre', 'marc.lefebvre@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),

-- Utilisateurs standard
('Jean', 'Dupont', 'jean.dupont@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Marie', 'Martin', 'marie.martin@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Pierre', 'Bernard', 'pierre.bernard@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Lucie', 'Petit', 'lucie.petit@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Thomas', 'Robert', 'thomas.robert@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Emma', 'Richard', 'emma.richard@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
('Lucas', 'Moreau', 'lucas.moreau@stockofolie.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);

-- ============================================================================
-- INSERTION DES PRODUITS
-- ============================================================================

-- Produits Électronique / Smartphones
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456789', 'iPhone 15 Pro 128Go Noir', 25),
('3760123456790', 'Samsung Galaxy S24 Ultra 256Go', 18),
('3760123456791', 'Google Pixel 8 Pro 128Go', 12),
('3760123456792', 'Xiaomi 14 Pro 256Go', 30),
('3760123456793', 'OnePlus 12 512Go', 15);

-- Produits Électronique / Tablettes
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456794', 'iPad Pro 12.9" M2 128Go', 10),
('3760123456795', 'Samsung Galaxy Tab S9 Ultra', 8),
('3760123456796', 'Microsoft Surface Pro 9', 14);

-- Produits Informatique / Ordinateurs portables
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456797', 'MacBook Pro 14" M3 512Go', 7),
('3760123456798', 'Dell XPS 15 Intel i7 32Go RAM', 12),
('3760123456799', 'Lenovo ThinkPad X1 Carbon Gen 11', 20),
('3760123456800', 'HP Pavilion Gaming 17" RTX 4060', 15),
('3760123456801', 'ASUS ZenBook 14 OLED', 18);

-- Produits Informatique / Accessoires PC
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456802', 'Souris Logitech MX Master 3S', 45),
('3760123456803', 'Clavier Mécanique Corsair K95 RGB', 30),
('3760123456804', 'Webcam Logitech Brio 4K', 25),
('3760123456805', 'Casque Gaming HyperX Cloud Alpha', 40),
('3760123456806', 'Écran LG UltraGear 27" 144Hz', 12),
('3760123456807', 'Hub USB-C Anker 7 ports', 50),
('3760123456808', 'Disque dur externe Seagate 2To', 35);

-- Produits Maison / Électroménager
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456809', 'Aspirateur Dyson V15 Detect', 8),
('3760123456810', 'Cafetière Nespresso Vertuo Next', 22),
('3760123456811', 'Robot cuiseur Thermomix TM6', 5),
('3760123456812', 'Micro-ondes Samsung 28L', 15);

-- Produits Maison / Cuisine
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456813', 'Set Casseroles Inox Tefal 5 pièces', 18),
('3760123456814', 'Batterie de cuisine Induction', 12),
('3760123456815', 'Blender Vitamix Pro 750', 9),
('3760123456816', 'Couteaux céramique set 4 pièces', 30);

-- Produits Sport / Fitness
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456817', 'Tapis de yoga premium 6mm', 50),
('3760123456818', 'Haltères réglables 20kg (paire)', 25),
('3760123456819', 'Vélo d\'appartement magnétique', 8),
('3760123456820', 'Corde à sauter professionnelle', 60),
('3760123456821', 'Tapis de course électrique', 4);

-- Produits Sport / Camping
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456822', 'Tente 4 places imperméable', 10),
('3760123456823', 'Sac de randonnée 60L', 18),
('3760123456824', 'Sac de couchage -5°C', 22),
('3760123456825', 'Réchaud camping gaz portable', 28);

-- Produits Alimentation / Boissons
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456826', 'Eau minérale Évian 1.5L (pack 6)', 120),
('3760123456827', 'Coca-Cola 33cl (pack 24)', 80),
('3760123456828', 'Jus d\'orange Tropicana 1L', 60),
('3760123456829', 'Café Lavazza grains 1kg', 45),
('3760123456830', 'Thé vert bio Kusmi Tea', 35);

-- Produits Alimentation / Snacks
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456831', 'Chips Lay\'s Nature 150g', 90),
('3760123456832', 'Chocolat Lindt Excellence 70%', 65),
('3760123456833', 'Biscuits Prince Lu 300g', 75),
('3760123456834', 'Céréales Kellogg\'s Corn Flakes', 55);

-- Produits Bricolage
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456835', 'Perceuse-visseuse Bosch 18V', 20),
('3760123456836', 'Set d\'outils Stanley 120 pièces', 15),
('3760123456837', 'Échelle télescopique 3.8m', 8),
('3760123456838', 'Pistolet à colle électrique', 40);

-- Produits Automobile
INSERT INTO products (prd_ean_code, prd_designation, prd_quantity) VALUES
('3760123456839', 'Huile moteur Total 5W30 5L', 35),
('3760123456840', 'Kit de premiers secours auto', 50),
('3760123456841', 'Chargeur de batterie intelligent', 12),
('3760123456842', 'Dashcam Full HD 1080p', 22);

-- ============================================================================
-- LIAISON PRODUITS - CATÉGORIES (products_categories)
-- ============================================================================

-- Smartphones (produits 1-5) - Catégorie Smartphones (11)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(1, 11), (2, 11), (3, 11), (4, 11), (5, 11);

-- Smartphones appartiennent aussi à Électronique (1)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1);

-- Tablettes (produits 6-8) - Catégorie Tablettes (12)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(6, 12), (7, 12), (8, 12);

-- Tablettes appartiennent aussi à Électronique (1)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(6, 1), (7, 1), (8, 1);

-- Ordinateurs portables (produits 9-13) - Catégorie Ordinateurs portables (16)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(9, 16), (10, 16), (11, 16), (12, 16), (13, 16);

-- Ordinateurs portables appartiennent aussi à Informatique (2)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(9, 2), (10, 2), (11, 2), (12, 2), (13, 2);

-- Accessoires PC (produits 14-20) - Catégorie Accessoires PC (18)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(14, 18), (15, 18), (16, 18), (17, 18), (18, 18), (19, 18), (20, 18);

-- Accessoires PC appartiennent aussi à Informatique (2)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(14, 2), (15, 2), (16, 2), (17, 2), (18, 2), (19, 2), (20, 2);

-- Électroménager (produits 21-24) - Catégorie Électroménager (21)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(21, 21), (22, 21), (23, 21), (24, 21);

-- Électroménager appartient aussi à Maison & Jardin (3)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(21, 3), (22, 3), (23, 3), (24, 3);

-- Cuisine (produits 25-28) - Catégorie Cuisine (22)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(25, 22), (26, 22), (27, 22), (28, 22);

-- Cuisine appartient aussi à Maison & Jardin (3)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(25, 3), (26, 3), (27, 3), (28, 3);

-- Fitness (produits 29-33) - Catégorie Fitness (26)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(29, 26), (30, 26), (31, 26), (32, 26), (33, 26);

-- Fitness appartient aussi à Sport & Loisirs (4)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(29, 4), (30, 4), (31, 4), (32, 4), (33, 4);

-- Camping (produits 34-37) - Catégorie Camping (30)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(34, 30), (35, 30), (36, 30), (37, 30);

-- Camping appartient aussi à Sport & Loisirs (4)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(34, 4), (35, 4), (36, 4), (37, 4);

-- Boissons (produits 38-42) - Catégorie Boissons (31)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(38, 31), (39, 31), (40, 31), (41, 31), (42, 31);

-- Boissons appartient aussi à Alimentation (5)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(38, 5), (39, 5), (40, 5), (41, 5), (42, 5);

-- Snacks (produits 43-46) - Catégorie Snacks & Confiseries (32)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(43, 32), (44, 32), (45, 32), (46, 32);

-- Snacks appartient aussi à Alimentation (5)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(43, 5), (44, 5), (45, 5), (46, 5);

-- Bricolage (produits 47-50) - Catégorie Bricolage (9)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(47, 9), (48, 9), (49, 9), (50, 9);

-- Automobile (produits 51-54) - Catégorie Automobile (8)
INSERT INTO products_categories (pcs_product_id, pcs_category_id) VALUES
(51, 8), (52, 8), (53, 8), (54, 8);

-- ============================================================================
-- INSERTION DES MOUVEMENTS DE STOCK
-- ============================================================================

-- Réceptions de commandes (ENTRÉES) - Janvier 2026
INSERT INTO movements (mvt_datetime, mvt_quantity, mvt_product_id, mvt_user_id) VALUES
-- Électronique
('2026-01-10 09:00:00', 30, 1, 1),   -- iPhone 15 Pro
('2026-01-10 09:15:00', 25, 2, 1),   -- Samsung Galaxy S24
('2026-01-11 10:30:00', 15, 3, 2),   -- Google Pixel 8
('2026-01-11 11:00:00', 35, 4, 2),   -- Xiaomi 14 Pro
('2026-01-12 14:00:00', 20, 5, 1),   -- OnePlus 12

-- Informatique
('2026-01-13 08:30:00', 10, 9, 3),   -- MacBook Pro
('2026-01-13 09:00:00', 15, 10, 3),  -- Dell XPS 15
('2026-01-14 10:00:00', 25, 11, 2),  -- Lenovo ThinkPad
('2026-01-14 11:30:00', 50, 14, 1),  -- Souris Logitech
('2026-01-15 13:00:00', 40, 15, 1),  -- Clavier Corsair

-- Maison
('2026-01-16 09:30:00', 10, 21, 4),  -- Dyson V15
('2026-01-16 10:00:00', 25, 22, 4),  -- Nespresso
('2026-01-17 14:30:00', 20, 25, 5),  -- Casseroles Tefal

-- Sport
('2026-01-18 08:00:00', 60, 29, 6),  -- Tapis de yoga
('2026-01-18 09:00:00', 30, 30, 6),  -- Haltères
('2026-01-19 10:30:00', 15, 34, 7),  -- Tente camping

-- Alimentation
('2026-01-20 11:00:00', 150, 38, 8), -- Eau Évian
('2026-01-20 11:30:00', 100, 39, 8), -- Coca-Cola
('2026-01-21 09:00:00', 70, 40, 9),  -- Jus d'orange
('2026-01-21 10:00:00', 100, 43, 9); -- Chips Lay's

-- Ventes et sorties (SORTIES) - Janvier/Février 2026
INSERT INTO movements (mvt_datetime, mvt_quantity, mvt_product_id, mvt_user_id) VALUES
-- Ventes Électronique
('2026-01-22 10:30:00', -5, 1, 4),   -- iPhone vendus
('2026-01-22 14:00:00', -7, 2, 5),   -- Samsung vendus
('2026-01-23 11:00:00', -3, 3, 4),   -- Pixel vendus
('2026-01-24 15:30:00', -5, 4, 6),   -- Xiaomi vendus
('2026-01-25 09:45:00', -5, 5, 7),   -- OnePlus vendus

-- Ventes Informatique
('2026-01-26 10:00:00', -3, 9, 5),   -- MacBook vendus
('2026-01-26 11:30:00', -3, 10, 4),  -- Dell vendus
('2026-01-27 14:00:00', -5, 11, 6),  -- Lenovo vendus
('2026-01-28 09:00:00', -5, 14, 7),  -- Souris vendues
('2026-01-28 10:30:00', -10, 15, 8), -- Claviers vendus

-- Ventes Maison
('2026-01-29 11:00:00', -2, 21, 9),  -- Dyson vendus
('2026-01-29 14:30:00', -3, 22, 4),  -- Nespresso vendus
('2026-01-30 10:00:00', -2, 25, 5),  -- Casseroles vendues

-- Ventes Sport
('2026-01-31 09:30:00', -10, 29, 6), -- Tapis yoga vendus
('2026-01-31 11:00:00', -5, 30, 7),  -- Haltères vendus
('2026-02-01 10:00:00', -5, 34, 8),  -- Tentes vendues

-- Ventes Alimentation
('2026-02-02 09:00:00', -30, 38, 9), -- Eau vendue
('2026-02-02 10:00:00', -20, 39, 4), -- Coca vendu
('2026-02-03 11:00:00', -10, 40, 5), -- Jus vendu
('2026-02-03 14:00:00', -10, 43, 6); -- Chips vendues

-- Réapprovisionnements (ENTRÉES) - Février 2026
INSERT INTO movements (mvt_datetime, mvt_quantity, mvt_product_id, mvt_user_id) VALUES
('2026-02-04 09:00:00', 20, 14, 1),  -- Réappro souris
('2026-02-04 10:00:00', 15, 22, 2),  -- Réappro Nespresso
('2026-02-05 11:00:00', 30, 38, 3),  -- Réappro eau
('2026-02-05 14:00:00', 20, 39, 1),  -- Réappro Coca
('2026-02-06 09:30:00', 10, 29, 2);  -- Réappro tapis yoga

-- Corrections d'inventaire (peuvent être positives ou négatives)
INSERT INTO movements (mvt_datetime, mvt_quantity, mvt_product_id, mvt_user_id) VALUES
('2026-02-07 16:00:00', -2, 30, 1),  -- Correction: 2 haltères endommagés
('2026-02-07 16:15:00', 3, 34, 1),   -- Correction: 3 tentes retrouvées
('2026-02-07 16:30:00', -1, 15, 2),  -- Correction: 1 clavier défectueux
('2026-02-07 17:00:00', 5, 43, 2);   -- Correction: 5 paquets de chips non comptés

