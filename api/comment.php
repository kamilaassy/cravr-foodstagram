<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false,'error'=>'Unauthorized']);exit;}
$pid=(int)($_POST['post_id']??0);$content=trim($_POST['content']??'');$uid=currentUserId();
if(!$pid||!$content){echo json_encode(['ok'=>false,'error'=>'Missing fields']);exit;}
if(mb_strlen($content)>1000){echo json_encode(['ok'=>false,'error'=>'Too long']);exit;}
$pdo->prepare('INSERT INTO comments(user_id,post_id,content) VALUES(?,?,?)')->execute([$uid,$pid,$content]);
echo json_encode(['ok'=>true,'comment_id'=>(int)$pdo->lastInsertId()]);
