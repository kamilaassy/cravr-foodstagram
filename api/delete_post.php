<?php
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json');
if(!isLoggedIn()){echo json_encode(['ok'=>false,'error'=>'Unauthorized']);exit;}
$pid=(int)($_POST['post_id']??0);$uid=currentUserId();
$p=$pdo->prepare('SELECT user_id FROM posts WHERE id=? LIMIT 1');$p->execute([$pid]);$post=$p->fetch();
if(!$post){echo json_encode(['ok'=>false,'error'=>'Not found']);exit;}
if($post['user_id']!=$uid){echo json_encode(['ok'=>false,'error'=>'Forbidden']);exit;}
$imgs=$pdo->prepare('SELECT image_path FROM post_images WHERE post_id=?');$imgs->execute([$pid]);
foreach($imgs->fetchAll() as $img){$path=UPLOAD_DIR.$img['image_path'];if(file_exists($path))@unlink($path);}
$pdo->prepare('DELETE FROM posts WHERE id=?')->execute([$pid]);
echo json_encode(['ok'=>true]);
