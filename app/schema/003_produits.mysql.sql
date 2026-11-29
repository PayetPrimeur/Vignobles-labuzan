CREATE TABLE products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  chateau VARCHAR(20) NOT NULL,
  path VARCHAR(80) NOT NULL,
  name VARCHAR(160) NOT NULL,
  short VARCHAR(80) NOT NULL DEFAULT '',
  short_en VARCHAR(80) NOT NULL DEFAULT '',
  color VARCHAR(10) NOT NULL DEFAULT 'rouge',
  direct_only TINYINT(1) NOT NULL DEFAULT 0,
  position INT NOT NULL DEFAULT 0,
  status VARCHAR(12) NOT NULL DEFAULT 'published',
  created_at DATETIME NOT NULL,
  UNIQUE (chateau, path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO products (slug, chateau, path, name, short, short_en, color, direct_only, position, status, created_at) VALUES
('gravieres-grand-vin-rouge', 'gravieres', 'grand-vin-rouge', 'Château des Gravières Grand Vin Rouge', 'Grand Vin Rouge', 'Grand Vin Red', 'rouge', 0, 1, 'published', '2026-11-29 00:00:00'),
('gravieres-grand-vin-blanc', 'gravieres', 'grand-vin-blanc', 'Château des Gravières Grand Vin Blanc', 'Grand Vin Blanc', 'Grand Vin White', 'blanc', 0, 2, 'published', '2026-11-29 00:00:00'),
('la-grave-singalier', 'gravieres', 'la-grave-singalier', 'La Grave Singalier', 'La Grave Singalier', 'La Grave Singalier', 'rouge', 0, 3, 'published', '2026-11-29 00:00:00'),
('gravea', 'gravieres', 'gravea', 'Gravéa', 'Gravéa', 'Gravéa', 'rouge', 1, 4, 'published', '2026-11-29 00:00:00'),
('martignac-rouge', 'martignac', 'rouge', 'Château Martignac Rouge', 'Martignac Rouge', 'Martignac Red', 'rouge', 0, 1, 'published', '2026-11-29 00:00:00'),
('martignac-blanc', 'martignac', 'blanc', 'Château Martignac Blanc', 'Martignac Blanc', 'Martignac White', 'blanc', 0, 2, 'published', '2026-11-29 00:00:00');
