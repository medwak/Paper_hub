<h2>Record your own paper</h2>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <input type="hidden" name="action" value="upload">
    <input class="wide" name="title" placeholder="Title" required>
    <input class="wide" name="authors" placeholder="Authors">
    <input name="year" placeholder="Year">
    <input name="doi" placeholder="DOI (optional)">
    <select name="category">
        <option value="">Category</option>
        <?php foreach (CATEGORIES as $k => $v): ?>
        <option value="<?= e($k) ?>"><?= e($v) ?></option>
        <?php endforeach ?>
    </select>
    <textarea class="wide" name="abstract" rows="4" placeholder="Abstract"></textarea>
    <input type="file" name="pdf" accept="application/pdf" required>
    <button>Record</button>
</form>
