<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin();
$cu        = currentUser();
$catId     = !empty($_GET['cat']) ? (int)$_GET['cat'] : null;
$locations = getAllPostLocations($pdo, $catId);
$cats      = getCategories($pdo);
$pageTitle = 'Food Map';
$locJson   = json_encode(array_values($locations), JSON_HEX_TAG | JSON_HEX_AMP);
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="explore-wrap">

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px">
    <div>
      <h1 style="font-family:'Playfair Display',serif;font-size:22px;font-weight:900;color:var(--text)">🗺️ Food Map</h1>
      <p style="font-size:13px;color:var(--muted);margin-top:2px"><?= count($locations) ?> food spots found</p>
    </div>
  </div>

  <!-- Category filter -->
  <div class="cat-filter-bar" style="margin-bottom:12px">
    <a href="<?= BASE_URL ?>/explore.php" class="cat-pill<?= !$catId?' active':'' ?>">🍴 All</a>
    <?php foreach($cats as $c): ?>
    <a href="<?= BASE_URL ?>/explore.php?cat=<?= $c['id'] ?>" class="cat-pill<?= $catId==$c['id']?' active':'' ?>"><?= htmlspecialchars($c['emoji'].' '.$c['name']) ?></a>
    <?php endforeach; ?>
  </div>

  <div id="exploreMap" class="explore-map"></div>

  <?php if($locations): ?>
  <div style="margin-top:16px">
    <div style="font-size:13px;font-weight:600;color:var(--muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">All Locations</div>
    <?php foreach($locations as $loc): ?>
    <a href="<?= BASE_URL ?>/post.php?id=<?= $loc['id'] ?>" class="card" style="display:flex;align-items:center;gap:12px;padding:11px 14px;margin-bottom:8px;text-decoration:none;transition:box-shadow .15s" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow=''">
      <div style="width:52px;height:52px;border-radius:11px;overflow:hidden;flex-shrink:0;background:var(--card2);display:flex;align-items:center;justify-content:center;font-size:24px">
        <?php if($loc['thumb']&&file_exists(UPLOAD_DIR.$loc['thumb'])): ?>
          <img src="<?= UPLOAD_URL.htmlspecialchars($loc['thumb']) ?>" style="width:100%;height:100%;object-fit:cover" alt="">
        <?php else: ?><?= htmlspecialchars($loc['category_emoji']??'🍽️') ?><?php endif; ?>
      </div>
      <div style="flex:1;min-width:0">
        <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--text)"><?= htmlspecialchars($loc['location_name']) ?></div>
        <div style="font-size:12px;color:var(--muted);margin-top:2px">@<?= htmlspecialchars($loc['username']) ?> · <?= htmlspecialchars(mb_strimwidth($loc['caption']??'',0,48,'…')) ?></div>
        <?php if($loc['avg_rating']>0): ?>
        <div style="font-size:12px;color:var(--gold);margin-top:2px"><?= str_repeat('★',round($loc['avg_rating'])) ?><?= str_repeat('☆',5-round($loc['avg_rating'])) ?> <?= number_format($loc['avg_rating'],1) ?></div>
        <?php endif; ?>
      </div>
      <i class="fa-solid fa-chevron-right" style="color:var(--muted);font-size:12px;flex-shrink:0"></i>
    </a>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="empty-state card" style="margin-top:16px">
    <i class="fa-solid fa-map-location-dot"></i>
    <h3>No locations yet</h3>
    <p>Add a location when creating a post!</p>
  </div>
  <?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var locs = <?= $locJson ?>;
  if (locs.length) initExploreMap('exploreMap', locs);
  else {
    var el = document.getElementById('exploreMap');
    if (el) el.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--muted);font-size:14px;flex-direction:column;gap:8px"><i class="fa-solid fa-map" style="font-size:40px;opacity:.3"></i><span>No locations to show</span></div>';
  }
});
</script>
<?php include __DIR__.'/includes/footer.php'; ?>
