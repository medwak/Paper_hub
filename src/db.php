<?php
function connect(): PDO {
    $db = new PDO('sqlite:' . STORAGE . '/papers.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE IF NOT EXISTS papers (
        id INTEGER PRIMARY KEY,
        title TEXT NOT NULL,
        authors TEXT,
        year TEXT,
        doi TEXT,
        url TEXT UNIQUE,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )');

    // Upgrade a database created by the first version
    $have = array_column($db->query('PRAGMA table_info(papers)')->fetchAll(PDO::FETCH_ASSOC), 'name');
    foreach (['abstract', 'category'] as $col) {
        if (!in_array($col, $have)) $db->exec("ALTER TABLE papers ADD COLUMN $col TEXT DEFAULT ''");
    }
    $db->exec('CREATE TABLE IF NOT EXISTS versions (
        paper_id INTEGER, version INTEGER, url TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (paper_id, version)
    )');
    $db->exec("INSERT OR IGNORE INTO versions (paper_id, version, url, created_at)
               SELECT id, 1, url, created_at FROM papers WHERE url LIKE 'uploads/%'
               AND id NOT IN (SELECT paper_id FROM versions)");

    return $db;
}
