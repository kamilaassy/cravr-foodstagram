<?php
$cu   = currentUser();
$csrf = csrfToken();
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="base-url" content="<?= BASE_URL ?>">
<meta name="csrf"     content="<?= $csrf ?>">
<title><?= htmlspecialchars($pageTitle ?? 'Cravr') ?> — Cravr</title>
<link rel="icon" href="<?= BASE_URL ?>/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="<?= $bodyClass ?>">
<?php
// Apply saved dark mode preference
echo '<script>(function(){var d=localStorage.getItem("cravr_dark");if(d==="1"||(d===null&&window.matchMedia("(prefers-color-scheme:dark)").matches)){document.body.classList.add("dark");}})();</script>';
?>
<?php if(isLoggedIn()): ?>
<nav class="top-nav">
  <a class="nav-logo" href="<?= BASE_URL ?>/feed.php">
    <div class="nav-logo-icon">🍽</div>
    <span class="nav-logo-text">Cravr</span>
  </a>
  <form class="nav-search" action="<?= BASE_URL ?>/search.php" method="GET">
    <i class="fa-solid fa-search"></i>
    <input type="search" name="q" placeholder="Search dishes, places, people…" value="<?= htmlspecialchars($_GET['q']??'') ?>" autocomplete="off">
  </form>
  <div class="nav-icons">
    <a href="<?= BASE_URL ?>/feed.php" class="nav-icon<?= basename($_SERVER['PHP_SELF'])==='feed.php'?' active':'' ?>" title="Home"><i class="fa-solid fa-house"></i></a>
    <a href="<?= BASE_URL ?>/leaderboard.php" class="nav-icon<?= basename($_SERVER['PHP_SELF'])==='leaderboard.php'?' active':'' ?>" title="Leaderboard"><i class="fa-solid fa-trophy"></i></a>
    <a href="<?= BASE_URL ?>/create.php" class="nav-icon nav-create<?= basename($_SERVER['PHP_SELF'])==='create.php'?' active':'' ?>" title="New Post"><i class="fa-solid fa-plus"></i></a>
    <a href="<?= BASE_URL ?>/explore.php" class="nav-icon<?= basename($_SERVER['PHP_SELF'])==='explore.php'?' active':'' ?>" title="Map"><i class="fa-solid fa-map-location-dot"></i></a>
    <a href="<?= BASE_URL ?>/search.php" class="nav-icon<?= basename($_SERVER['PHP_SELF'])==='search.php'?' active':'' ?>" title="Search"><i class="fa-solid fa-magnifying-glass"></i></a>
    <button class="dark-toggle" onclick="toggleDark()" aria-label="Toggle dark mode"><i id="darkIcon" class="fa-solid fa-moon"></i></button>
    <a href="<?= BASE_URL ?>/profile.php" class="nav-icon<?= (basename($_SERVER['PHP_SELF'])==='profile.php'&&empty($_GET['u']))?' active':'' ?>" title="Profile">
      <?php if($cu['avatar']&&file_exists(UPLOAD_DIR.$cu['avatar'])): ?>
        <img src="<?= avatarUrl($cu['avatar']) ?>" class="nav-avatar" alt="">
      <?php else: ?>
        <span class="nav-avatar-letter"><?= strtoupper(mb_substr($cu['username'],0,1)) ?></span>
      <?php endif; ?>
    </a>
  </div>
</nav>
<nav class="bottom-nav">
  <a href="<?= BASE_URL ?>/feed.php" class="bn-item<?= basename($_SERVER['PHP_SELF'])==='feed.php'?' active':'' ?>"><i class="fa-solid fa-house"></i><span>Home</span></a>
  <a href="<?= BASE_URL ?>/search.php" class="bn-item<?= basename($_SERVER['PHP_SELF'])==='search.php'?' active':'' ?>"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span></a>
  <a href="<?= BASE_URL ?>/create.php" class="bn-item bn-create"><i class="fa-solid fa-plus"></i></a>
  <a href="<?= BASE_URL ?>/leaderboard.php" class="bn-item<?= basename($_SERVER['PHP_SELF'])==='leaderboard.php'?' active':'' ?>"><i class="fa-solid fa-trophy"></i><span>Top</span></a>
  <a href="<?= BASE_URL ?>/profile.php" class="bn-item<?= (basename($_SERVER['PHP_SELF'])==='profile.php'&&empty($_GET['u']))?' active':'' ?>"><i class="fa-solid fa-user"></i><span>Me</span></a>
</nav>
<div class="page-wrap">
<?php endif; ?>
