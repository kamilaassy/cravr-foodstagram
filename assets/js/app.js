/* ================================================================
   CRAVR — app.js  |  Truffle Black Edition
   ================================================================ */
const BASE = document.querySelector('meta[name="base-url"]')?.content || '';

/* ── Dark mode ──────────────────────────────────────────────────── */
(function(){
  const s = localStorage.getItem('cravr_dark');
  if (s === '1' || (!s && window.matchMedia('(prefers-color-scheme:dark)').matches))
    document.body.classList.add('dark');
})();
function toggleDark(){
  const d = document.body.classList.toggle('dark');
  localStorage.setItem('cravr_dark', d ? '1' : '0');
  const ic = document.getElementById('darkIcon');
  if (ic) ic.className = d ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
}

/* ── Toast ──────────────────────────────────────────────────────── */
function toast(msg, dur=2800){
  document.querySelectorAll('.toast').forEach(t=>t.remove());
  const el = Object.assign(document.createElement('div'),{className:'toast',textContent:msg});
  document.body.appendChild(el);
  setTimeout(()=>el.remove(), dur);
}
function getCsrf(){ return document.querySelector('meta[name="csrf"]')?.content||''; }

/* ── Like ───────────────────────────────────────────────────────── */
document.addEventListener('click', async e=>{
  const btn = e.target.closest('.like-btn'); if(!btn) return;
  e.preventDefault(); e.stopPropagation();
  const pid = btn.dataset.postId, icon = btn.querySelector('i');
  btn.disabled = true;
  const fd = new FormData(); fd.append('post_id',pid); fd.append('csrf',getCsrf());
  try{
    const r = await fetch(BASE+'/api/like.php',{method:'POST',body:fd});
    const d = await r.json(); btn.disabled=false;
    if(!d.ok){toast(d.error||'Error');return;}
    btn.classList.toggle('liked', d.liked);
    icon.className = d.liked ? 'fa-solid fa-heart':'fa-regular fa-heart';
    if(d.liked){icon.classList.add('like-pop');icon.addEventListener('animationend',()=>icon.classList.remove('like-pop'),{once:true});}
    document.querySelectorAll(`.like-count[data-post-id="${pid}"]`).forEach(el=>el.textContent=d.count);
  }catch{btn.disabled=false;toast('Network error');}
});

/* ── Inline comment ─────────────────────────────────────────────── */
document.addEventListener('input', e=>{
  const inp = e.target.closest('.inline-comment-input'); if(!inp) return;
  const btn = inp.closest('.inline-comment')?.querySelector('.inline-submit');
  if(btn) btn.classList.toggle('active', inp.value.trim().length>0);
});
document.addEventListener('click', async e=>{
  const btn = e.target.closest('.inline-submit'); if(!btn) return;
  e.preventDefault();
  const wrap=btn.closest('.inline-comment'), inp=wrap.querySelector('.inline-comment-input');
  const txt=inp.value.trim(); if(!txt) return;
  const pid=btn.dataset.postId; btn.disabled=true;
  const fd=new FormData(); fd.append('post_id',pid); fd.append('content',txt); fd.append('csrf',getCsrf());
  try{
    const r=await fetch(BASE+'/api/comment.php',{method:'POST',body:fd});
    const d=await r.json(); btn.disabled=false;
    if(!d.ok){toast(d.error||'Error');return;}
    inp.value=''; btn.classList.remove('active');
    document.querySelectorAll(`.comment-count[data-post-id="${pid}"]`).forEach(el=>el.textContent=parseInt(el.textContent||0)+1);
    toast('✨ Comment added!');
  }catch{btn.disabled=false;toast('Network error');}
});

/* ── Share ──────────────────────────────────────────────────────── */
document.addEventListener('click', async e=>{
  const btn=e.target.closest('.share-btn'); if(!btn) return;
  e.preventDefault(); e.stopPropagation();
  const url=btn.dataset.url||location.href;
  try{ if(navigator.share) await navigator.share({title:'Cravr',url});
       else{ await navigator.clipboard.writeText(url); toast('🔗 Link copied!'); }
  }catch{}
  const fd=new FormData(); fd.append('post_id',btn.dataset.postId); fd.append('csrf',getCsrf());
  fetch(BASE+'/api/share.php',{method:'POST',body:fd});
});

