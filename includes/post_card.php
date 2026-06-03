<?php
// includes/post_card.php
$imgs    = $p['image_list'] ?? [];
$postUrl = BASE_URL . '/post.php?id=' . $p['id'];
?>
<article class="card post-card" id="post-<?= $p['id'] ?>">
  <div class="post-header">
    <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($p['username']) ?>">
      <?php if($p['avatar']&&file_exists(UPLOAD_DIR.$p['avatar'])): ?>
        <img src="<?= avatarUrl($p['avatar']) ?>" class="post-avatar" alt="">
      <?php else: ?>
        <div class="post-avatar-ring"><?= strtoupper(mb_substr($p['username'],0,1)) ?></div>
      <?php endif; ?>
    </a>
    <div class="post-user-info">
      <div class="post-username">
        <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($p['username']) ?>"><?= htmlspecialchars($p['name']) ?></a>
        <span style="font-weight:400;color:var(--muted);font-size:12px"> @<?= htmlspecialchars($p['username']) ?></span>
      </div>
      <?php if($p['location_name']): ?>
      <div class="post-location-badge"><i class="fa-solid fa-location-dot"></i><a href="<?= $postUrl ?>" style="color:inherit"><?= htmlspecialchars($p['location_name']) ?></a></div>
      <?php endif; ?>
      <div class="post-meta"><?= timeAgo($p['created_at']) ?></div>
    </div>
    <a href="<?= $postUrl ?>" class="post-more"><i class="fa-solid fa-ellipsis"></i></a>
  </div>

  <?php if($p['category_name']): ?>
  <div class="cat-badge" style="color:<?= htmlspecialchars($p['category_color']) ?>;border-color:<?= htmlspecialchars($p['category_color']) ?>20;background:<?= htmlspecialchars($p['category_color']) ?>12">
    <?= htmlspecialchars($p['category_emoji']) ?> <?= htmlspecialchars($p['category_name']) ?>
  </div>
  <?php endif; ?>

  <a href="<?= $postUrl ?>">
    <div class="post-images carousel-wrap">
      <div class="carousel-track">
        <?php if($imgs): foreach($imgs as $img): ?>
          <div class="carousel-slide"><img src="<?= UPLOAD_URL.htmlspecialchars($img) ?>" alt="Food" loading="lazy"></div>
        <?php endforeach; else: ?>
          <div class="carousel-slide emoji-ph">🍽️</div>
        <?php endif; ?>
      </div>
      <?php if(count($imgs)>1): ?>
        <button class="carousel-nav carousel-prev"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="carousel-nav carousel-next"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="carousel-dots"><?php foreach($imgs as $i=>$_): ?><div class="carousel-dot<?= $i===0?' active':'' ?>"></div><?php endforeach; ?></div>
        <div class="img-count">1 / <?= count($imgs) ?></div>
      <?php endif; ?>
    </div>
  </a>

  <!-- Rating row -->
  <div style="padding:10px 14px 4px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <div class="avg-rating" data-post-id="<?= $p['id'] ?>"><?= starsHtml($p['avg_rating']) ?><?= $p['rating_count']>0 ? ' <span style="font-size:11px;color:var(--muted)">('.$p['rating_count'].')</span>' : '' ?></div>
    <div class="stars-interactive" data-post-id="<?= $p['id'] ?>"><?php for($i=1;$i<=5;$i++): ?><span class="star<?= $p['my_rating']>=$i?' filled':'' ?>" data-value="<?= $i ?>">★</span><?php endfor; ?></div>
  </div>

  <?php if(!empty($p['taste_tags'])): ?>
  <div class="taste-tags"><?php foreach($p['taste_tags'] as $t): ?><span class="taste-tag"><?= htmlspecialchars($t['emoji']) ?> <?= htmlspecialchars($t['name']) ?></span><?php endforeach; ?></div>
  <?php endif; ?>

  <div class="post-actions">
    <button class="action-btn like-btn<?= $p['is_liked']?' liked':'' ?>" data-post-id="<?= $p['id'] ?>">
      <i class="fa-<?= $p['is_liked']?'solid':'regular' ?> fa-heart"></i>
    </button>
    <a class="action-btn" href="<?= $postUrl ?>#comments"><i class="fa-regular fa-comment"></i></a>
    <button class="action-btn share-btn" data-post-id="<?= $p['id'] ?>" data-url="<?= $postUrl ?>"><i class="fa-regular fa-paper-plane"></i></button>
  </div>
  <div class="like-count"><span class="like-count" data-post-id="<?= $p['id'] ?>"><?= $p['like_count'] ?></span> likes</div>

  <?php if($p['caption']): ?>
  <div class="post-caption">
    <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($p['username']) ?>" class="poster-name"><?= htmlspecialchars($p['username']) ?></a><?= formatCaption($p['caption']) ?>
  </div>
  <?php endif; ?>

  <?php if($p['comment_count']>0): ?>
  <a href="<?= $postUrl ?>#comments" class="view-comments">View all <span class="comment-count" data-post-id="<?= $p['id'] ?>"><?= $p['comment_count'] ?></span> comments</a>
  <?php endif; ?>

  <div class="post-time"><?= date('M d, Y · H:i', strtotime($p['created_at'])) ?></div>

  <div class="inline-comment">
    <?php if($cu['avatar']&&file_exists(UPLOAD_DIR.$cu['avatar'])): ?>
      <img src="<?= avatarUrl($cu['avatar']) ?>" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0">
    <?php else: ?>
      <div class="mini-av" style="width:28px;height:28px;border-radius:50%;flex-shrink:0"><?= strtoupper(mb_substr($cu['username'],0,1)) ?></div>
    <?php endif; ?>
    <input type="text" class="inline-comment-input" placeholder="Add a comment…">
    <button class="inline-submit" data-post-id="<?= $p['id'] ?>">Post</button>
  </div>
</article>
