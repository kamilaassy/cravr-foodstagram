<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
if(isLoggedIn()){header('Location:'.BASE_URL.'/feed.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$login=trim($_POST['login']??''); $pwd=$_POST['password']??'';
if(!$login||!$pwd) $error='Please fill in all fields.';
elseif(!loginUser($pdo,$login,$pwd)) $error='Incorrect username/email or password.';
else{header('Location:'.BASE_URL.'/feed.php');exit;}
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="base-url" content="<?= BASE_URL ?>">
<title>Sign In — Cravr</title>
<link rel="icon" href="<?= BASE_URL ?>/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --gold:#D4A017;--gold-d:#B8860B;--gold-l:#FFF8E7;
  --bg:#FAFAFA;--card:#FFFFFF;--text:#1C1C1C;--muted:#7A6040;
  --border:rgba(180,140,60,.18);--input-bg:#FAF8F4;
  --shadow:0 8px 40px rgba(100,70,0,.13);
}
body{font-family:'DM Sans',sans-serif;min-height:100vh;background:var(--bg);display:flex;align-items:stretch;overflow:hidden}

/* LEFT PANEL */
.login-left{
  flex:1;background:var(--gold);position:relative;display:flex;flex-direction:column;
  justify-content:center;align-items:center;padding:48px;overflow:hidden;min-height:100vh;
}
.login-left::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse at 30% 70%, rgba(255,255,255,.18) 0%, transparent 60%),
             radial-gradient(ellipse at 80% 20%, rgba(180,100,0,.25) 0%, transparent 50%);
}
/* Brush stroke SVG bg */
.brush-bg{position:absolute;inset:0;width:100%;height:100%;opacity:.22;pointer-events:none}

