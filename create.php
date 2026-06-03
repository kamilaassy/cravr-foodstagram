<?php
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/includes/auth.php';
require_once __DIR__.'/includes/functions.php';
requireLogin();
$cu = currentUser();
$cats = getCategories($pdo);
$tags = getTasteTags($pdo);
$pageTitle = 'New Post';

if($_SERVER['REQUEST_METHOD']==='POST'){
  header('Content-Type: application/json');
  $caption  = trim($_POST['caption']??'');
  $locName  = trim($_POST['location_name']??'');
  $locLat   = !empty($_POST['location_lat'])  ? (float)$_POST['location_lat']  : null;
  $locLng   = !empty($_POST['location_lng'])  ? (float)$_POST['location_lng']  : null;
  $catId    = !empty($_POST['category_id'])   ? (int)$_POST['category_id']     : null;
  $tagIds   = !empty($_POST['tag_ids'])       ? array_map('intval', explode(',', $_POST['tag_ids'])) : [];
  $pdo->prepare('INSERT INTO posts(user_id,caption,location_name,location_lat,location_lng,category_id) VALUES(?,?,?,?,?,?)')->execute([$cu['id'],$caption,$locName?:null,$locLat,$locLng,$catId]);
  $postId = (int)$pdo->lastInsertId();
  if($tagIds){
    $ts=$pdo->prepare('INSERT IGNORE INTO post_taste_tags(post_id,tag_id) VALUES(?,?)');
    foreach($tagIds as $tid) if($tid) $ts->execute([$postId,$tid]);
  }
  if(!empty($_FILES['images']['name'])){
    $is=$pdo->prepare('INSERT INTO post_images(post_id,image_path,order_num) VALUES(?,?,?)');
    $cnt=min(count($_FILES['images']['name']),3); $ord=0;
    for($i=0;$i<$cnt;$i++){
      if(empty($_FILES['images']['tmp_name'][$i])) continue;
      $f=['name'=>$_FILES['images']['name'][$i],'tmp_name'=>$_FILES['images']['tmp_name'][$i],'type'=>$_FILES['images']['type'][$i],'size'=>$_FILES['images']['size'][$i]];
      $path=uploadImage($f,'food'); if($path) $is->execute([$postId,$path,$ord++]);
    }
  }
  echo json_encode(['ok'=>true,'post_id'=>$postId]); exit;
}
?>
<?php include __DIR__.'/includes/header.php'; ?>
<div class="create-wrap">
  <div class="create-header"><div class="nav-logo-icon" style="width:38px;height:38px;border-radius:11px;flex-shrink:0">✍️</div><h1>New Post</h1></div>
  <div class="card" style="padding:22px">
    <form id="cf" action="create.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
      <input type="hidden" name="category_id" id="selCat">
      <input type="hidden" name="tag_ids" id="selTags">

      <div class="section-label"><i class="fa-solid fa-images"></i> Food Photos (max 3)</div>
      <div id="uploadZone" class="upload-zone"><i class="fa-solid fa-cloud-arrow-up"></i><p>Click or drag photos here</p><small>JPG, PNG, WEBP · Max 15MB each</small></div>
      <div id="previewArea" style="display:none"><div class="img-preview-grid one" id="previewGrid"></div><label for="imgInp" style="display:inline-flex;align-items:center;gap:5px;margin-top:8px;font-size:13px;color:var(--gold);cursor:pointer"><i class="fa-solid fa-plus"></i> Add more</label></div>
      <input type="file" id="imgInp" accept="image/*" multiple style="display:none">

      <div class="section-label" style="margin-top:18px"><i class="fa-solid fa-pen"></i> Caption</div>
      <div class="caption-wrap">
        <textarea id="cap" name="caption" class="caption-textarea" placeholder="Describe this dish… @mention #hashtag 🍽️" maxlength="2200" rows="4"></textarea>
        <div id="mdd" class="mention-dropdown"></div>
      </div>
      <div style="text-align:right;font-size:11px;color:var(--muted);margin-top:3px"><span id="capN">0</span>/2200</div>

      <div class="section-label" style="margin-top:18px"><i class="fa-solid fa-utensils"></i> Category</div>
      <div class="cat-selector" id="catSel">
        <?php foreach($cats as $c): ?>
        <button type="button" class="cat-opt" data-id="<?= $c['id'] ?>" onclick="toggleCat(this)"><?= htmlspecialchars($c['emoji'].' '.$c['name']) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="section-label" style="margin-top:18px"><i class="fa-solid fa-fire"></i> Taste Tags <small style="font-weight:400;text-transform:none">(pick up to 5)</small></div>
      <div class="tag-selector" id="tagSel">
        <?php foreach($tags as $t): ?>
        <button type="button" class="tag-opt" data-id="<?= $t['id'] ?>" style="--tc:<?= htmlspecialchars($t['color']) ?>" onclick="toggleTag(this)"><?= htmlspecialchars($t['emoji'].' '.$t['name']) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="section-label" style="margin-top:18px"><i class="fa-solid fa-location-dot"></i> Location</div>
      <div class="location-search-wrap">
        <div class="input-icon-wrap"><i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="locS" class="form-control" placeholder="Search restaurant or place…" autocomplete="off">
        </div>
        <div class="location-results" id="locR"></div>
        <input type="hidden" name="location_name" id="locN">
        <input type="hidden" name="location_lat"  id="locLat">
        <input type="hidden" name="location_lng"  id="locLng">
      </div>
      <div id="chosenLoc" style="display:none" class="location-chosen"><i class="fa-solid fa-location-dot"></i><span id="chosenLbl"></span><button type="button" onclick="clearLoc()"><i class="fa-solid fa-xmark"></i></button></div>
      <div id="locationMap"></div>
      <button type="button" onclick="useGPS()" class="btn-secondary" style="margin-top:10px;font-size:13px"><i class="fa-solid fa-crosshairs"></i> Use GPS</button>

      <div class="divider"></div>
      <button type="submit" class="btn-primary submit-btn"><i class="fa-solid fa-paper-plane"></i> Post Now</button>
    </form>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
