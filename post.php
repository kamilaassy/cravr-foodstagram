<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin(); refreshSession($pdo);
$cu=$cu=currentUser();
$postId=(int)($_GET['id']??0);
$p=getPost($pdo,$postId,$cu['id']);
if(!$p){header('Location:'.BASE_URL.'/feed.php');exit;}
$comments=getComments($pdo,$postId);
$imgs=$p['image_list']??[];
$postUrl=BASE_URL.'/post.php?id='.$p['id'];
$isOwn=($p['user_id']==$cu['id']);
$isFollowing=isFollowing($pdo,$cu['id'],$p['user_id']);
$pageTitle=htmlspecialchars($p['name'])."'s post";
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="detail-wrap">
<div class="detail-grid">
  <div class="detail-images">
    <div class="post-images carousel-wrap" style="height:100%;aspect-ratio:unset;min-height:340px">
      <div class="carousel-track" style="height:100%">
        <?php if($imgs): foreach($imgs as $img): ?><div class="carousel-slide"><img src="<?= UPLOAD_URL.htmlspecialchars($img) ?>" alt="Food" style="width:100%;height:100%;object-fit:cover"></div><?php endforeach;
        else: ?><div class="carousel-slide" style="display:flex;align-items:center;justify-content:center;height:100%;font-size:100px;background:var(--card2)">🍽️</div><?php endif; ?>
      </div>
      <?php if(count($imgs)>1): ?>
        <button class="carousel-nav carousel-prev"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="carousel-nav carousel-next"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="carousel-dots"><?php foreach($imgs as $i=>$_): ?><div class="carousel-dot<?= $i===0?' active':'' ?>"></div><?php endforeach; ?></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="detail-side">
    <div class="detail-header" style="display:flex;align-items:center;gap:10px">
      <a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($p['username']) ?>">
        <?php if($p['avatar']&&file_exists(UPLOAD_DIR.$p['avatar'])): ?><img src="<?= avatarUrl($p['avatar']) ?>" class="post-avatar" alt=""><?php else: ?><div class="post-avatar-ring"><?= strtoupper(mb_substr($p['username'],0,1)) ?></div><?php endif; ?>
      </a>
      <div style="flex:1;min-width:0">
        <div style="font-weight:600;font-size:14px"><a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($p['username']) ?>"><?= htmlspecialchars($p['name']) ?></a><span style="font-weight:400;color:var(--muted);font-size:12px"> @<?= htmlspecialchars($p['username']) ?></span></div>
        <div style="font-size:11px;color:var(--muted)"><?= date('M d, Y · H:i',strtotime($p['created_at'])) ?></div>
      </div>
      <?php if(!$isOwn): ?><button class="btn-follow follow-btn<?= $isFollowing?' following':'' ?>" data-user-id="<?= $p['user_id'] ?>"><?= $isFollowing?'Following':'Follow' ?></button><?php endif; ?>
    </div>
    <div class="detail-info">
      <?php if($p['category_name']): ?><div class="cat-badge" style="display:inline-flex;margin:0 0 8px;color:<?= htmlspecialchars($p['category_color']) ?>;border-color:<?= htmlspecialchars($p['category_color']) ?>30;background:<?= htmlspecialchars($p['category_color']) ?>12"><?= htmlspecialchars($p['category_emoji'].' '.$p['category_name']) ?></div><?php endif; ?>
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
        <div>
          <div class="avg-rating" data-post-id="<?= $p['id'] ?>"><?= starsHtml($p['avg_rating']) ?><?= $p['rating_count']>0?' <span style="font-size:11px;color:var(--muted)">('.$p['rating_count'].' ratings)</span>':'' ?></div>
        </div>
        <div>
          <div style="font-size:11px;color:var(--muted);margin-bottom:4px">Your rating:</div>
          <div class="stars-interactive" data-post-id="<?= $p['id'] ?>"><?php for($i=1;$i<=5;$i++): ?><span class="star<?= $p['my_rating']>=$i?' filled':'' ?>" data-value="<?= $i ?>">★</span><?php endfor; ?></div>
        </div>
      </div>
      <?php if(!empty($p['taste_tags'])): ?><div style="display:flex;flex-wrap:wrap;gap:5px;margin-top:8px"><?php foreach($p['taste_tags'] as $t): ?><span class="taste-tag"><?= htmlspecialchars($t['emoji'].' '.$t['name']) ?></span><?php endforeach; ?></div><?php endif; ?>
    </div>
    <?php if($p['caption']): ?><div class="detail-caption"><strong style="margin-right:4px"><?= htmlspecialchars($p['username']) ?></strong><?= formatCaption($p['caption']) ?></div><?php endif; ?>
    <?php if($p['location_name']): ?>
    <div style="padding:0 14px 10px;font-size:12px;color:var(--gold);display:flex;align-items:center;gap:5px;flex-shrink:0"><i class="fa-solid fa-location-dot"></i><div><div style="font-weight:500"><?= htmlspecialchars($p['location_name']) ?></div><?php if($p['location_lat']&&$p['location_lng']): ?><a href="https://maps.google.com/?q=<?= $p['location_lat'] ?>,<?= $p['location_lng'] ?>" target="_blank" rel="noopener" style="font-size:11px;color:var(--gold)"><i class="fa-brands fa-google"></i> Open in Google Maps</a><?php endif; ?></div></div>
    <?php if($p['location_lat']&&$p['location_lng']): ?><div class="detail-map" id="dMap"></div><?php endif; ?>
    <?php endif; ?>
    <div style="display:flex;align-items:center;gap:2px;padding:10px 10px 8px;border-top:1px solid var(--border);border-bottom:1px solid var(--border);flex-shrink:0">
      <button class="action-btn like-btn<?= $p['is_liked']?' liked':'' ?>" data-post-id="<?= $p['id'] ?>"><i class="fa-<?= $p['is_liked']?'solid':'regular' ?> fa-heart"></i></button>
      <a class="action-btn" href="#cInp"><i class="fa-regular fa-comment"></i></a>
      <button class="action-btn share-btn" data-post-id="<?= $p['id'] ?>" data-url="<?= $postUrl ?>"><i class="fa-regular fa-paper-plane"></i></button>
      <div style="margin-left:auto;font-size:12px;color:var(--muted)"><span class="like-count" data-post-id="<?= $p['id'] ?>"><?= $p['like_count'] ?></span> likes &nbsp;·&nbsp; <?= $p['comment_count'] ?> comments</div>
    </div>
    <div class="comments-section" id="comments">
      <?php if(!$comments): ?><div style="text-align:center;padding:20px;color:var(--muted);font-size:13px"><i class="fa-regular fa-comment" style="font-size:28px;display:block;margin-bottom:8px;opacity:.35"></i>No comments yet. Be first!</div><?php endif; ?>
      <?php foreach($comments as $c): ?>
      <div class="comment-item"><a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($c['username']) ?>"><?php if($c['avatar']&&file_exists(UPLOAD_DIR.$c['avatar'])): ?><img src="<?= avatarUrl($c['avatar']) ?>" alt=""><?php else: ?><div class="c-avatar"><?= strtoupper(mb_substr($c['username'],0,1)) ?></div><?php endif; ?></a><div class="comment-body"><div class="comment-text"><a href="<?= BASE_URL ?>/profile.php?u=<?= urlencode($c['username']) ?>" style="font-weight:600;margin-right:4px"><?= htmlspecialchars($c['username']) ?></a><?= formatCaption($c['content']) ?></div><div class="comment-time"><?= timeAgo($c['created_at']) ?></div></div></div>
      <?php endforeach; ?>
    </div>
    <div class="comment-form" id="cInp">
      <?php if($cu['avatar']&&file_exists(UPLOAD_DIR.$cu['avatar'])): ?><img src="<?= avatarUrl($cu['avatar']) ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;flex-shrink:0" alt=""><?php else: ?><div class="c-avatar" style="width:32px;height:32px;flex-shrink:0"><?= strtoupper(mb_substr($cu['username'],0,1)) ?></div><?php endif; ?>
      <div class="comment-input-wrap"><textarea class="comment-input" id="cTxt" placeholder="Add a comment…" rows="1" oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px';document.getElementById('cSend').classList.toggle('ready',this.value.trim().length>0)"></textarea><button class="comment-send" id="cSend"><i class="fa-solid fa-paper-plane"></i></button></div>
    </div>
  </div>