/* ── Follow ─────────────────────────────────────────────────────── */
document.addEventListener('click', async e=>{
  const btn=e.target.closest('.follow-btn'); if(!btn) return;
  e.preventDefault(); btn.disabled=true;
  const fd=new FormData(); fd.append('user_id',btn.dataset.userId); fd.append('csrf',getCsrf());
  try{
    const r=await fetch(BASE+'/api/follow.php',{method:'POST',body:fd});
    const d=await r.json(); btn.disabled=false;
    if(!d.ok){toast(d.error||'Error');return;}
    btn.classList.toggle('following',d.following);
    btn.textContent=d.following?'Following':'Follow';
    const fc=document.querySelector('.follower-count'); if(fc) fc.textContent=d.followers;
  }catch{btn.disabled=false;}
});

/* ── Star Rating ────────────────────────────────────────────────── */
function initStarRating(){
  document.querySelectorAll('.stars-interactive').forEach(wrap=>{
    if(wrap._init) return; wrap._init=true;
    const stars=[...wrap.querySelectorAll('.star')];
    const pid=wrap.dataset.postId;
    stars.forEach((s,i)=>{
      s.addEventListener('mouseenter',()=>stars.forEach((x,j)=>x.classList.toggle('hover',j<=i)));
      s.addEventListener('mouseleave',()=>stars.forEach(x=>x.classList.remove('hover')));
      s.addEventListener('click', async ()=>{
        const score=i+1;
        stars.forEach((x,j)=>{ x.classList.toggle('filled',j<score); x.classList.remove('hover'); });
        const fd=new FormData(); fd.append('post_id',pid); fd.append('score',score); fd.append('csrf',getCsrf());
        try{
          const r=await fetch(BASE+'/api/rate.php',{method:'POST',credentials:'include',body:fd});
          const d=await r.json();
          if(d.ok){
            toast('⭐ Rated '+score+' star'+(score>1?'s':'')+'!');
            document.querySelectorAll(`.avg-rating[data-post-id="${pid}"]`).forEach(el=>{
              el.innerHTML=starsHtmlJS(d.avg, d.count);
            });
          }
        }catch{}
      });
    });
  });
}

function starsHtmlJS(avg, count){
  if(!avg||avg==0) return '<span class="stars-empty">Not rated yet</span>';
  const full=Math.floor(avg), empty=5-Math.ceil(avg);
  return '<span class="stars-display">'
    +'<span class="s-full">★</span>'.repeat(full)
    +(avg-full>=0.5?'<span class="s-half">★</span>':'')
    +'<span class="s-empty">★</span>'.repeat(empty)
    +' <span class="s-num">'+parseFloat(avg).toFixed(1)+'</span>'
    +'</span>'
    +(count?' <span style="font-size:11px;color:var(--muted)">('+count+')</span>':'');
}

/* ── Carousel ───────────────────────────────────────────────────── */
function initCarousels(){
  document.querySelectorAll('.carousel-wrap').forEach(wrap=>{
    if(wrap._ci) return; wrap._ci=true;
    const track=wrap.querySelector('.carousel-track');
    const slides=wrap.querySelectorAll('.carousel-slide');
    if(!track||slides.length<=1) return;
    const dots=wrap.querySelectorAll('.carousel-dot');
    const badge=wrap.querySelector('.img-count');
    let cur=0;
    const go=idx=>{
      cur=Math.max(0,Math.min(slides.length-1,idx));
      track.style.transform=`translateX(-${cur*100}%)`;
      dots.forEach((d,i)=>d.classList.toggle('active',i===cur));
      if(badge) badge.textContent=`${cur+1} / ${slides.length}`;
    };
    wrap.querySelector('.carousel-prev')?.addEventListener('click',e=>{e.stopPropagation();e.preventDefault();go(cur-1);});
    wrap.querySelector('.carousel-next')?.addEventListener('click',e=>{e.stopPropagation();e.preventDefault();go(cur+1);});
    dots.forEach((d,i)=>d.addEventListener('click',()=>go(i)));
    let sx=0;
    track.addEventListener('touchstart',e=>{sx=e.touches[0].clientX;},{passive:true});
    track.addEventListener('touchend',e=>{const dx=e.changedTouches[0].clientX-sx;if(Math.abs(dx)>40)go(dx<0?cur+1:cur-1);},{passive:true});
    go(0);
  });
}