let files=[];
function renderPrev(){
  const z=document.getElementById('uploadZone'),a=document.getElementById('previewArea'),g=document.getElementById('previewGrid');
  if(!files.length){z.style.display='flex';a.style.display='none';return;}
  z.style.display='none';a.style.display='block';
  g.className='img-preview-grid '+['','one','two',''][Math.min(files.length,3)];
  g.innerHTML=files.map((f,i)=>`<div class="img-thumb-wrap"><img src="${f.url}" alt=""><button type="button" class="img-remove" onclick="removeImg(${i})">✕</button></div>`).join('');
}
window.removeImg=function(i){URL.revokeObjectURL(files[i].url);files.splice(i,1);renderPrev();};
function addFiles(fl){for(const f of fl){if(files.length>=3){toast('Max 3 photos');break;}if(!f.type.startsWith('image/'))continue;files.push({file:f,url:URL.createObjectURL(f)});} renderPrev();}
const z=document.getElementById('uploadZone'),inp=document.getElementById('imgInp');
z.addEventListener('click',()=>inp.click());
z.addEventListener('dragover',e=>{e.preventDefault();z.classList.add('drag-over');});
z.addEventListener('dragleave',()=>z.classList.remove('drag-over'));
z.addEventListener('drop',e=>{e.preventDefault();z.classList.remove('drag-over');addFiles(Array.from(e.dataTransfer.files));});
inp.addEventListener('change',function(){addFiles(Array.from(this.files));this.value='';});
document.getElementById('cap').addEventListener('input',function(){document.getElementById('capN').textContent=this.value.length;});
initMentionAutocomplete(document.getElementById('cap'),document.getElementById('mdd'));
initLocationSearch({inputId:'locS',resultsId:'locR',latId:'locLat',lngId:'locLng',nameId:'locN',mapDivId:'locationMap'});
document.getElementById('locR').addEventListener('click',e=>{const item=e.target.closest('.location-item');if(!item)return;document.getElementById('chosenLoc').style.display='flex';document.getElementById('chosenLbl').textContent=document.getElementById('locS').value;});
window.clearLoc=function(){['locN','locLat','locLng','locS'].forEach(id=>document.getElementById(id).value='');document.getElementById('chosenLoc').style.display='none';document.getElementById('locationMap').style.display='none';};
window.useGPS=function(){if(!navigator.geolocation){toast('GPS not available');return;}toast('📡 Finding location…');
  navigator.geolocation.getCurrentPosition(async pos=>{
    const lat=pos.coords.latitude.toFixed(6),lng=pos.coords.longitude.toFixed(6);
    document.getElementById('locLat').value=lat;document.getElementById('locLng').value=lng;
    try{const r=await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=en`);const d=await r.json();const name=d.display_name?.split(',')[0]||`${lat},${lng}`;document.getElementById('locN').value=d.display_name?.substring(0,255)||'';document.getElementById('locS').value=name;document.getElementById('chosenLoc').style.display='flex';document.getElementById('chosenLbl').textContent=name;}catch{document.getElementById('locN').value=`${lat},${lng}`;document.getElementById('locS').value=`${lat},${lng}`;document.getElementById('chosenLoc').style.display='flex';document.getElementById('chosenLbl').textContent=`${lat},${lng}`;}
    toast('✅ Location found!');
  },err=>toast('❌ '+err.message));
};
// Category single select
let selCatId=null;
window.toggleCat=function(btn){document.querySelectorAll('.cat-opt').forEach(b=>b.classList.remove('selected'));if(selCatId==btn.dataset.id){selCatId=null;document.getElementById('selCat').value='';}else{btn.classList.add('selected');selCatId=btn.dataset.id;document.getElementById('selCat').value=selCatId;}};
// Tags multi select (max 5)
let selTags=new Set();
window.toggleTag=function(btn){const id=btn.dataset.id;if(selTags.has(id)){selTags.delete(id);btn.classList.remove('selected');btn.style.background='';btn.style.borderColor='';}else{if(selTags.size>=5){toast('Max 5 taste tags');return;}selTags.add(id);btn.classList.add('selected');btn.style.background=btn.style.getPropertyValue('--tc')+'22';btn.style.borderColor=btn.style.getPropertyValue('--tc');btn.style.color='var(--text)';}document.getElementById('selTags').value=[...selTags].join(',');};
// Submit
document.getElementById('cf').addEventListener('submit',async function(e){
  e.preventDefault(); const btn=this.querySelector('.submit-btn');
  btn.disabled=true;btn.innerHTML='<span class="spinner"></span> Posting…';
  const fd=new FormData(this); fd.delete('images[]');
  files.forEach(f=>fd.append('images[]',f.file,f.file.name));
  try{const r=await fetch(this.action,{method:'POST',body:fd});const d=await r.json();
    if(d.ok){toast('🎉 Post created!');setTimeout(()=>window.location.href=BASE+'/feed.php',800);}
    else{btn.disabled=false;btn.innerHTML='<i class="fa-solid fa-paper-plane"></i> Post Now';toast('Error: '+(d.error||'Failed'));}
  }catch{btn.disabled=false;btn.innerHTML='<i class="fa-solid fa-paper-plane"></i> Post Now';toast('Network error');}
});
});
</script>
<?php include __DIR__.'/includes/footer.php'; ?>
