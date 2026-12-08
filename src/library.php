<?php
function savePaper(PDO $db, array $p): bool {
    $stmt = $db->prepare('INSERT OR IGNORE INTO papers (title, authors, year, doi, url, abstract, category)
                          VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$p['title'], $p['authors'], $p['year'], $p['doi'], $p['url'], $p['abstract'], $p['category']]);
    return $stmt->rowCount() > 0;
}

function storePdf(): string {
    $file = $_FILES['pdf'] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('A PDF is required (check the upload size limit).');
    }
    if ((new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) !== 'application/pdf') {
        throw new RuntimeException('Only PDF files are allowed.');
    }
    if (!is_dir(STORAGE . '/uploads')) mkdir(STORAGE . '/uploads', 0755, true);
    $name = 'uploads/' . bin2hex(random_bytes(12)) . '.pdf';
    if (!move_uploaded_file($file['tmp_name'], STORAGE . '/' . $name)) {
        throw new RuntimeException('Could not store the file.');
    }
    return $name;
}

function bibtex(array $r): string {
    $clean = fn($v) => str_replace(['{', '}', '\\'], '', (string)$v);
    $key = 'paper' . $r['id'] . preg_replace('/\D/', '', (string)$r['year']);
    $out = "@article{" . $key . ",\n";
    $fields = [
        'title'  => $r['title'],
        'author' => str_replace(', ', ' and ', (string)$r['authors']),
        'year'   => $r['year'],
        'doi'    => $r['doi'],
        'url'    => str_starts_with($r['url'], 'http') ? $r['url'] : '',
    ];
    foreach ($fields as $k => $v) if ($v !== '' && $v !== null) $out .= "  $k = {" . $clean($v) . "},\n";
    return $out . "}\n";
}

function listPapers(PDO $db, string $filter): array {
    $stmt = $db->prepare('SELECT * FROM papers WHERE title LIKE :f OR authors LIKE :f OR abstract LIKE :f OR category LIKE :f
                      ORDER BY id DESC');
    $stmt->execute(['f' => "%$filter%"]);
return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function listVersions(PDO $db, int $id): array {
    $stmt = $db->prepare('SELECT * FROM versions WHERE paper_id = ? ORDER BY version DESC');
    $stmt->execute([$id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