/* ── Mention autocomplete ───────────────────────────────────────── */
function initMentionAutocomplete(ta, dd){
  if(!ta||!dd) return;
  let timer;
  ta.addEventListener('input', async()=>{
    clearTimeout(timer);
    const val=ta.value, cur=ta.selectionStart;
    const m=val.substring(0,cur).match(/@(\w*)$/);
    if(!m){dd.style.display='none';return;}
    timer=setTimeout(async()=>{
      try{
        const r=await fetch(BASE+'/api/users_search.php?q='+encodeURIComponent(m[1]));
        const users=await r.json(); if(!users.length){dd.style.display='none';return;}
        dd.innerHTML=users.map(u=>`<div class="mention-item" data-u="${u.username}">${u.avatar_url?`<img src="${u.avatar_url}" alt="">` :`<div class="m-avatar">${u.username[0].toUpperCase()}</div>`}<div><strong>@${u.username}</strong><br><small>${u.name}</small></div></div>`).join('');
        dd.style.display='block';
        dd.querySelectorAll('.mention-item').forEach(item=>{
          item.addEventListener('mousedown',ev=>{
            ev.preventDefault();
            const before=val.substring(0,cur).replace(/@\w*$/,'@'+item.dataset.u+' ');
            ta.value=before+val.substring(cur); dd.style.display='none'; ta.focus();
            ta.selectionStart=ta.selectionEnd=before.length;
          });
        });
      }catch{}
    },220);
  });
  document.addEventListener('click',e=>{if(!dd.contains(e.target)&&e.target!==ta) dd.style.display='none';});
}

