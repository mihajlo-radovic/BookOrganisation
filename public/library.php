<?php
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/Authenticator.php';
require_once __DIR__ . '/../lib/Repository.php';
$user = Authenticator::requireLogin();
$query = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? ($_COOKIE['sort'] ?? 'title');
$books = Repository::search($user['id'], $query, $sort);
include __DIR__ . '/top.php';
?>
<section class="card">
    <h2>Moje knjige</h2>
    <form method="get" class="card">
        <div class="row">
            <input type="text" name="q" placeholder="Filtriraj po naslovu/autorima" value="<?php echo xss($query); ?>">
            <select name="sort">
                <?php foreach (['title'=>'Naslov','author'=>'Autor','year'=>'Godina','created_at'=>'Datum unosa'] as $key=>$val): ?>
                    <option value="<?php echo xss($key); ?>" <?php echo $key===$sort?'selected':''; ?>><?php echo xss($val); ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Filtriraj">
        </div>
    </form>
    <div class="list">
        <?php foreach ($books as $book): ?>
            <article class="book">
                <?php if ($book['cover_url']): ?><img src="<?php echo xss($book['cover_url']); ?>" alt="<?php echo xss($book['title']); ?>"><?php endif; ?>
                <h3><?php echo xss($book['title']); ?></h3>
                <p class="muted"><?php echo xss($book['author']); ?><?php if ($book['year']): ?> • <?php echo xss((string)$book['year']); ?><?php endif; ?></p>
                <div class="actions">
                    <form action="<?php echo url('delete.php'); ?>" method="post" style="display:inline" onsubmit="return confirm('Obrisati knjigu?');">
                        <input type="hidden" name="id" value="<?php echo (int)$book['id']; ?>">
                        <input type="submit" value="Obriši">
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>