.left-content{position:relative;z-index:2;text-align:center;max-width:340px}
.left-logo{font-family:'Playfair Display',serif;font-size:52px;font-weight:900;color:#1C1C1C;letter-spacing:-2px;line-height:1;margin-bottom:6px}
.left-logo span{color:#fff}
.left-tagline{font-size:15px;color:rgba(28,28,28,.75);font-weight:500;margin-bottom:40px;letter-spacing:.2px}

/* Food illustration circle */
.food-circle{
  width:180px;height:180px;border-radius:50%;
  background:#fff;margin:0 auto 36px;
  display:flex;align-items:center;justify-content:center;
  font-size:80px;
  box-shadow:0 12px 48px rgba(0,0,0,.18), 0 2px 8px rgba(0,0,0,.1);
  position:relative;
  animation:float 3.5s ease-in-out infinite;
}
.food-circle::before{
  content:'';position:absolute;
  width:220px;height:220px;border-radius:50%;
  background:rgba(255,255,255,.15);
  z-index:-1;
}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}

.left-cta{font-size:22px;font-weight:700;color:#1C1C1C;margin-bottom:6px;font-family:'Playfair Display',serif}
.left-sub{font-size:14px;color:rgba(28,28,28,.65);font-weight:400}

/* Decorative dots */
.deco-dots{position:absolute;bottom:40px;left:50%;transform:translateX(-50%);display:flex;gap:8px;z-index:2}
.deco-dot{width:8px;height:8px;border-radius:50%;background:rgba(28,28,28,.25)}
.deco-dot:nth-child(2){background:rgba(28,28,28,.55);transform:scale(1.3)}

/* RIGHT PANEL */
.login-right{
  width:500px;flex-shrink:0;display:flex;flex-direction:column;
  justify-content:center;padding:56px 48px;background:var(--card);
  box-shadow:-8px 0 48px rgba(100,70,0,.08);
  position:relative;overflow:hidden;
}
.login-right::before{
  content:'';position:absolute;top:-80px;right:-80px;
  width:260px;height:260px;border-radius:50%;
  background:rgba(212,160,23,.06);pointer-events:none;
}
.login-right::after{
  content:'';position:absolute;bottom:-60px;left:-60px;
  width:200px;height:200px;border-radius:50%;
  background:rgba(212,160,23,.04);pointer-events:none;
}

.right-header{margin-bottom:36px;position:relative;z-index:1}
.right-welcome{font-family:'Playfair Display',serif;font-size:34px;font-weight:900;color:var(--text);line-height:1.1;margin-bottom:6px}
.right-welcome em{color:var(--gold);font-style:normal}
.right-sub{font-size:14px;color:var(--muted);font-weight:400}

/* Food icons top right */
.food-icons{position:absolute;top:40px;right:40px;display:flex;gap:6px;font-size:22px;opacity:.6}

/* Form */
.form-group{margin-bottom:18px;position:relative;z-index:1}
.input-wrap{position:relative}
.input-wrap i.ico{
  position:absolute;left:16px;top:50%;transform:translateY(-50%);
  color:var(--muted);font-size:14px;pointer-events:none;
}
.inp{
  width:100%;padding:14px 16px 14px 44px;
  border:1.5px solid var(--border);border-radius:14px;
  background:var(--input-bg);color:var(--text);font-size:14px;
  font-family:'DM Sans',sans-serif;outline:none;
  transition:border-color .2s,box-shadow .2s,background .2s;
}
.inp:focus{
  border-color:var(--gold);
  box-shadow:0 0 0 4px rgba(212,160,23,.1);
  background:#fff;
}
.inp.err{border-color:#E63946}
.inp::placeholder{color:#BBA882}
.eye-btn{
  position:absolute;right:14px;top:50%;transform:translateY(-50%);
  background:none;border:none;cursor:pointer;color:var(--muted);
  padding:4px;font-size:14px;transition:color .15s;
}
.eye-btn:hover{color:var(--gold)}

/* Error */
.alert-err{
  background:rgba(230,57,70,.08);color:#C0392B;
  border:1px solid rgba(230,57,70,.2);border-radius:12px;
  padding:11px 14px;font-size:13px;margin-bottom:20px;
  display:flex;align-items:center;gap:8px;position:relative;z-index:1;
}

/* Submit btn */
.btn-signin{
  width:100%;padding:15px;border:none;border-radius:14px;
  background:linear-gradient(135deg,#D4A017 0%,#C9A84C 100%);
  color:#1C1C1C;font-size:15px;font-weight:700;
  font-family:'DM Sans',sans-serif;cursor:pointer;
  box-shadow:0 6px 24px rgba(212,160,23,.4);
  transition:transform .15s,box-shadow .15s,opacity .15s;
  display:flex;align-items:center;justify-content:center;gap:8px;
  margin-top:8px;position:relative;z-index:1;letter-spacing:.3px;
}
.btn-signin:hover{transform:translateY(-1px);box-shadow:0 8px 32px rgba(212,160,23,.5)}
.btn-signin:active{transform:scale(.98)}

.signup-link{
  text-align:center;margin-top:28px;font-size:13px;color:var(--muted);
  position:relative;z-index:1;
}
.signup-link a{color:var(--gold);font-weight:600;text-decoration:none}
.signup-link a:hover{text-decoration:underline}

/* Mobile: stack vertically */
@media(max-width:768px){
  body{flex-direction:column;overflow:auto}
  .login-left{min-height:280px;padding:36px 24px}
  .food-circle{width:120px;height:120px;font-size:52px;margin-bottom:20px}
  .left-logo{font-size:38px}
  .left-cta{font-size:18px}
  .login-right{width:100%;padding:36px 24px;box-shadow:none}
  .right-welcome{font-size:26px}
}
</style>
</head>
<body>
<script>(function(){var d=localStorage.getItem('cravr_dark');if(d==='1'||(d===null&&window.matchMedia('(prefers-color-scheme:dark)').matches)){document.body.classList.add('dark');}})();</script>

<!-- LEFT PANEL -->
<div class="login-left">
  <!-- Brush strokes decoration -->
  <svg class="brush-bg" viewBox="0 0 600 800" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
    <ellipse cx="80" cy="200" rx="320" ry="80" fill="#fff" transform="rotate(-15 80 200)"/>
    <ellipse cx="500" cy="600" rx="280" ry="70" fill="#fff" transform="rotate(10 500 600)"/>
    <ellipse cx="300" cy="400" rx="200" ry="50" fill="#fff" transform="rotate(-5 300 400)"/>
  </svg>

  <div class="left-content">
    <div class="left-logo">Crav<span>r</span></div>
    <div class="left-tagline">Share food you actually love 🍜</div>
    <div class="food-circle">🍽️</div>
    <div class="left-cta">Unlock your food world</div>
    <div class="left-sub">Sign in and start craving</div>
  </div>

  <div class="deco-dots">
    <div class="deco-dot"></div>
    <div class="deco-dot"></div>
    <div class="deco-dot"></div>
  </div>
</div>

<!-- RIGHT PANEL -->
<div class="login-right">
  <div class="food-icons">🍔 🧋</div>

  <div class="right-header">
    <div class="right-welcome">Welcome<em>!</em></div>
    <div class="right-sub">Sign in to continue to Cravr</div>
  </div>

  <?php if($error): ?>
  <div class="alert-err"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <div class="input-wrap">
        <i class="fa-solid fa-user ico"></i>
        <input type="text" name="login" class="inp<?= $error?' err':'' ?>"
          placeholder="Username or email"
          value="<?= htmlspecialchars($_POST['login']??'') ?>"
          required autocomplete="username">
      </div>
    </div>
    <div class="form-group">
      <div class="input-wrap">
        <i class="fa-solid fa-lock ico"></i>
        <input type="password" name="password" id="pwd" class="inp<?= $error?' err':'' ?>"
          placeholder="Password" required autocomplete="current-password">
        <button type="button" class="eye-btn" onclick="var e=document.getElementById('pwd'),i=document.getElementById('ei');e.type=e.type==='password'?'text':'password';i.className=e.type==='password'?'fa-regular fa-eye':'fa-regular fa-eye-slash'">
          <i id="ei" class="fa-regular fa-eye"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn-signin">
      <i class="fa-solid fa-right-to-bracket"></i> Sign In
    </button>
  </form>

  <div class="signup-link">
    New to Cravr? <a href="<?= BASE_URL ?>/register.php">Create account</a>
  </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>