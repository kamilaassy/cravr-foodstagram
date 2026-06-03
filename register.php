<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
if(isLoggedIn()){header('Location:'.BASE_URL.'/feed.php');exit;}
$errors=[];$vals=['name'=>'','username'=>'','email'=>'','bio'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $vals['name']=trim($_POST['name']??''); $vals['username']=trim($_POST['username']??'');
  $vals['email']=trim($_POST['email']??''); $vals['bio']=trim($_POST['bio']??'');
  $pwd=$_POST['password']??''; $pwd2=$_POST['password2']??'';
  if(!$vals['name'])     $errors['name']='Name is required.';
  if(!$vals['username']) $errors['username']='Username is required.';
  elseif(!preg_match('/^\w{3,30}$/',$vals['username'])) $errors['username']='3–30 chars, letters/numbers/_.';
  if(!$vals['email']||!filter_var($vals['email'],FILTER_VALIDATE_EMAIL)) $errors['email']='Invalid email.';
  if(strlen($pwd)<6)  $errors['password']='Min. 6 characters.';
  elseif($pwd!==$pwd2) $errors['password']='Passwords do not match.';
  if(!$errors){
    $s=$pdo->prepare('SELECT id FROM users WHERE email=? OR username=? LIMIT 1');
    $s->execute([$vals['email'],$vals['username']]);
    if($s->fetch()){ $errors['general']='Email or username already taken.'; }
    else{
      $av=null; if(!empty($_FILES['avatar']['tmp_name'])) $av=uploadImage($_FILES['avatar'],'av');
      $pdo->prepare('INSERT INTO users(email,username,name,password_hash,bio,avatar) VALUES(?,?,?,?,?,?)')->execute([$vals['email'],$vals['username'],$vals['name'],password_hash($pwd,PASSWORD_BCRYPT),$vals['bio'],$av]);
      loginUser($pdo,$vals['username'],$pwd);
      header('Location:'.BASE_URL.'/feed.php');exit;
    }
  }
}
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="base-url" content="<?= BASE_URL ?>">
<title>Join Cravr</title>
<link rel="icon" href="<?= BASE_URL ?>/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<script>(function(){var d=localStorage.getItem('cravr_dark');if(d==='1'||(d===null&&window.matchMedia('(prefers-color-scheme:dark)').matches)){document.body.classList.add('dark');}})();</script>
<div class="auth-page"><div style="width:100%;max-width:440px">
<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-icon">🍽</div>
    <h1>Join Cravr</h1>
    <p>Share the food you crave with the world</p>
  </div>
  <?php if(!empty($errors['general'])): ?><div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div><?php endif; ?>
  <form method="POST" enctype="multipart/form-data">
    <div style="text-align:center;margin-bottom:18px">
      <label for="avI" class="avatar-upload-wrap" style="display:inline-block">
        <div id="avPrev" class="profile-avatar-letter" style="width:80px;height:80px;font-size:32px;margin:0 auto"><span id="avInit">?</span></div>
        <div class="avatar-upload-overlay"><i class="fa-solid fa-camera"></i></div>
      </label>
      <input type="file" id="avI" name="avatar" accept="image/*" style="display:none" onchange="var f=this.files[0];if(f){var u=URL.createObjectURL(f);document.getElementById('avPrev').outerHTML='<img src=\''+u+'\' style=\'width:80px;height:80px;border-radius:50%;object-fit:cover;display:block;margin:0 auto;border:4px solid var(--card)\' id=\'avPrev\'>';}">
      <p style="font-size:11px;color:var(--muted);margin-top:6px">Profile photo (optional)</p>
    </div>
    <div class="form-group"><label class="form-label">Full Name</label><div class="input-icon-wrap"><i class="fa-solid fa-id-card"></i>
      <input type="text" name="name" class="form-control<?= isset($errors['name'])?' error':'' ?>" placeholder="Your name" value="<?= htmlspecialchars($vals['name']) ?>" required maxlength="100" oninput="document.getElementById('avInit').textContent=this.value.trim().charAt(0).toUpperCase()||'?'">
    </div><?php if(isset($errors['name'])): ?><p class="error-msg"><?= $errors['name'] ?></p><?php endif; ?></div>
    <div class="form-group"><label class="form-label">Username</label><div class="input-icon-wrap"><i class="fa-solid fa-at"></i>
      <input type="text" name="username" class="form-control<?= isset($errors['username'])?' error':'' ?>" placeholder="your_username" value="<?= htmlspecialchars($vals['username']) ?>" required maxlength="30" autocomplete="username">
    </div><?php if(isset($errors['username'])): ?><p class="error-msg"><?= $errors['username'] ?></p><?php endif; ?></div>
    <div class="form-group"><label class="form-label">Email</label><div class="input-icon-wrap"><i class="fa-solid fa-envelope"></i>
      <input type="email" name="email" class="form-control<?= isset($errors['email'])?' error':'' ?>" placeholder="you@example.com" value="<?= htmlspecialchars($vals['email']) ?>" required autocomplete="email">
    </div><?php if(isset($errors['email'])): ?><p class="error-msg"><?= $errors['email'] ?></p><?php endif; ?></div>
    <div class="form-group"><label class="form-label">Password</label><div class="input-icon-wrap"><i class="fa-solid fa-lock"></i>
      <input type="password" name="password" id="p1" class="form-control<?= isset($errors['password'])?' error':'' ?>" placeholder="Min. 6 characters" required minlength="6" autocomplete="new-password">
      <span class="input-eye" onclick="var e=document.getElementById('p1');e.type=e.type==='password'?'text':'password'"><i class="fa-regular fa-eye"></i></span>
    </div></div>
    <div class="form-group"><label class="form-label">Confirm Password</label><div class="input-icon-wrap"><i class="fa-solid fa-lock"></i>
      <input type="password" name="password2" id="p2" class="form-control<?= isset($errors['password'])?' error':'' ?>" placeholder="Repeat password" required minlength="6" autocomplete="new-password">
    </div><?php if(isset($errors['password'])): ?><p class="error-msg"><?= $errors['password'] ?></p><?php endif; ?></div>
    <div class="form-group"><label class="form-label">Bio <small style="text-transform:none;font-weight:400">(optional)</small></label>
      <textarea name="bio" class="form-control" placeholder="Tell us what food you love… 🍜" rows="2" maxlength="200"><?= htmlspecialchars($vals['bio']) ?></textarea>
    </div>
    <button type="submit" class="btn-primary"><i class="fa-solid fa-utensils"></i> Start Craving</button>
  </form>
</div>
<div class="auth-switch">Already have an account? <a href="<?= BASE_URL ?>/login.php">Sign in</a></div>
</div></div>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body></html>
