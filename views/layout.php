<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PaperHub</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/app.js" defer></script>
</head>
<body>
<h1>PaperHub</h1>
<?php if ($message): ?><p class="msg"><?= e($message) ?></p><?php endif ?>

<?php
require __DIR__ . '/search.php';
require __DIR__ . '/upload.php';
require __DIR__ . '/library.php';
?>
</body>
</html>
