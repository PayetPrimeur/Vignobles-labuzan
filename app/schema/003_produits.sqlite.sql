CREATE TABLE products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL UNIQUE,
  chateau TEXT NOT NULL,
  path TEXT NOT NULL,
  name TEXT NOT NULL,
  short TEXT NOT NULL DEFAULT '',
  short_en TEXT NOT NULL DEFAULT '',
  color TEXT NOT NULL DEFAULT 'rouge',
  direct_only INTEGER NOT NULL DEFAULT 0,
  position INTEGER NOT NULL DEFAULT 0,
  status TEXT NOT NULL DEFAULT 'published',
  created_at TEXT NOT NULL,
  UNIQUE (chateau, path)
);
INSERT INTO products (slug, chateau, path, name, short, short_en, color, direct_only, position, status, created_at) VALUES
('gravieres-grand-vin-rouge', 'gravieres', 'grand-vin-rouge', 'Château des Gravières Grand Vin Rouge', 'Grand Vin Rouge', 'Grand Vin Red', 'rouge', 0, 1, 'published', '2026-11-29 00:00:00'),
('gravieres-grand-vin-blanc', 'gravieres', 'grand-vin-blanc', 'Château des Gravières Grand Vin Blanc', 'Grand Vin Blanc', 'Grand Vin White', 'blanc', 0, 2, 'published', '2026-11-29 00:00:00'),
('la-grave-singalier', 'gravieres', 'la-grave-singalier', 'La Grave Singalier', 'La Grave Singalier', 'La Grave Singalier', 'rouge', 0, 3, 'published', '2026-11-29 00:00:00'),
('gravea', 'gravieres', 'gravea', 'Gravéa', 'Gravéa', 'Gravéa', 'rouge', 1, 4, 'published', '2026-11-29 00:00:00'),
('martignac-rouge', 'martignac', 'rouge', 'Château Martignac Rouge', 'Martignac Rouge', 'Martignac Red', 'rouge', 0, 1, 'published', '2026-11-29 00:00:00'),
('martignac-blanc', 'martignac', 'blanc', 'Château Martignac Blanc', 'Martignac Blanc', 'Martignac White', 'blanc', 0, 2, 'published', '2026-11-29 00:00:00');
