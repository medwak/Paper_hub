<?php
function queryArxiv(array $params): array {
    $xml = fetch('https://export.arxiv.org/api/query?' . http_build_query($params));
    if (!$xml || !($feed = @simplexml_load_string($xml))) {
        throw new RuntimeException('Could not reach arXiv. Try again shortly.');
    }
    $out = [];
    foreach ($feed->entry as $entry) {
        if (!str_contains((string)$entry->id, '/abs/')) continue; // error entries
        $authors = [];
        foreach ($entry->author as $a) $authors[] = (string)$a->name;
        $cat = $entry->children('http://arxiv.org/schemas/atom')->primary_category;
        $out[] = [
            'title'    => trim(preg_replace('/\s+/', ' ', (string)$entry->title)),
            'authors'  => implode(', ', $authors),
            'year'     => substr((string)$entry->published, 0, 4),
            'doi'      => '',
            'url'      => str_replace(['http://', '/abs/'], ['https://', '/pdf/'], (string)$entry->id),
            'abstract' => trim(preg_replace('/\s+/', ' ', (string)$entry->summary)),
            'category' => $cat ? (string)$cat->attributes()->term : '',
        ];
    }
    return $out;
}

function searchArxiv(string $q, string $field, string $cat, string $sort, int $page): array {
    $parts = [];
    if ($q !== '') $parts[] = $field . ':"' . str_replace('"', '', $q) . '"';
    if (isset(CATEGORIES[$cat])) $parts[] = "cat:$cat";
    return queryArxiv([
        'search_query' => implode(' AND ', $parts),
        'start'        => ($page - 1) * PER_PAGE,
        'max_results'  => PER_PAGE,
        'sortBy'       => $sort === 'newest' ? 'submittedDate' : 'relevance',
        'sortOrder'    => 'descending',
    ]);
}

function lookupDoi(string $doi): array {
    $path = str_replace('%2F', '/', rawurlencode($doi));
    $json = fetch("https://api.unpaywall.org/v2/$path?email=" . urlencode(CONTACT_EMAIL));
    $d = $json ? json_decode($json, true) : null;
    if (!$d) throw new RuntimeException('DOI lookup failed. Check the DOI and CONTACT_EMAIL.');

    $loc = $d['best_oa_location'] ?? null;
    if (!$loc) throw new RuntimeException('No free legal copy found. Try emailing the author.');

    $authors = array_map(
        fn($a) => $a['raw_author_name'] ?? trim(($a['given'] ?? '') . ' ' . ($a['family'] ?? '')),
        $d['z_authors'] ?? []
    );
    return [[
        'title'   => $d['title'] ?? $doi,
        'authors' => implode(', ', $authors),
        'year'    => $d['year'] ?? '',
        'doi'     => $doi,
        'url'     => $loc['url_for_pdf'] ?? $loc['url'],
        'abstract' => '',
        'category' => '',
    ]];
}
