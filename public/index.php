<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
require_once __DIR__ . '/../lib/Repository.php';
start_session();
$query = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'title';
if ($sort) { set_cookie('sort', $sort); }
$user = Authenticator::user();
$books = Repository::search(null, $query, $sort);
include __DIR__ . '/top.php';
?>
<section class="card">
    <form method="get" class="card">
        <h2>Pretraga i sortiranje</h2>
        <div class="row">
            <input type="text" name="q" placeholder="Naslov/autor" value="<?php echo xss($query); ?>">
            <select name="sort">
                <?php foreach (['title'=>'Naslov','author'=>'Autor','year'=>'Godina','created_at'=>'Datum unosa'] as $key=>$val): ?>
                    <option value="<?php echo xss($key); ?>" <?php echo $key===$sort?'selected':''; ?>><?php echo xss($val); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="right">
            <input type="submit" value="Primeni">
        </div>
    </form>
</section>

<section class="bar">
    <h2>Knjige</h2>
    <div class="list">
        <?php foreach ($books as $book): ?>
            <article class="book">
                <?php if ($book['cover_url']): ?>
                    <img src="<?php echo xss($book['cover_url']); ?>" alt="<?php echo xss($book['title']); ?>">
                <?php endif; ?>
                <h3><?php echo xss($book['title']); ?></h3>
                <p class="muted"><?php echo xss($book['author']); ?><?php if ($book['year']): ?> • <?php echo xss((string)$book['year']); ?><?php endif; ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>