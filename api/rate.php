<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false,'error'=>'Unauthorized']);exit;}
$uid = currentUserId();
error_log("DEBUG: uid=$uid, session=" . json_encode($_SESSION));
if($uid === 0){
    echo json_encode(['ok'=>false,'error'=>'uid is 0, session kosong']);
    exit;
}
$pid=(int)($_POST['post_id']??0);$score=(int)($_POST['score']??0);$uid=currentUserId();
if(!$pid||$score<1||$score>5){echo json_encode(['ok'=>false,'error'=>'Invalid']);exit;}
$pdo->prepare('INSERT INTO ratings(user_id,post_id,score) VALUES(?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score)')->execute([$uid,$pid,$score]);
// Update user taste prefs based on post taste tags
$tags=$pdo->prepare('SELECT tag_id FROM post_taste_tags WHERE post_id=?');$tags->execute([$pid]);
foreach($tags->fetchAll() as $t){
  $pdo->prepare('INSERT INTO user_taste_prefs(user_id,tag_id,score) VALUES(?,?,?) ON DUPLICATE KEY UPDATE score=score+?')->execute([$uid,$t['tag_id'],$score,$score]);
}
$avg=$pdo->prepare('SELECT AVG(score) AS a,COUNT(*) AS c FROM ratings WHERE post_id=?');$avg->execute([$pid]);
$row=$avg->fetch();
echo json_encode(['ok'=>true,'avg'=>round((float)$row['a'],1),'count'=>(int)$row['c']]);
