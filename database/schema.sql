-- MySQL 8; run in a new, empty database. All application timestamps are UTC.
CREATE TABLE owners (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE contributors (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 display_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 slug VARCHAR(140) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE tags (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 slug VARCHAR(140) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE image_assets (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 filename CHAR(32) NOT NULL UNIQUE,
 width INT UNSIGNED NOT NULL,
 height INT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE recipes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL DEFAULT '',
 slug VARCHAR(190) NOT NULL UNIQUE,
 description TEXT NOT NULL,
 story TEXT NOT NULL,
 category_id BIGINT UNSIGNED NULL,
 difficulty ENUM('Easy','Medium','Advanced') NOT NULL DEFAULT 'Easy',
 prep_minutes INT UNSIGNED NOT NULL DEFAULT 0,
 cook_minutes INT UNSIGNED NOT NULL DEFAULT 0,
 rest_minutes INT UNSIGNED NOT NULL DEFAULT 0,
 servings DECIMAL(10,3) NOT NULL DEFAULT 4,
 serving_label VARCHAR(60) NOT NULL DEFAULT 'people',
 cover_image_id BIGINT UNSIGNED NULL,
 cover_alt VARCHAR(250) NOT NULL DEFAULT '',
 focal_x SMALLINT UNSIGNED NOT NULL DEFAULT 50,
 focal_y SMALLINT UNSIGNED NOT NULL DEFAULT 50,
 tips TEXT NOT NULL,
 substitutions TEXT NOT NULL,
 storage_notes TEXT NOT NULL,
 source_name VARCHAR(250) NOT NULL DEFAULT '',
 source_url VARCHAR(2048) NOT NULL DEFAULT '',
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 featured BOOLEAN NOT NULL DEFAULT FALSE,
 is_sample BOOLEAN NOT NULL DEFAULT FALSE,
 created_by BIGINT UNSIGNED NULL,
 version INT UNSIGNED NOT NULL DEFAULT 1,
 published_at DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 FOREIGN KEY(cover_image_id) REFERENCES image_assets(id) ON DELETE RESTRICT,
 FOREIGN KEY(created_by) REFERENCES contributors(id) ON DELETE SET NULL,
 INDEX recipe_creator(created_by),
 INDEX public_date(status,published_at),
 INDEX public_category(status,category_id),
 INDEX updated_index(updated_at)
) ENGINE=InnoDB;
CREATE TABLE recipe_tags (
 recipe_id BIGINT UNSIGNED NOT NULL,
 tag_id BIGINT UNSIGNED NOT NULL,
 PRIMARY KEY(recipe_id,tag_id),
 FOREIGN KEY(recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
 FOREIGN KEY(tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE ingredient_groups (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 recipe_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(120) NOT NULL,
 position INT UNSIGNED NOT NULL,
 FOREIGN KEY(recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
 INDEX group_order(recipe_id,position)
) ENGINE=InnoDB;
CREATE TABLE ingredients (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 group_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(160) NOT NULL,
 quantity DECIMAL(14,6) NULL,
 unit VARCHAR(60) NOT NULL DEFAULT '',
 note VARCHAR(250) NOT NULL DEFAULT '',
 amount_text VARCHAR(120) NOT NULL DEFAULT '',
 position INT UNSIGNED NOT NULL,
 FOREIGN KEY(group_id) REFERENCES ingredient_groups(id) ON DELETE CASCADE,
 INDEX ingredient_order(group_id,position),
 INDEX ingredient_name(name)
) ENGINE=InnoDB;
CREATE TABLE instruction_steps (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 recipe_id BIGINT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL DEFAULT '',
 body TEXT NOT NULL,
 image_id BIGINT UNSIGNED NULL,
 image_alt VARCHAR(250) NOT NULL DEFAULT '',
 timer_seconds INT UNSIGNED NOT NULL DEFAULT 0,
 position INT UNSIGNED NOT NULL,
 FOREIGN KEY(recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
 FOREIGN KEY(image_id) REFERENCES image_assets(id) ON DELETE RESTRICT,
 INDEX step_order(recipe_id,position)
) ENGINE=InnoDB;
CREATE TABLE site_settings (
 setting_key VARCHAR(80) PRIMARY KEY,
 setting_value TEXT NOT NULL
) ENGINE=InnoDB;
INSERT INTO site_settings VALUES
('introduction','A place for everyday favorites, slow weekend cooking, and recipes worth coming back to. Explore the cookbook and find something to make your own.'),
('about','Welcome to my personal cookbook. This is editable starter text: tell visitors about your kitchen, the food you love, and what you enjoy sharing.'),
('about_short','Good food begins with a little curiosity. This cookbook is a growing collection of dishes to cook, save, and share.'),
('hero_image_id','');
