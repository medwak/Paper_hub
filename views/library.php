<h2>Library (<?= count($library) ?>)</h2>
<form>
    <input name="filter" placeholder="Filter by title or author" value="<?= e($filter) ?>">
    <button>Filter</button>
</form>
<p><a href="?bibtex=0">Export all as BibTeX</a></p>
<?php foreach ($library as $r):
    $versions = listVersions($db, (int)$r['id']);
?>
<div class="paper">
    <a href="<?= e(paperLink($r['url'])) ?>" target="_blank" rel="noopener"><?= e($r['title']) ?></a><br>
    <small>PH-<?= (int)$r['id'] ?> &middot; <?= e($r['authors']) ?> (<?= e($r['year']) ?>) <?= e($r['category']) ?> <?= e($r['doi']) ?></small><br>
    <a href="?bibtex=<?= (int)$r['id'] ?>">Cite (BibTeX)</a>
    <?php if ($r['abstract']): ?>
    <details><summary>Abstract</summary><p><?= e($r['abstract']) ?></p></details>
    <?php endif ?>
    <?php if ($versions): ?>
    <details><summary>Read here</summary><iframe src="<?= e(paperLink($r['url'])) ?>" loading="lazy" title="PDF reader"></iframe></details>
    <details><summary>Versions (<?= count($versions) ?>)</summary>
        <?php foreach ($versions as $v): ?>
        <a href="<?= e(paperLink($v['url'])) ?>" target="_blank">v<?= (int)$v['version'] ?></a> <small><?= e($v['created_at']) ?> UTC</small><br>
        <?php endforeach ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="revise">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <input type="file" name="pdf" accept="application/pdf" required>
            <button>Add new version</button>
        </form>
    </details>
    <?php endif ?>
    <form method="post" data-confirm="Delete this paper and its files?">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <button>Delete</button>
    </form>
</div>
<?php endforeach ?>
