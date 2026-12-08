<h2>Find a paper</h2>
<form>
    <input class="wide" name="q" placeholder="Keywords, DOI, arXiv ID or link" value="<?= e($_GET['q'] ?? '') ?>">
    <select name="field">
        <?php foreach (['all' => 'All fields', 'ti' => 'Title', 'au' => 'Author', 'abs' => 'Abstract'] as $k => $v): ?>
        <option value="<?= $k ?>" <?= $field === $k ? 'selected' : '' ?>><?= $v ?></option>
        <?php endforeach ?>
    </select>
    <select name="cat">
        <option value="">Any category</option>
        <?php foreach (CATEGORIES as $k => $v): ?>
        <option value="<?= e($k) ?>" <?= $cat === $k ? 'selected' : '' ?>><?= e($v) ?></option>
        <?php endforeach ?>
    </select>
    <select name="sort">
        <option value="">Most relevant</option>
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
    </select>
    <button>Search</button>
</form>
<p>New papers:
<?php foreach (CATEGORIES as $k => $v): ?>
    <a href="?cat=<?= e($k) ?>&amp;sort=newest"><?= e($v) ?></a> &middot;
<?php endforeach ?>
</p>
<?php foreach ($results as $r): ?>
<div class="paper">
    <a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e($r['title']) ?></a><br>
    <small><?= e($r['authors']) ?> (<?= e($r['year']) ?>) <?= e($r['category']) ?></small>
    <?php if ($r['abstract']): ?>
    <details><summary>Abstract</summary><p><?= e($r['abstract']) ?></p></details>
    <?php endif ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="save">
        <?php foreach ($r as $k => $v): ?>
        <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
        <?php endforeach ?>
        <button>Save</button>
    </form>
</div>
<?php endforeach ?>

<?php if ($results && ($page > 1 || count($results) === PER_PAGE)): ?>
<p>
    <?php if ($page > 1): ?><a href="?<?= e(http_build_query(['page' => $page - 1] + $_GET)) ?>">Previous</a><?php endif ?>
    Page <?= $page ?>
    <?php if (count($results) === PER_PAGE): ?><a href="?<?= e(http_build_query(['page' => $page + 1] + $_GET)) ?>">Next</a><?php endif ?>
</p>
<?php endif ?>
