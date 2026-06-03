<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin();
$cu     = currentUser();
$q      = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'posts';
$catId  = !empty($_GET['cat']) ? (int)$_GET['cat'] : null;
$cats   = getCategories($pdo);
$pageTitle = $q ? "Search: $q" : 'Search';
$posts  = [];
$users  = [];

if ($q !== '') {
    if ($filter === 'users') {
        $stmt = $pdo->prepare(
            'SELECT u.*,
             (SELECT COUNT(*) FROM follows WHERE following_id = u.id) AS followers,
             EXISTS(SELECT 1 FROM follows WHERE follower_id = :me AND following_id = u.id) AS is_following
             FROM users u WHERE u.username LIKE :q1 OR u.name LIKE :q2
             ORDER BY followers DESC LIMIT 30'
        );
        $stmt->execute([':q1' => "%$q%", ':q2' => "%$q%", ':me' => $cu['id']]);
        $users = $stmt->fetchAll();
    } else {
        $posts = getPosts($pdo, $cu['id'], 1, 24, $q, null, $catId);
    }
} else {
    $posts = getPosts($pdo, $cu['id'], 1, 24, null, null, $catId, 'trending');
}
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="search-wrap">

  <form class="search-hero" action="" method="GET">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="search" name="q" placeholder="Search dishes, places, @people, #tags…"
           value="<?= htmlspecialchars($q) ?>" autofocus autocomplete="off">
    <?php if($filter!=='posts'): ?><input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>"><?php endif; ?>
    <?php if($q): ?>
      <button type="button" onclick="window.location='<?= BASE_URL ?>/search.php'" style="background:none;border:none;cursor:pointer;color:var(--muted);padding:4px"><i class="fa-solid fa-xmark"></i></button>
    <?php endif; ?>
  </form>

  <div class="filter-pills">
    <a href="?q=<?= urlencode($q) ?>&filter=posts" class="filter-pill<?= $filter==='posts'?' active':'' ?>"><i class="fa-solid fa-images"></i> Posts</a>
    <a href="?q=<?= urlencode($q) ?>&filter=users" class="filter-pill<?= $filter==='users'?' active':'' ?>"><i class="fa-solid fa-users"></i> People</a>
    <?php if($filter==='posts'): ?>
    <span style="width:1px;background:var(--border);margin:0 4px;align-self:stretch;flex-shrink:0"></span>
    <a href="?q=<?= urlencode($q) ?>&filter=posts" class="filter-pill<?= !$catId?' active':'' ?>">🍴 All</a>
    <?php foreach($cats as $c): ?>
    <a href="?q=<?= urlencode($q) ?>&filter=posts&cat=<?= $c['id'] ?>" class="filter-pill<?= $catId==$c['id']?' active':'' ?>"><?= htmlspecialchars($c['emoji'].' '.$c['name']) ?></a>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <?php if(!$q): ?>
  <div style="font-size:13px;font-weight:600;color:var(--muted);margin-bottom:14px;display:flex;align-items:center;gap:6px;text-transform:uppercase;letter-spacing:.5px">
    <i class="fa-solid fa-fire" style="color:var(--gold)"></i> Trending Now
  </div>
  <?php else: ?>
  <div style="font-size:13px;color:var(--muted);margin-bottom:14px">
    <?= $filter==='users' ? count($users) : count($posts) ?> results for "<strong style="color:var(--text)"><?= htmlspecialchars($q) ?></strong>"
  </div>
  <?php endif; ?>

  <?php if($filter==='users'): ?>
    <?php if(!$users): ?><div class="empty-state"><i class="fa-solid fa-user-slash"></i><h3>No people found</h3><p>Try a different keyword.</p></div><?php endif; ?>
    <?php foreach($users as $u): ?>
    <div class="user-list-item">
      <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($u['username']) ?>">
        <?php if($u['avatar']&&file_exists(UPLOAD_DIR.$u['avatar'])): ?><img src="<?= avatarUrl($u['avatar']) ?>" alt=""><?php else: ?><div class="ul-avatar"><?= strtoupper(mb_substr($u['username'],0,1)) ?></div><?php endif; ?>
      </a>
      <div style="flex:1;min-width:0">
        <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($u['username']) ?>" style="font-weight:600;font-size:14px;color:var(--text)"><?= htmlspecialchars($u['name']) ?></a>
        <div style="font-size:12px;color:var(--muted)">@<?= htmlspecialchars($u['username']) ?> · <?= $u['followers'] ?> followers</div>
        <?php if($u['bio']): ?><div style="font-size:12px;margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text)"><?= htmlspecialchars($u['bio']) ?></div><?php endif; ?>
      </div>
      <?php if($u['id']!=$cu['id']): ?>
      <button class="btn-follow follow-btn<?= $u['is_following']?' following':'' ?>" data-user-id="<?= $u['id'] ?>"><?= $u['is_following']?'Following':'Follow' ?></button>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>

  <?php else: ?>
    <?php if(!$posts): ?>
    <div class="empty-state"><i class="fa-solid fa-bowl-food"></i><h3><?= $q?'Nothing found':'No posts yet' ?></h3><p><?= $q?'Try another keyword.':'Start sharing delicious food!' ?></p></div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:3px">
      <?php foreach($posts as $p): ?>
      <div class="grid-post" onclick="window.location='<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>'">
        <?php if($p['image_list']): ?><img src="<?= UPLOAD_URL.htmlspecialchars($p['image_list'][0]) ?>" alt="" loading="lazy"><?php else: ?><div class="grid-post-emoji"><?= htmlspecialchars($p['category_emoji']??'🍽️') ?></div><?php endif; ?>
        <?php if($p['avg_rating']>0): ?><div style="position:absolute;bottom:4px;left:4px;background:rgba(0,0,0,.6);color:#D4A017;font-size:10px;padding:2px 6px;border-radius:8px;font-weight:700"><?= number_format($p['avg_rating'],1) ?>★</div><?php endif; ?>
        <div class="grid-post-overlay"><span><i class="fa-solid fa-heart"></i><?= $p['like_count'] ?></span><span><i class="fa-solid fa-star" style="color:#D4A017"></i><?= number_format($p['avg_rating'],1) ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  <?php endif; ?>

</div>
<?php include __DIR__.'/includes/footer.php'; ?>
