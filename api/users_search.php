<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode([]);exit;}
$q=trim($_GET['q']??'');
$s=$pdo->prepare('SELECT id,username,name,avatar FROM users WHERE username LIKE ? OR name LIKE ? ORDER BY username LIMIT 8');
$s->execute(["%$q%","%$q%"]);$rows=$s->fetchAll();
foreach($rows as &$r) $r['avatar_url']=$r['avatar']&&file_exists(UPLOAD_DIR.$r['avatar'])?UPLOAD_URL.$r['avatar']:'';
echo json_encode($rows);
