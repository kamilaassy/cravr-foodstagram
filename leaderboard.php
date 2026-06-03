<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin(); refreshSession($pdo);
$cu        = currentUser();
$board     = getLeaderboard($pdo, 20);
$pageTitle = 'Leaderboard';
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="lb-wrap">

  <div class="lb-hero">
    <div class="lb-title">🏆 Top Dishes</div>
    <div class="lb-subtitle">Highest rated food this week · Updated daily</div>
  </div>

  <?php if(!$board): ?>
    <div class="empty-state card" style="padding:50px 20px">
      <i class="fa-solid fa-trophy"></i>
      <h3>No ratings yet</h3>
      <p>Start rating dishes to build the leaderboard!</p>
    </div>
  <?php endif; ?>

  <?php foreach($board as $i => $item): ?>
  <?php
    $rank = $i + 1;
    $rankClass = $rank === 1 ? 'lb-rank-1' : ($rank === 2 ? 'lb-rank-2' : ($rank === 3 ? 'lb-rank-3' : 'lb-rank-n'));
    $medal = $rank === 1 ? '🥇' : ($rank === 2 ? '🥈' : ($rank === 3 ? '🥉' : $rank));
  ?>
  <div class="lb-item" onclick="window.location='<?= BASE_URL ?>/post.php?id=<?= $item['id'] ?>'">
    <div class="lb-rank <?= $rankClass ?>"><?= $medal ?></div>
    <div class="lb-thumb">
      <?php if($item['thumb'] && file_exists(UPLOAD_DIR.$item['thumb'])): ?>
        <img src="<?= UPLOAD_URL.htmlspecialchars($item['thumb']) ?>" alt="" style="width:100%;height:100%;object-fit:cover">
      <?php else: ?>
        <?= htmlspecialchars($item['category_emoji'] ?? '🍽️') ?>
      <?php endif; ?>
    </div>
    <div class="lb-info">
      <div class="lb-dish"><?= htmlspecialchars(mb_strimwidth($item['caption'] ?? 'Untitled dish', 0, 55, '…')) ?></div>
      <div class="lb-user">
        @<?= htmlspecialchars($item['username']) ?>
        <?php if($item['category_name']): ?>
          · <span style="color:var(--gold)"><?= htmlspecialchars($item['category_emoji'].' '.$item['category_name']) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="lb-score">
      <span class="lb-stars"><?= str_repeat('★', round($item['avg_rating'])) ?><?= str_repeat('☆', 5-round($item['avg_rating'])) ?></span>
      <span style="font-size:15px;font-weight:700;color:var(--gold);display:block"><?= number_format($item['avg_rating'], 1) ?></span>
      <span class="lb-count"><?= $item['rating_count'] ?> ratings</span>
    </div>
  </div>
  <?php endforeach; ?>

  <?php if(count($board) === 0): ?>
  <div style="text-align:center;padding:30px;color:var(--muted);font-size:13px">
    Rate some dishes to see them here!
    <br><a href="<?= BASE_URL ?>/feed.php" style="color:var(--gold);font-weight:600;margin-top:8px;display:inline-block">Browse Feed →</a>
  </div>
  <?php endif; ?>

</div>
<?php include __DIR__.'/includes/footer.php'; ?>
