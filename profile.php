<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin(); refreshSession($pdo);
$cu = currentUser();
$username = trim($_GET['u'] ?? '');
if($username && $username !== $cu['username']){
    $s=$pdo->prepare('SELECT * FROM users WHERE username=? LIMIT 1');$s->execute([$username]);$user=$s->fetch();
    if(!$user){header('Location:'.BASE_URL.'/feed.php');exit;}
    $isOwn=false;
}else{$user=$cu;$isOwn=true;}
$stats       = getUserStats($pdo,$user['id']);
$isFollowing = !$isOwn && isFollowing($pdo,$cu['id'],$user['id']);
$posts       = getPosts($pdo,$cu['id'],1,30,null,$user['id']);
$taste       = getUserTasteProfile($pdo,$user['id']);
$badges      = getTasteBadges($taste);
$pageTitle   = '@'.$user['username'];
$editSuccess = false;
if($isOwn && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_profile'])){
    $name=trim($_POST['name']??''); $bio=trim($_POST['bio']??'');
    $av=$cu['avatar'];
    if(!empty($_FILES['avatar']['tmp_name'])){$nv=uploadImage($_FILES['avatar'],'av');if($nv){if($av&&file_exists(UPLOAD_DIR.$av))@unlink(UPLOAD_DIR.$av);$av=$nv;}}
    $pdo->prepare('UPDATE users SET name=?,bio=?,avatar=? WHERE id=?')->execute([$name?:$cu['name'],$bio,$av,$cu['id']]);
    refreshSession($pdo);$cu=currentUser();$user=$cu;$editSuccess=true;
}
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="profile-wrap">
  <div class="profile-card">
    <div class="profile-banner"></div>
    <div class="profile-info">
      <div class="profile-avatar-wrap">
        <?php if($isOwn): ?>
        <label for="avEd" class="avatar-upload-wrap" style="display:inline-block">
          <?php if($user['avatar']&&file_exists(UPLOAD_DIR.$user['avatar'])): ?><img src="<?= avatarUrl($user['avatar']) ?>" class="profile-avatar" id="profAv" alt=""><?php else: ?><div class="profile-avatar-letter" id="profAv"><?= strtoupper(mb_substr($user['username'],0,1)) ?></div><?php endif; ?>
          <div class="avatar-upload-overlay"><i class="fa-solid fa-camera"></i></div>
        </label>
        <?php else: ?>
          <?php if($user['avatar']&&file_exists(UPLOAD_DIR.$user['avatar'])): ?><img src="<?= avatarUrl($user['avatar']) ?>" class="profile-avatar" alt=""><?php else: ?><div class="profile-avatar-letter"><?= strtoupper(mb_substr($user['username'],0,1)) ?></div><?php endif; ?>
        <?php endif; ?>
      </div>
      <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
      <div class="profile-username">@<?= htmlspecialchars($user['username']) ?></div>
      <?php if($user['bio']): ?><div class="profile-bio"><?= nl2br(htmlspecialchars($user['bio'])) ?></div><?php endif; ?>

      <!-- Taste badges -->
      <?php if($badges): ?>
      <div class="taste-badges"><?php foreach($badges as $b): ?><span class="taste-badge"><?= htmlspecialchars($b) ?></span><?php endforeach; ?></div>
      <?php endif; ?>

      <div class="profile-stats">
        <div class="stat-item"><span class="stat-num"><?= $stats['posts'] ?></span><span class="stat-label">Posts</span></div>
        <div class="stat-item"><span class="stat-num follower-count"><?= $stats['followers'] ?></span><span class="stat-label">Followers</span></div>
        <div class="stat-item"><span class="stat-num"><?= $stats['following'] ?></span><span class="stat-label">Following</span></div>
      </div>
      <div class="profile-actions">
        <?php if($isOwn): ?>
          <button onclick="document.getElementById('editModal').style.display='flex'" class="btn-secondary" style="flex:1;justify-content:center"><i class="fa-solid fa-pen"></i> Edit Profile</button>
          <a href="<?= BASE_URL ?>/logout.php" class="btn-secondary" style="padding:10px 14px"><i class="fa-solid fa-right-from-bracket"></i></a>
        <?php else: ?>
          <button class="btn-follow follow-btn<?= $isFollowing?' following':'' ?>" data-user-id="<?= $user['id'] ?>" style="flex:1"><?= $isFollowing?'Following':'Follow' ?></button>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Tabs: Posts + Taste Profile -->
  <div style="margin-top:16px">
    <div class="tabs">
      <button class="tab-btn active" data-tab="tabPosts"><i class="fa-solid fa-grid-2"></i> Posts</button>
      <button class="tab-btn" data-tab="tabTaste"><i class="fa-solid fa-fire"></i> Taste Profile</button>
    </div>

    <!-- Posts grid -->
    <div class="tab-content active" id="tabPosts">
      <?php if($posts): ?>
      <div class="posts-grid">
        <?php foreach($posts as $p): ?>
        <div class="grid-post" onclick="window.location='<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>'">
          <?php if($p['image_list']): ?><img src="<?= UPLOAD_URL.htmlspecialchars($p['image_list'][0]) ?>" alt="" loading="lazy"><?php else: ?><div class="grid-post-emoji"><?= htmlspecialchars($p['category_emoji']??'🍽️') ?></div><?php endif; ?>
          <?php if(count($p['image_list'])>1): ?><div style="position:absolute;top:6px;right:6px;color:#fff;font-size:14px;filter:drop-shadow(0 1px 3px rgba(0,0,0,.5))"><i class="fa-solid fa-clone"></i></div><?php endif; ?>
          <div class="grid-post-overlay">
            <span><i class="fa-solid fa-heart"></i><?= $p['like_count'] ?></span>
            <span><i class="fa-solid fa-star" style="color:#D4A017"></i><?= $p['avg_rating']>0?number_format($p['avg_rating'],1):'—' ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
      <div class="empty-state" style="padding:40px 20px">
        <i class="fa-solid fa-utensils"></i>
        <h3><?= $isOwn?'No posts yet':'No posts' ?></h3>
        <p><?= $isOwn?'Share your first dish!':'This user hasn\'t posted yet.' ?></p>
        <?php if($isOwn): ?><a href="<?= BASE_URL ?>/create.php" class="btn-primary" style="display:inline-flex;margin-top:14px;width:auto;padding:10px 24px"><i class="fa-solid fa-plus"></i> Create Post</a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Taste profile -->
    <div class="tab-content" id="tabTaste">
      <div class="card" style="padding:20px">
        <?php if($badges): ?>
        <div style="margin-bottom:16px">
          <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Taste Badges</div>
          <div class="taste-badges"><?php foreach($badges as $b): ?><span class="taste-badge"><?= htmlspecialchars($b) ?></span><?php endforeach; ?></div>
        </div>
        <?php endif; ?>
        <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px">Flavor DNA</div>
        <?php foreach($taste as $t): if($t['score']<=0) continue; ?>
        <div class="taste-bar">
          <div class="taste-bar-header">
            <span><?= htmlspecialchars($t['emoji'].' '.$t['name']) ?></span>
            <span style="font-weight:600;color:var(--gold)"><?= $t['pct'] ?>%</span>
          </div>
          <div class="taste-bar-track">
            <div class="taste-bar-fill" style="width:<?= $t['pct'] ?>%;background:var(--gold)"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php
        $hasAny = array_filter($taste, fn($t) => $t['score'] > 0);
        if(!$hasAny): ?>
        <div style="text-align:center;padding:30px;color:var(--muted);font-size:13px">
          <i class="fa-solid fa-star" style="font-size:32px;opacity:.3;display:block;margin-bottom:10px"></i>
          <?= $isOwn ? 'Rate some dishes to build your taste profile!' : 'No taste data yet.' ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<?php if($isOwn): ?>
