<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false,'error'=>'Unauthorized']);exit;}
$pid=(int)($_POST['post_id']??0); $uid=currentUserId();
if(!$pid){echo json_encode(['ok'=>false,'error'=>'Missing post_id']);exit;}
$ex=$pdo->prepare('SELECT id FROM likes WHERE user_id=? AND post_id=? LIMIT 1');$ex->execute([$uid,$pid]);
if($ex->fetch()){$pdo->prepare('DELETE FROM likes WHERE user_id=? AND post_id=?')->execute([$uid,$pid]);$liked=false;}
else{$pdo->prepare('INSERT INTO likes(user_id,post_id) VALUES(?,?)')->execute([$uid,$pid]);$liked=true;}
$cnt=$pdo->prepare('SELECT COUNT(*) FROM likes WHERE post_id=?');$cnt->execute([$pid]);
echo json_encode(['ok'=>true,'liked'=>$liked,'count'=>(int)$cnt->fetchColumn()]);
