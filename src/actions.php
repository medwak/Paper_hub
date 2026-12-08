<?php
function handlePost(PDO $db): string {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        throw new RuntimeException('Session expired or file too large. Reload and try again.');
    }
    $action = $_POST['action'] ?? '';
    $p = [];
    foreach (['title', 'authors', 'year', 'doi', 'url', 'abstract', 'category'] as $k) {
        $p[$k] = trim((string)($_POST[$k] ?? ''));
    }
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'save') {
        if (!preg_match('#^https?://#i', $p['url'])) throw new RuntimeException('Invalid link.');
        return savePaper($db, $p) ? 'Saved to library.' : 'Already in your library.';
    } elseif ($action === 'upload') {
        if ($p['title'] === '') throw new RuntimeException('A title is required.');
        $p['url'] = storePdf();
        savePaper($db, $p);
        $new = (int)$db->lastInsertId();
        $db->prepare('INSERT INTO versions (paper_id, version, url) VALUES (?, 1, ?)')->execute([$new, $p['url']]);
        return "Your paper was recorded as PH-$new, version 1.";
    } elseif ($action === 'revise') {
        $stmt = $db->prepare('SELECT MAX(version) FROM versions WHERE paper_id = ?');
        $stmt->execute([$id]);
        $last = (int)$stmt->fetchColumn();
        if (!$last) throw new RuntimeException('Only your uploaded papers can be revised.');
        $url = storePdf();
        $db->prepare('INSERT INTO versions (paper_id, version, url) VALUES (?, ?, ?)')->execute([$id, $last + 1, $url]);
        $db->prepare('UPDATE papers SET url = ? WHERE id = ?')->execute([$url, $id]);
        return 'Version ' . ($last + 1) . ' added.';
    } elseif ($action === 'delete') {
        $stmt = $db->prepare('SELECT url FROM versions WHERE paper_id = ?');
        $stmt->execute([$id]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $f) @unlink(STORAGE . '/' . $f);
        $db->prepare('DELETE FROM versions WHERE paper_id = ?')->execute([$id]);
        $db->prepare('DELETE FROM papers WHERE id = ?')->execute([$id]);
        return 'Deleted.';
    }

    return 'Unknown action.';
}