</div>
<?php if($isOwn): ?><div style="text-align:right;margin-top:12px"><button onclick="delPost(<?= $p['id'] ?>)" class="btn-secondary" style="color:#E63946;border-color:#E63946;font-size:13px;padding:7px 16px"><i class="fa-solid fa-trash"></i> Delete Post</button></div><?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
  async function submitComment(){
    const txt=document.getElementById('cTxt').value.trim(); if(!txt) return;
    const btn=document.getElementById('cSend'); btn.disabled=true;
    const fd=new FormData(); fd.append('post_id',<?= $p['id'] ?>); fd.append('content',txt); fd.append('csrf',document.querySelector('meta[name="csrf"]').content);
    try{const r=await fetch(BASE+'/api/comment.php',{method:'POST',body:fd});const d=await r.json();btn.disabled=false;
      if(!d.ok){toast(d.error||'Error');return;}
      const sec=document.getElementById('comments'); sec.querySelector('[style*="text-align:center"]')?.remove();
      const div=document.createElement('div');div.className='comment-item';
      div.innerHTML=`<div class="c-avatar" style="width:30px;height:30px;flex-shrink:0"><?= strtoupper(mb_substr($cu['username'],0,1)) ?></div><div class="comment-body"><div class="comment-text"><strong style="margin-right:4px"><?= htmlspecialchars($cu['username']) ?></strong>${txt.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div><div class="comment-time">just now</div></div>`;
      sec.appendChild(div); sec.scrollTop=sec.scrollHeight;
      document.getElementById('cTxt').value=''; document.getElementById('cSend').classList.remove('ready');
    }catch{btn.disabled=false;toast('Network error');}
  }
  document.getElementById('cSend').addEventListener('click',submitComment);
  document.getElementById('cTxt').addEventListener('keydown',e=>{if(e.key==='Enter'&&!e.shiftKey){e.preventDefault();submitComment();}});
  <?php if($p['location_lat']&&$p['location_lng']): ?>
  initDetailMap('dMap',<?= (float)$p['location_lat'] ?>,<?= (float)$p['location_lng'] ?>,'<?= addslashes(htmlspecialchars($p['location_name'])) ?>');
  <?php endif; ?>
  window.delPost=async function(id){if(!confirm('Delete this post? Cannot be undone.'))return;const fd=new FormData();fd.append('post_id',id);fd.append('csrf',document.querySelector('meta[name="csrf"]').content);const r=await fetch(BASE+'/api/delete_post.php',{method:'POST',body:fd});const d=await r.json();if(d.ok){toast('Deleted');setTimeout(()=>window.location.href=BASE+'/feed.php',700);}else toast(d.error||'Failed');};
});
</script>
<?php include __DIR__.'/includes/footer.php'; ?>
