<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false]);exit;}
$pid=(int)($_POST['post_id']??0);
if($pid) $pdo->prepare('UPDATE posts SET share_count=share_count+1 WHERE id=?')->execute([$pid]);
echo json_encode(['ok'=>true]);
