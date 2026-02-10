CREATE TABLE categories(
    ctg_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    ctg_name VARCHAR(60) NOT NULL,
    ctg_parent_id INT NULL,
    CONSTRAINT FK_ctg_parent FOREIGN KEY(ctg_parent_id) REFERENCES categories(ctg_id)
) ENGINE=InnoDB;

CREATE TABLE products(
    prd_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    prd_ean_code CHAR(13) NOT NULL UNIQUE,
    prd_designation VARCHAR(60) NOT NULL,
    prd_quantity INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE products_categories(
    pcs_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    pcs_product_id INT NOT NULL,
    pcs_category_id INT NOT NULL,
    CONSTRAINT FK_pcs_product FOREIGN KEY(pcs_product_id) REFERENCES products(prd_id),
    CONSTRAINT FK_pcs_category FOREIGN KEY(pcs_category_id) REFERENCES categories(ctg_id)
) ENGINE=InnoDB;

CREATE TABLE users(
    usr_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    usr_firstname VARCHAR(160) NOT NULL,
    usr_lastname VARCHAR(160) NOT NULL,
    usr_email VARCHAR(160) NOT NULL UNIQUE,
    usr_password VARCHAR(255) NOT NULL,
    usr_admin TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE movements(
    mvt_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    mvt_datetime DATETIME NOT NULL,
    mvt_quantity INT NOT NULL,
    mvt_type ENUM('entree', 'sortie') NOT NULL,
    mvt_product_id INT NOT NULL,
    mvt_user_id INT NOT NULL,
    CONSTRAINT FK_mvt_product FOREIGN KEY(mvt_product_id) REFERENCES products(prd_id),
    CONSTRAINT FK_mvt_user FOREIGN KEY(mvt_user_id) REFERENCES users(usr_id)
) ENGINE=InnoDB;


