<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin(); refreshSession($pdo);
$cu     = currentUser();
$page   = max(1,(int)($_GET['page']??1));
$mode   = in_array($_GET['mode']??'recent',['recent','trending','foryou']) ? ($_GET['mode']??'recent') : 'recent';
$catId  = !empty($_GET['cat']) ? (int)$_GET['cat'] : null;
$posts  = getPosts($pdo,$cu['id'],$page,12,null,null,$catId,$mode);
$hasMore= count($posts)===12;
$cats   = getCategories($pdo);
$pageTitle = 'Home';
$storiesStmt = $pdo->prepare('SELECT u.id,u.username,u.name,u.avatar FROM users u JOIN posts p ON p.user_id=u.id WHERE u.id!=:me GROUP BY u.id,u.username,u.name,u.avatar ORDER BY MAX(p.created_at) DESC LIMIT 12');
$storiesStmt->execute([':me'=>$cu['id']]);
$stories = $storiesStmt->fetchAll();
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="feed-wrap">

  <!-- Stories -->
  <?php if($stories): ?>
  <div class="card" style="margin-bottom:16px;padding:14px 16px">
    <div style="display:flex;gap:16px;overflow-x:auto;padding-bottom:2px;scrollbar-width:none">
      <a href="<?= BASE_URL ?>/profile.php" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;flex-shrink:0">
        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#D4A017,#C9A84C);display:flex;align-items:center;justify-content:center;border:3px solid var(--card);box-shadow:0 0 0 2px var(--gold);overflow:hidden;font-size:22px;font-weight:700;color:#1C1C1C">
          <?php if($cu['avatar']&&file_exists(UPLOAD_DIR.$cu['avatar'])): ?><img src="<?= avatarUrl($cu['avatar']) ?>" style="width:100%;height:100%;object-fit:cover" alt=""><?php else: ?><?= strtoupper(mb_substr($cu['username'],0,1)) ?><?php endif; ?>
        </div>
        <span style="font-size:10px;color:var(--muted);max-width:62px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">You</span>
      </a>
      <?php foreach($stories as $s): ?>
      <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($s['username']) ?>" style="display:flex;flex-direction:column;align-items:center;gap:5px;text-decoration:none;flex-shrink:0">
        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#D4A017,#C9A84C);border:3px solid var(--card);box-shadow:0 0 0 2px var(--gold);overflow:hidden;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:#1C1C1C">
          <?php if($s['avatar']&&file_exists(UPLOAD_DIR.$s['avatar'])): ?><img src="<?= avatarUrl($s['avatar']) ?>" style="width:100%;height:100%;object-fit:cover" alt=""><?php else: ?><?= strtoupper(mb_substr($s['username'],0,1)) ?><?php endif; ?>
        </div>
        <span style="font-size:10px;color:var(--muted);max-width:62px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($s['username']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Feed Tabs -->
  <div class="feed-tabs">
    <button class="feed-tab<?= $mode==='recent'?' active':'' ?>" onclick="switchMode('recent')"><i class="fa-solid fa-clock"></i> Recent</button>
    <button class="feed-tab<?= $mode==='trending'?' active':'' ?>" onclick="switchMode('trending')"><i class="fa-solid fa-fire"></i> Trending</button>
    <button class="feed-tab<?= $mode==='foryou'?' active':'' ?>" onclick="switchMode('foryou')"><i class="fa-solid fa-star"></i> For You</button>
  </div>

  <!-- Category filter -->
  <div class="cat-filter-bar">
    <button class="cat-pill<?= !$catId?' active':'' ?>" onclick="filterCat(0)">🍴 All</button>
    <?php foreach($cats as $c): ?>
    <button class="cat-pill<?= $catId==$c['id']?' active':'' ?>" onclick="filterCat(<?= $c['id'] ?>)"><?= htmlspecialchars($c['emoji'].' '.$c['name']) ?></button>
    <?php endforeach; ?>
  </div>

  <!-- Posts -->
  <?php if(!$posts): ?>
  <div class="empty-state card" style="padding:60px 20px">
    <i class="fa-solid fa-bowl-food"></i>
    <h3>No posts yet</h3>
    <p><?= $catId ? 'No posts in this category yet.' : 'Be the first to share something delicious!' ?></p>
    <a href="<?= BASE_URL ?>/create.php" class="btn-primary" style="display:inline-flex;margin-top:16px;width:auto;padding:10px 24px"><i class="fa-solid fa-plus"></i> Create Post</a>
  </div>
  <?php endif; ?>
  <?php foreach($posts as $p): ?><?php include __DIR__.'/includes/post_card.php'; ?><?php endforeach; ?>

  <?php if($hasMore): ?>
  <div style="display:flex;justify-content:center;margin:24px 0">
    <button onclick="window.location='?mode=<?= $mode ?>&cat=<?= $catId ?>&page=<?= $page+1 ?>'" class="btn-secondary"><i class="fa-solid fa-arrow-down"></i> Load More</button>
  </div>
  <?php endif; ?>
</div>
<script>
function switchMode(m){ const u=new URL(location.href); u.searchParams.set('mode',m); u.searchParams.delete('page'); location.href=u.toString(); }
function filterCat(id){ const u=new URL(location.href); if(id) u.searchParams.set('cat',id); else u.searchParams.delete('cat'); u.searchParams.delete('page'); location.href=u.toString(); }
</script>
<?php include __DIR__.'/includes/footer.php'; ?>
