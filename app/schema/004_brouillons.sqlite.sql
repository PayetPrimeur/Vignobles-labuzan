CREATE TABLE site_drafts (
  kind TEXT NOT NULL,
  slot TEXT NOT NULL,
  fr TEXT NOT NULL,
  en TEXT NOT NULL,
  validated INTEGER NOT NULL DEFAULT 0,
  file TEXT NOT NULL,
  reset INTEGER NOT NULL DEFAULT 0,
  updated_at TEXT NOT NULL,
  PRIMARY KEY (kind, slot)
);