/* ── Location search ────────────────────────────────────────────── */
function initLocationSearch({inputId,resultsId,latId,lngId,nameId,mapDivId}){
  const inp=document.getElementById(inputId), res=document.getElementById(resultsId);
  const latI=document.getElementById(latId), lngI=document.getElementById(lngId), nameI=document.getElementById(nameId);
  if(!inp||!res) return;
  let map,marker,timer;
  function showMap(lat,lng){
    const el=mapDivId?document.getElementById(mapDivId):null; if(!el||!window.L) return;
    if(map){map.remove();map=null;} el.style.display='block';
    map=L.map(el).setView([lat,lng],15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(map);
    marker=L.marker([lat,lng],{draggable:true}).addTo(map);
    marker.on('dragend',()=>{const ll=marker.getLatLng();if(latI)latI.value=ll.lat.toFixed(6);if(lngI)lngI.value=ll.lng.toFixed(6);});
    map.on('click',e=>{marker.setLatLng(e.latlng);if(latI)latI.value=e.latlng.lat.toFixed(6);if(lngI)lngI.value=e.latlng.lng.toFixed(6);});
  }
  inp.addEventListener('input',()=>{
    clearTimeout(timer); const q=inp.value.trim(); if(q.length<3){res.style.display='none';return;}
    timer=setTimeout(async()=>{
      try{
        const r=await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(q)}&limit=5`,{headers:{'Accept-Language':'en'}});
        const places=await r.json(); if(!places.length){res.style.display='none';return;}
        res.innerHTML=places.map(p=>`<div class="location-item" data-lat="${p.lat}" data-lng="${p.lon}" data-name="${p.display_name.substring(0,120)}"><i class="fa-solid fa-map-pin"></i><span>${p.display_name.substring(0,70)}${p.display_name.length>70?'…':''}</span></div>`).join('');
        res.style.display='block';
      }catch{}
    },400);
  });
  res.addEventListener('click',e=>{
    const item=e.target.closest('.location-item'); if(!item) return;
    const lat=parseFloat(item.dataset.lat), lng=parseFloat(item.dataset.lng), name=item.dataset.name;
    inp.value=name.split(',')[0];
    if(latI) latI.value=lat.toFixed(6);
    if(lngI) lngI.value=lng.toFixed(6);
    if(nameI) nameI.value=name;
    res.style.display='none'; showMap(lat,lng); toast('📍 Location selected!');
  });
  document.addEventListener('click',e=>{if(!res.contains(e.target)&&e.target!==inp) res.style.display='none';});
}

/* ── Explore map ────────────────────────────────────────────────── */
function initExploreMap(containerId, posts){
  const el=document.getElementById(containerId); if(!el||!window.L) return;
  const center = posts.length ? [posts[0].location_lat, posts[0].location_lng] : [-7.2575, 112.7521];
  const map=L.map(el).setView(center, posts.length>1?10:13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:18}).addTo(map);
  posts.forEach(p=>{
    const icon=L.divIcon({
      html:`<div style="background:linear-gradient(135deg,#D4A017,#C9A84C);width:38px;height:38px;border-radius:50%;border:3px solid #fff;display:flex;align-items:center;justify-content:center;font-size:16px;box-shadow:0 2px 10px rgba(212,160,23,.5)">${p.category_emoji||'🍽️'}</div>`,
      iconSize:[38,38],iconAnchor:[19,19],className:''
    });
    const thumb=p.thumb_url?`<img src="${p.thumb_url}" style="width:120px;height:80px;object-fit:cover;border-radius:8px;display:block;margin-bottom:6px" alt="">`:`<div style="font-size:28px;text-align:center;margin-bottom:6px">${p.category_emoji||'🍽️'}</div>`;
    const stars=p.avg_rating>0?`<span style="color:#D4A017;font-size:13px">${'★'.repeat(Math.round(p.avg_rating))}${'☆'.repeat(5-Math.round(p.avg_rating))}</span> <strong>${parseFloat(p.avg_rating).toFixed(1)}</strong>`:'<em style="color:#888;font-size:11px">Not rated</em>';
    L.marker([p.location_lat,p.location_lng],{icon}).addTo(map)
      .bindPopup(`${thumb}<strong>${escH(p.name)}</strong> <small style="color:#888">@${escH(p.username)}</small><br>${stars}<br><span style="font-size:12px">${escH((p.caption||'').substring(0,60))}${(p.caption||'').length>60?'…':''}</span><br><a href="${BASE}/post.php?id=${p.id}" style="color:#D4A017;font-size:12px;font-weight:700">View Post →</a>`);
  });
  if(posts.length>1) map.fitBounds(L.latLngBounds(posts.map(p=>[p.location_lat,p.location_lng])),{padding:[30,30]});
}

/* ── Detail map ─────────────────────────────────────────────────── */
function initDetailMap(id, lat, lng, label){
  const el=document.getElementById(id); if(!el||!window.L) return;
  const map=L.map(el,{zoomControl:true,scrollWheelZoom:false}).setView([lat,lng],15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(map);
  L.marker([lat,lng]).addTo(map).bindPopup(label).openPopup();
}

function escH(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}

/* ── Tabs ───────────────────────────────────────────────────────── */
function initTabs(){
  document.querySelectorAll('.tabs').forEach(tabs=>{
    tabs.querySelectorAll('.tab-btn').forEach(btn=>{
      btn.addEventListener('click',()=>{
        const t=btn.dataset.tab;
        tabs.querySelectorAll('.tab-btn').forEach(b=>b.classList.toggle('active',b===btn));
        const c=tabs.closest('.profile-wrap,.search-wrap,.detail-wrap,[data-tabs]')||document;
        c.querySelectorAll('.tab-content').forEach(x=>x.classList.toggle('active',x.id===t));
      });
    });
  });
}

document.addEventListener('DOMContentLoaded',()=>{
  initCarousels(); initTabs(); initStarRating();
  const ic=document.getElementById('darkIcon');
  if(ic) ic.className=document.body.classList.contains('dark')?'fa-solid fa-sun':'fa-solid fa-moon';
});
