<?php
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function fetch(string $url): ?string {
    $ctx = stream_context_create(['http' => ['timeout' => 15, 'user_agent' => 'PaperHub/1.0']]);
    $body = @file_get_contents($url, false, $ctx);
    return $body === false ? null : $body;
}

// Uploaded files live outside the web root and are served through ?file=
function paperLink(string $url): string {
    return str_starts_with($url, 'uploads/') ? '?file=' . basename($url) : $url;
}

function sendPdf(string $name): never {
    $path = STORAGE . '/uploads/' . $name;
    if (!preg_match('/^[a-f0-9]{24}\.pdf$/', $name) || !is_file($path)) {
        http_response_code(404);
        exit('File not found.');
    }
    header('Content-Type: application/pdf');
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
}
