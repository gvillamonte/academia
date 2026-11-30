-- Esquema inicial de base de datos para Plataforma Academy (API REST)
CREATE DATABASE IF NOT EXISTS `DBAcademiaCip`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `DBAcademiaCip`;

CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT NOT NULL AUTO_INCREMENT,
  `name_user` VARCHAR(120) DEFAULT NULL,
  `email_user` VARCHAR(180) NOT NULL,
  `password_user` VARCHAR(255) DEFAULT NULL,
  `token_user` TEXT DEFAULT NULL,
  `token_exp_user` BIGINT DEFAULT NULL,
  `date_created_user` DATE DEFAULT NULL,
  `date_updated_user` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_email` (`email_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id_category` INT NOT NULL AUTO_INCREMENT,
  `name_category` VARCHAR(120) NOT NULL,
  `date_created_category` DATE DEFAULT NULL,
  `date_updated_category` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id_product` INT NOT NULL AUTO_INCREMENT,
  `id_category_product` INT NOT NULL,
  `name_product` VARCHAR(180) NOT NULL,
  `price_product` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `date_created_product` DATE DEFAULT NULL,
  `date_updated_product` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_product`),
  KEY `idx_products_category` (`id_category_product`),
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`id_category_product`) REFERENCES `categories` (`id_category`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos semilla iniciales (idempotentes)
INSERT IGNORE INTO `categories` (`id_category`, `name_category`, `date_created_category`) VALUES
  (1, 'Programacion', '2026-11-30'),
  (2, 'Diseno Web', '2026-11-30');

INSERT IGNORE INTO `products` (`id_product`, `id_category_product`, `name_product`, `price_product`, `date_created_product`) VALUES
  (1, 1, 'php', 49.90, '2026-11-30'),
  (2, 2, 'photoshop', 39.90, '2026-11-30');

-- Usuarios de prueba (hash compatible con crypt(..., '$2a$07$azybxcags23425sdg23sdfhsd$'))
-- editor@user.com / 123456
-- efrain@academy.com / password123
INSERT IGNORE INTO `users` (`id_user`, `name_user`, `email_user`, `password_user`, `date_created_user`) VALUES
  (1, 'Editor QA', 'editor@user.com', '$2a$07$azybxcags23425sdg23sdeanQZqjaf6Birm2NvcYTNtJw24CsO5uq', '2026-11-30'),
  (2, 'Efrain Portilla', 'efrain@academy.com', '$2a$07$azybxcags23425sdg23sdeNf.9R5EeOb3abpoeWFeR1w3HPlo9K5C', '2026-11-30');
