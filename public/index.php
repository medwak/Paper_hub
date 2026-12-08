<?php
require __DIR__ . '/../src/config.php';
foreach (['db', 'helpers', 'sources', 'library', 'actions'] as $f) require __DIR__ . "/../src/$f.php";

if (isset($_GET['file'])) sendPdf((string)$_GET['file']);

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$db = connect();

$message = '';
$results = [];
$field = 'all';
$cat = $sort = '';
$page = 1;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') $message = handlePost($db);

    if (isset($_GET['bibtex'])) {
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="paperhub.bib"');
        $stmt = $db->prepare('SELECT * FROM papers WHERE :id = 0 OR id = :id');
        $stmt->execute(['id' => (int)$_GET['bibtex']]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) echo bibtex($r), "\n";
        exit;
    }

    $q = trim((string)($_GET['q'] ?? ''));
    $field = in_array($_GET['field'] ?? '', ['all', 'ti', 'au', 'abs'], true) ? $_GET['field'] : 'all';
    $cat = (string)($_GET['cat'] ?? '');
    $sort = (string)($_GET['sort'] ?? '');
    $page = max(1, (int)($_GET['page'] ?? 1));

    if ($q !== '' || isset(CATEGORIES[$cat])) {
        // Accept a DOI, doi.org link, arXiv ID or arXiv link
        $doi = preg_replace('#^(https?://(dx\.)?doi\.org/|doi:\s*)#i', '', $q);
        $arxivId = preg_replace('#^(https?://arxiv\.org/(abs|pdf)/|arxiv:\s*)#i', '', $q);
        if (preg_match('#^10\.\d{4,9}/\S+$#', $doi)) {
            $results = lookupDoi($doi);
        } elseif (preg_match('#^(\d{4}\.\d{4,5}|[a-z-]+(\.[A-Z]{2})?/\d{7})(v\d+)?(\.pdf)?$#', $arxivId)) {
            $results = queryArxiv(['id_list' => preg_replace('/\.pdf$/', '', $arxivId)]);
        } else {
            $results = searchArxiv($q, $field, $cat, $sort, $page);
        }
        if (!$results) $message = 'No results.';
    }
} catch (RuntimeException $ex) {
    $message = $ex->getMessage();
}

$filter = trim((string)($_GET['filter'] ?? ''));
$library = listPapers($db, $filter);

require __DIR__ . '/../views/layout.php';