<div id="editModal" style="display:none;position:fixed;inset:0;z-index:500;background:rgba(0,0,0,.6);align-items:center;justify-content:center;padding:16px">
  <div style="background:var(--card);border-radius:16px;padding:24px;width:100%;max-width:440px;max-height:90vh;overflow-y:auto">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
      <strong style="font-size:17px;color:var(--text)">Edit Profile</strong>
      <button onclick="document.getElementById('editModal').style.display='none'" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:20px"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <?php if($editSuccess): ?><div class="alert alert-success"><i class="fa-solid fa-check"></i> Profile updated!</div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" action="profile.php">
      <input type="hidden" name="edit_profile" value="1">
      <div style="text-align:center;margin-bottom:20px">
        <label for="avEd" class="avatar-upload-wrap" style="display:inline-block">
          <?php if($user['avatar']&&file_exists(UPLOAD_DIR.$user['avatar'])): ?><img src="<?= avatarUrl($user['avatar']) ?>" class="profile-avatar" style="width:80px;height:80px" id="avEdPrev" alt=""><?php else: ?><div class="profile-avatar-letter" style="width:80px;height:80px;font-size:32px" id="avEdPrev"><?= strtoupper(mb_substr($user['username'],0,1)) ?></div><?php endif; ?>
          <div class="avatar-upload-overlay"><i class="fa-solid fa-camera"></i></div>
        </label>
        <input type="file" id="avEd" name="avatar" accept="image/*" style="display:none" onchange="var f=this.files[0];if(f){var u=URL.createObjectURL(f);document.getElementById('avEdPrev').outerHTML='<img src=\''+u+'\' class=\'profile-avatar\' style=\'width:80px;height:80px\' id=\'avEdPrev\' alt=\'\'>';}">
        <p style="font-size:11px;color:var(--muted);margin-top:6px">Tap to change photo</p>
      </div>
      <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required maxlength="100"></div>
      <div class="form-group"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3" maxlength="200" placeholder="Tell us about your food journey…"><?= htmlspecialchars($user['bio']??'') ?></textarea></div>
      <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
    </form>
  </div>
</div>
<script>
<?php if($editSuccess): ?>document.getElementById('editModal').style.display='flex';<?php endif; ?>
</script>
<?php endif; ?>

<?php include __DIR__.'/includes/footer.php'; ?>
