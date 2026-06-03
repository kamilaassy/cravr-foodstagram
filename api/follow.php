<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false,'error'=>'Unauthorized']);exit;}
$tid=(int)($_POST['user_id']??0);$uid=currentUserId();
if(!$tid||$tid===$uid){echo json_encode(['ok'=>false,'error'=>'Invalid']);exit;}
$ex=$pdo->prepare('SELECT id FROM follows WHERE follower_id=? AND following_id=? LIMIT 1');$ex->execute([$uid,$tid]);
if($ex->fetch()){$pdo->prepare('DELETE FROM follows WHERE follower_id=? AND following_id=?')->execute([$uid,$tid]);$following=false;}
else{$pdo->prepare('INSERT INTO follows(follower_id,following_id) VALUES(?,?)')->execute([$uid,$tid]);$following=true;}
$cnt=$pdo->prepare('SELECT COUNT(*) FROM follows WHERE following_id=?');$cnt->execute([$tid]);
echo json_encode(['ok'=>true,'following'=>$following,'followers'=>(int)$cnt->fetchColumn()]);
