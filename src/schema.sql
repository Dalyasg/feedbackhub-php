CREATE TABLE IF NOT EXISTS responses (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  course     TEXT    NOT NULL,
  content    INTEGER NOT NULL CHECK (content  BETWEEN 1 AND 5),
  trainer    INTEGER NOT NULL CHECK (trainer  BETWEEN 1 AND 5),
  practice   INTEGER NOT NULL CHECK (practice BETWEEN 1 AND 5),
  platform   INTEGER NOT NULL CHECK (platform BETWEEN 1 AND 5),
  comment    TEXT,
  created_at TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_course ON responses(course);
