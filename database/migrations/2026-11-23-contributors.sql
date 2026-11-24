-- Timpla contributor accounts and recipe ownership.
-- Back up your database before running this once against an existing Timpla database.
CREATE TABLE contributors (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 display_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

ALTER TABLE recipes
 ADD COLUMN created_by BIGINT UNSIGNED NULL AFTER is_sample,
 ADD INDEX recipe_creator(created_by),
 ADD CONSTRAINT fk_recipes_created_by
   FOREIGN KEY (created_by) REFERENCES contributors(id) ON DELETE SET NULL;
