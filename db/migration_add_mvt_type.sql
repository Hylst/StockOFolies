-- Migration : Ajout de la colonne mvt_type à la table movements
-- Cette colonne permet de distinguer les entrées des sorties de stock

USE stockofolies;

-- Ajout de la colonne mvt_type (ENUM pour limiter aux valeurs 'entree' ou 'sortie')
ALTER TABLE movements 
ADD COLUMN mvt_type ENUM('entree', 'sortie') NOT NULL AFTER mvt_quantity;

-- Vérification
DESCRIBE movements;
