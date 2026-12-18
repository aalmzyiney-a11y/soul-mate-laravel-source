/* Neutral helpers only. Item visuals are owner-confirmed photos or text panels. */
function seedRand(seed){var h=2166136261;for(var i=0;i<seed.length;i++){h^=seed.charCodeAt(i);h=Math.imul(h,16777619)}
  return function(){h=Math.imul(h^h>>>15,2246822519);h^=h>>>13;return (h>>>0)/4294967296}}
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]})}


(function(){
"use strict";
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
var REDUCED=window.matchMedia("(prefers-reduced-motion: reduce)").matches;
var CFG=CATALOG.config||{};
var CUR=CFG.currency||{symbol:"",placement:"after",digits:"west"};
var COPY=CFG.copy||{};
var byId={},catOf={};
CATALOG.categories.forEach(function(cat){cat.items.forEach(function(it){byId[it.id]=it;catOf[it.id]=cat;if(!it.image){var im=document.querySelector("#item-"+it.id+" img.row-thumb");if(im)it.image=im.getAttribute("src")}})});
function fmtNum(n){
  var s=String(n);
  if(CUR.digits==="arab")s=s.replace(/[0-9]/g,function(d){return "٠١٢٣٤٥٦٧٨٩"[+d]});
  return s;
}
function priceHTML(it,price){
  var p=fmtNum(price==null?it.price:price),sym=CUR.symbol?esc(CUR.symbol):"";
  if(!sym)return "<bdi>"+p+"</bdi>";
  return "<bdi>"+(CUR.placement==="before"?sym+" "+p:p+" "+sym)+"</bdi>";
}
function imgTag(it,cls){
  var f=it.focal||{x:50,y:50,zoom:1};
  return '<img class="'+cls+'" src="'+it.image+'" alt="'+esc(it.alt||it.name)+'" loading="lazy" '
    +'style="object-position:'+f.x+'% '+f.y+'%;transform:scale('+(f.zoom||1)+')">';
}
function textPanelHTML(it,cls){
  var cat=catOf[it.id]?catOf[it.id].name:"";
  return '<span class="text-panel '+(cls||"")+'"><span class="panel-cat">'+esc(cat)+'</span>'
    +'<strong class="panel-name"><bdi>'+esc(it.name)+'</bdi></strong>'
    +'<span class="panel-price">'+priceHTML(it)+'</span></span>';
}
function visualHTML(it,cls){
  if(it.image)return imgTag(it,"item-img");
  return textPanelHTML(it,cls);
}

/* ---------- menu ---------- */
function rowHTML(cat,it){
  /* Preview link only when the item actually has a drink scene:
     not sold out, and (when drinkOrder selects the scenes) included in it. */
  var prev=cat.drink&&CFG.drinksEnabled!==false&&!it.soldOut
      &&(!Array.isArray(CATALOG.drinkOrder)||CATALOG.drinkOrder.indexOf(it.id)>-1)
    ?'<a class="preview-link" href="#drinks" data-preview="'+it.id+'" aria-label="معاينة '+esc(it.name)+' في قسم المشروبات">'+esc(COPY.previewLabel||"معاينة")+'</a>':"";
  var badge=it.soldOut?'<span class="soldout-badge">'+esc(COPY.soldOutBadge||"نفدت الكمية")+'</span>':"";
  var name2=it.name2?' <span class="row-name2"><bdi>'+esc(it.name2)+'</bdi></span>':"";
  var desc=it.desc?'<span class="row-desc">'+esc(it.desc)+'</span>':"";
  var vars="";
  if(it.variants&&it.variants.length){
    vars='<span class="variant-chips" role="group" aria-label="خيارات '+esc(it.name)+'">'
      +it.variants.map(function(v){
        return '<button type="button" class="variant-chip" data-variant="'+v.id+'" data-item="'+it.id+'" '
          +'data-price="'+v.price+'" data-image="'+(v.image||"")+'" data-alt="'+esc(v.alt||v.label)+'" aria-pressed="false"><bdi>'+esc(v.label)+'</bdi> · '+priceHTML(it,v.price)+'</button>';
      }).join("")+'</span>';
  }
  var thumb=it.image?imgTag(it,"row-thumb"):"";
  return '<li class="menu-row'+(it.soldOut?" is-soldout":"")+'" id="item-'+it.id+'" data-name="'+esc(it.name+(it.name2?" "+it.name2:""))+'">'
    +'<span class="row-photo-slot" data-photo-slot="'+it.id+'">'+thumb+'</span>'
    +'<span class="row-main"><span class="row-name"><bdi>'+esc(it.name)+'</bdi></span>'+name2+badge+desc+vars+'</span>'
    +'<span class="row-leader" aria-hidden="true"></span>'+prev
    +'<span class="row-price" data-price-for="'+it.id+'">'+priceHTML(it)+'</span></li>';
}
function renderMenu(){
  var host=$("#menuCategories");if(!host)return;
  host.innerHTML=CATALOG.categories.map(function(cat){
    var icon=cat.icon?'<img class="cat-icon" src="'+cat.icon+'" alt="" aria-hidden="true">':'';
    return '<section class="cat-block" id="cat-'+cat.id+'" aria-labelledby="cat-h-'+cat.id+'">'
      +'<div class="cat-head">'+icon+'<h3 id="cat-h-'+cat.id+'">'+esc(cat.name)+'</h3></div>'
      +'<ul class="menu-list">'+cat.items.map(function(it){return rowHTML(cat,it)}).join("")+'</ul></section>';
  }).join("");
  var bar=$("#catBarInner");
  if(bar)bar.innerHTML=CATALOG.categories.map(function(cat){
    return '<a class="cat-link" href="#cat-'+cat.id+'">'+esc(cat.name)+'</a>'}).join("");
}
function renderFeatured(){
  var host=$("#featGrid");if(!host)return;
  host.innerHTML=(CATALOG.featured||[]).filter(function(id){return byId[id]&&!byId[id].soldOut}).map(function(id){
    var it=byId[id];
    return '<a class="feat-card" href="#item-'+id+'" data-goto-item="'+id+'">'
      +'<span class="feat-art" aria-hidden="true">'+visualHTML(it)+'</span>'
      +'<span class="feat-name"><bdi>'+esc(it.name)+'</bdi></span>'
      +'<span class="feat-cat">'+esc(catOf[id].name)+'</span>'
      +'<span class="feat-price">'+priceHTML(it)+'</span></a>';
  }).join("");
}

/* ---------- search ---------- */
function normalize(s){return s.replace(/[\u064B-\u0652\u0640]/g,"")
  .replace(/[إأآا]/g,"ا").replace(/ى/g,"ي").replace(/ة/g,"ه").replace(/ؤ/g,"و").replace(/ئ/g,"ي")
  .trim().toLowerCase()}
function wireSearch(){
  var input=$("#menuSearch"),clear=$("#searchClear"),status=$("#searchStatus"),empty=$("#menuEmpty");
  if(!input)return;
  function apply(){
    var q=normalize(input.value),total=0;
    clear.classList.toggle("show",input.value.length>0);
    $$(".cat-block").forEach(function(block){
      var visible=0;
      $$(".menu-row",block).forEach(function(row){
        var hit=!q||normalize(row.getAttribute("data-name")).indexOf(q)>-1;
        row.style.display=hit?"":"none";if(hit){visible++;total++}
      });
      block.style.display=visible?"":"none";
    });
    empty.classList.toggle("show",total===0);
    status.textContent=q?(total?("وجدنا "+fmtNum(total)+" صنف"):(COPY.searchEmpty||"لا توجد نتائج مطابقة")):"";
  }
  input.addEventListener("input",apply);
  clear.addEventListener("click",function(){input.value="";apply();input.focus()});
  var reset=$("#searchReset");
  if(reset)reset.addEventListener("click",function(){input.value="";apply();input.focus()});
}

/* ---------- hero orbit ---------- */
var HERO_CFG=CFG.hero||{};
var HERO_REDUCED=REDUCED||HERO_CFG.motion===false;
var HERO_DUR=HERO_CFG.duration||660;
var HERO_THEMES=HERO_CFG.themes||[
  {bg:"linear-gradient(160deg,#115C61,#073E43)",cream:false},
  {bg:"linear-gradient(160deg,#FAF4E8,#F1E4C8)",cream:true},
  {bg:"linear-gradient(160deg,#073E43,#0B4A4F)",cream:false},
  {bg:"linear-gradient(160deg,#FFFDF8,#F5EAD2)",cream:true},
  {bg:"linear-gradient(160deg,#0E4F54,#115C61)",cream:false},
  {bg:"linear-gradient(160deg,#073E43,#052E33)",cream:false}
];
function initHero(){
  var hero=$("#hero"),stage=$("#heroStage");if(!hero||!stage)return;
  var ids=(CATALOG.hero||[]).filter(function(id){return byId[id]&&!byId[id].soldOut});
  if(!ids.length){hero.style.display="none";return}
  var n=ids.length,idx=0,busy=false;
  var scenes=$$(".hero-scene",hero),front=0;
  var track=$("#headlineTrack"),spans=$$("span",track);
  var dishes=ids.map(function(id){
    var d=document.createElement("div");d.className="dish pos-hidden";d.setAttribute("aria-hidden","true");
    d.innerHTML=visualHTML(byId[id],"hero-panel");stage.appendChild(d);return d;
  });
  var dotsHost=$("#heroDots");
  dotsHost.innerHTML=ids.map(function(id,i){
    return '<button class="dot" type="button" data-hero-dot="'+i+'" aria-label="عرض '+esc(byId[id].name)+'"><i></i></button>'}).join("");
  var dots=$$(".dot",dotsHost);
  function posClass(i){
    var d=((i-idx)%n+n)%n;
    if(d===0)return "pos-center";if(d===1)return "pos-right";if(d===n-1)return "pos-left";
    if(d===2)return "pos-off-r";if(d===n-2)return "pos-off-l";return "pos-hidden";
  }
  function paint(instant){
    dishes.forEach(function(d,i){
      d.className="dish "+posClass(i)+(instant?" no-anim":"");
      d.setAttribute("aria-hidden",i===idx?"false":"true");
    });
    if(instant)requestAnimationFrame(function(){dishes.forEach(function(d){d.classList.remove("no-anim")})});
    var it=byId[ids[idx]];
    $("#heroCat").textContent=catOf[it.id].name;
    $("#heroPrice").innerHTML=priceHTML(it);
    var link=$("#heroMenuLink");link.setAttribute("href","#item-"+it.id);
    link.setAttribute("aria-label","شوف "+it.name+" بالمنيو");
    $("#heroNameSr").textContent=it.name+" — "+catOf[it.id].name+" — السعر "+fmtNum(it.price);
    dots.forEach(function(dot,i){dot.setAttribute("aria-current",i===idx?"true":"false")});
    var theme=HERO_THEMES[idx%HERO_THEMES.length];
    hero.classList.toggle("on-cream",!!theme.cream);
    hero.style.color=theme.cream?"var(--ink)":"var(--cream)";
  }
  function setScene(i,instant){
    var theme=HERO_THEMES[i%HERO_THEMES.length];
    var ox=(HERO_CFG.revealX==null?50:HERO_CFG.revealX),oy=(HERO_CFG.revealY==null?92:HERO_CFG.revealY);
    if(instant||HERO_REDUCED){
      scenes[front].style.background=theme.bg;scenes[front].style.clipPath="none";scenes[front].style.zIndex=1;
      scenes[1-front].style.zIndex=0;return;
    }
    var back=scenes[1-front];
    back.style.background=theme.bg;back.style.zIndex=1;scenes[front].style.zIndex=0;
    back.style.transition="none";back.style.clipPath="circle(0% at "+ox+"% "+oy+"%)";
    void back.offsetWidth;
    back.style.transition="clip-path "+HERO_DUR+"ms cubic-bezier(.55,.06,.25,1)";
    back.style.clipPath="circle(135% at "+ox+"% "+oy+"%)";
    front=1-front;
  }
  function fitHeadline(span){
    span.style.fontSize="";
    var mask=span.parentElement.parentElement,base=parseFloat(getComputedStyle(span).fontSize);
    var w=span.scrollWidth,avail=mask.clientWidth-16;
    if(w>avail&&avail>0)span.style.fontSize=Math.max(20,base*avail/w)+"px";
  }
  function setHeadline(i,instant,dir){
    var name=byId[ids[i]].name;
    if(instant||HERO_REDUCED){spans[0].textContent=name;fitHeadline(spans[0]);
      track.style.transition="none";track.style.transform="translateY(0)";return}
    if(dir>=0){spans[1].textContent=name;fitHeadline(spans[1]);
      track.style.transition="none";track.style.transform="translateY(0)";
      void track.offsetWidth;
      track.style.transition="transform "+Math.round(HERO_DUR*0.92)+"ms cubic-bezier(.55,.06,.25,1)";
      track.style.transform="translateY(-50%)";
    }else{spans[1].textContent=spans[0].textContent;spans[0].textContent=name;fitHeadline(spans[0]);
      track.style.transition="none";track.style.transform="translateY(-50%)";
      void track.offsetWidth;
      track.style.transition="transform "+Math.round(HERO_DUR*0.92)+"ms cubic-bezier(.55,.06,.25,1)";
      track.style.transform="translateY(0)";
    }
    setTimeout(function(){spans[0].textContent=name;fitHeadline(spans[0]);
      track.style.transition="none";track.style.transform="translateY(0)"},HERO_DUR);
  }
  function go(next,dir){
    if(busy&&!HERO_REDUCED)return;
    idx=((next%n)+n)%n;
    setScene(idx,false);setHeadline(idx,false,dir);paint(false);
    if(!HERO_REDUCED){busy=true;setTimeout(function(){busy=false},HERO_DUR+30)}
  }
  scenes[0].style.background=HERO_THEMES[0].bg;scenes[0].style.zIndex=1;scenes[1].style.zIndex=0;
  spans[0].textContent=byId[ids[0]].name;fitHeadline(spans[0]);
  paint(true);
  $("#heroNext").addEventListener("click",function(){go(idx+1,1)});
  $("#heroPrev").addEventListener("click",function(){go(idx-1,-1)});
  dotsHost.addEventListener("click",function(e){
    var b=e.target.closest("[data-hero-dot]");if(!b)return;
    var t=+b.getAttribute("data-hero-dot");go(t,t>idx?1:-1);
  });
  hero.addEventListener("keydown",function(e){
    if(e.key==="ArrowLeft"){e.preventDefault();go(idx+1,1)}
    else if(e.key==="ArrowRight"){e.preventDefault();go(idx-1,-1)}
  });
  var x0=null,y0=null;
  stage.addEventListener("pointerdown",function(e){x0=e.clientX;y0=e.clientY});
  stage.addEventListener("pointerup",function(e){
    if(x0===null)return;
    var dx=e.clientX-x0,dy=e.clientY-y0;x0=null;
    if(Math.abs(dx)>42&&Math.abs(dx)>Math.abs(dy)*1.4){dx<0?go(idx+1,1):go(idx-1,-1)}
  });
  stage.addEventListener("pointercancel",function(){x0=null});
  window.__smHero={go:go,get idx(){return idx}};
}

/* ---------- drinks split wipe ---------- */
var DRINK_CFG=CFG.drinks||{};
var DRINK_REDUCED=REDUCED||DRINK_CFG.motion===false;
function accentsHTML(item,layer){
  var rnd=seedRand(item.id+layer),a=item.art||{},out="";
  var colors=["#D9BD6E","#FAF4E8","#177E84"];
  var kinds=["a-circle","a-ring"];
  var count=layer==="back"?7:5;
  for(var i=0;i<count;i++){
    var left=(4+rnd()*88).toFixed(1),top=(5+rnd()*72).toFixed(1),size=(10+rnd()*(layer==="back"?30:20)).toFixed(0);
    var kind=kinds[Math.floor(rnd()*kinds.length)];
    var col=colors[Math.floor(rnd()*colors.length)];
    var style="left:"+left+"%;top:"+top+"%;width:"+size+"px;height:"+size+"px;animation-delay:"+(rnd()*3).toFixed(1)+"s";
    if(kind!=="a-ring")style+=";background:"+col+";opacity:"+(0.35+rnd()*0.5).toFixed(2);
    out+='<i class="'+kind+'" style="'+style+'"></i>';
  }
  return out;
}
function sceneHTML(item){
  var palettes=[["#073E43","#115C61"],["#052E33","#0E4F54"],["#073E43","#177E84"],["#0B3B40","#115C61"]];
  var hash=0;for(var hi=0;hi<item.id.length;hi++)hash=(hash*31+item.id.charCodeAt(hi))>>>0;
  var bg=item.sceneBg||palettes[hash%palettes.length];
  var cup=item.image?imgTag(item,"scene-img"):textPanelHTML(item,"drink-panel");
  return '<div class="scene-bg" style="background:radial-gradient(120% 90% at 50% 30%,'+bg[1]+' 0%,'+bg[0]+' 68%)"></div>'
    +'<div class="scene-rings" aria-hidden="true"></div>'
    +'<div class="accents back" aria-hidden="true">'+accentsHTML(item,"back")+'</div>'
    +'<div class="accents front" aria-hidden="true">'+accentsHTML(item,"front")+'</div>'
    +'<div class="drink-cup" aria-hidden="true">'+cup+'</div>';
}
function initDrinks(){
  var stage=$("#drinkStage");if(!stage)return;
  var flat=[];
  if(Array.isArray(CATALOG.drinkOrder)){
    /* Admin-selected scenes (drink_slides): exactly these items, in
       this order. Unknown / non-drink / sold-out slugs are skipped,
       duplicates collapse to their first occurrence. */
    var seen={};
    CATALOG.drinkOrder.forEach(function(id){
      var it=byId[id],cat=catOf[id];
      if(it&&cat&&cat.drink&&!it.soldOut&&!seen[id]){seen[id]=1;flat.push({item:it,cat:cat})}
    });
  }else{
    CATALOG.categories.filter(function(c){return c.drink}).forEach(function(cat){
      cat.items.forEach(function(it){if(!it.soldOut)flat.push({item:it,cat:cat})});
    });
  }
  if(!flat.length){var sec=$("#drinks");if(sec)sec.style.display="none";return}
  var layers=$$(".drink-scene",stage),front=0,idx=0,animating=false;
  var thumbsHost=$("#drinkThumbs"),groupsHost=$("#drinkGroups");
  thumbsHost.innerHTML=flat.map(function(f,i){
    return '<button class="thumb" type="button" data-drink-thumb="'+i+'" aria-label="عرض '+esc(f.item.name)+'">'
      +'<span><bdi>'+esc(f.item.name)+'</bdi></span></button>';
  }).join("");
  var thumbs=$$(".thumb",thumbsHost);
  /* Group chooser lists only categories that actually have scenes,
     in first-appearance order within flat (same as category order
     in the no-drinkOrder fallback). */
  var drinkCats=[];
  flat.forEach(function(f){if(drinkCats.indexOf(f.cat)===-1)drinkCats.push(f.cat)});
  groupsHost.innerHTML=drinkCats.map(function(cat){
    return '<button class="group-btn" type="button" data-drink-group="'+cat.id+'" aria-pressed="false">'+esc(cat.name)+'</button>';
  }).join("");
  var groupBtns=$$(".group-btn",groupsHost);
  if(DRINK_CFG.ambient===false||REDUCED)stage.classList.add("no-ambient");

  function buildLayer(layer,item){layer.innerHTML=sceneHTML(item);
    layer._cup=$(".drink-cup",layer);layer._back=$(".accents.back",layer);layer._front=$(".accents.front",layer)}
  function cupTransform(el,x){el.style.transform="translate(-50%,-50%) translateX("+x.toFixed(1)+"px)"}
  function accentShift(layer,x){
    if(DRINK_REDUCED)x=0;
    var par=DRINK_CFG.parallax==null?1:DRINK_CFG.parallax;
    layer._back.style.transform="translateX("+(x*0.35*par).toFixed(1)+"px) rotate("+(x*0.012*par).toFixed(2)+"deg)";
    layer._front.style.transform="translateX("+(x*0.8*par).toFixed(1)+"px) rotate("+(x*0.03*par).toFixed(2)+"deg)";
  }
  function resetLayer(layer){
    layer.style.clipPath="none";layer.style.visibility="visible";
    if(layer._cup)cupTransform(layer._cup,0);
    if(layer._back)accentShift(layer,0);
  }
  function paintOverlay(){
    var f=flat[idx];
    $("#drinkName").innerHTML="<bdi>"+esc(f.item.name)+"</bdi>";
    $("#drinkCat").textContent=f.cat.name;
    $("#drinkPrice").innerHTML=priceHTML(f.item);
    $("#drinkCounter").textContent=fmtNum(idx+1)+" / "+fmtNum(flat.length);
    thumbs.forEach(function(t,i){t.setAttribute("aria-current",i===idx?"true":"false")});
    groupBtns.forEach(function(b){b.setAttribute("aria-pressed",
      b.getAttribute("data-drink-group")===f.cat.id?"true":"false")});
    var active=thumbs[idx];
    if(active){var target=active.offsetLeft-(thumbsHost.clientWidth-active.offsetWidth)/2;
      thumbsHost.scrollTo({left:target,behavior:REDUCED?"auto":"smooth"})}
  }
  buildLayer(layers[0],flat[0].item);
  if(flat[1])buildLayer(layers[1],flat[1].item);
  layers[0].style.zIndex=2;layers[1].style.zIndex=1;layers[1].style.visibility="hidden";
  paintOverlay();

  function render(p,dir){
    var W=stage.clientWidth,outL=layers[front],inL=layers[1-front];
    inL.style.visibility="visible";inL.style.zIndex=3;outL.style.zIndex=2;
    if(dir>0){inL.style.clipPath="inset(0 0 0 "+((1-p)*100).toFixed(2)+"%)";
      cupTransform(outL._cup,-p*W*0.44);cupTransform(inL._cup,(1-p)*W*0.44);
      accentShift(outL,-p*W*0.5);accentShift(inL,(1-p)*W*0.5);
    }else{inL.style.clipPath="inset(0 "+((1-p)*100).toFixed(2)+"% 0 0)";
      cupTransform(outL._cup,p*W*0.44);cupTransform(inL._cup,-(1-p)*W*0.44);
      accentShift(outL,p*W*0.5);accentShift(inL,-(1-p)*W*0.5);
    }
  }
  function finish(commit,target){
    var outL=layers[front],inL=layers[1-front];
    if(commit){idx=target;front=1-front;
      resetLayer(inL);inL.style.zIndex=2;
      outL.style.zIndex=1;resetLayer(outL);outL.style.visibility="hidden";
      paintOverlay();
    }else{
      resetLayer(outL);outL.style.zIndex=2;
      inL.style.zIndex=1;resetLayer(inL);inL.style.visibility="hidden";
    }
    animating=false;
  }
  function tween(from,to,dir,target,dur,done){
    if(DRINK_REDUCED||dur===0){render(to,dir);done();return}
    animating=true;
    var t0=performance.now(),finished=false;
    function complete(){if(finished)return;finished=true;render(to,dir);done()}
    function frame(t){
      if(finished)return;
      var k=Math.min(1,(t-t0)/dur),e=1-Math.pow(1-k,3);
      render(from+(to-from)*e,dir);
      if(k<1)requestAnimationFrame(frame);else complete();
    }
    requestAnimationFrame(frame);
    setTimeout(complete,dur+160);
  }
  function goTo(target,dir){
    target=((target%flat.length)+flat.length)%flat.length;
    if(target===idx||animating)return;
    if(DRINK_REDUCED){buildLayer(layers[1-front],flat[target].item);finish(true,target);return}
    buildLayer(layers[1-front],flat[target].item);
    render(0,dir);
    tween(0,1,dir,target,DRINK_CFG.duration||560,function(){finish(true,target)});
  }
  $("#drinkNext").addEventListener("click",function(){goTo(idx+1,1)});
  $("#drinkPrev").addEventListener("click",function(){goTo(idx-1,-1)});
  thumbsHost.addEventListener("click",function(e){
    var b=e.target.closest("[data-drink-thumb]");if(!b)return;
    var t=+b.getAttribute("data-drink-thumb");goTo(t,t>idx?1:-1);
  });
  groupsHost.addEventListener("click",function(e){
    var b=e.target.closest("[data-drink-group]");if(!b)return;
    var gid=b.getAttribute("data-drink-group");
    var t=flat.findIndex(function(f){return f.cat.id===gid});
    if(t>-1)goTo(t,t>idx?1:-1);
  });
  stage.addEventListener("keydown",function(e){
    if(e.key==="ArrowLeft"){e.preventDefault();goTo(idx+1,1)}
    else if(e.key==="ArrowRight"){e.preventDefault();goTo(idx-1,-1)}
  });

  var drag=null;
  stage.addEventListener("pointerdown",function(e){
    if(animating||drag)return;
    drag={id:e.pointerId,x0:e.clientX,y0:e.clientY,dx:0,locked:0,target:-1,dir:0,
      lastX:e.clientX,lastT:performance.now(),vel:0,raf:0};
  });
  stage.addEventListener("pointermove",function(e){
    if(!drag||e.pointerId!==drag.id)return;
    var dx=e.clientX-drag.x0,dy=e.clientY-drag.y0;
    if(!drag.locked){
      if(Math.abs(dx)<9&&Math.abs(dy)<9)return;
      if(Math.abs(dy)>Math.abs(dx)){drag=null;return}
      drag.locked=1;drag.dir=dx<0?1:-1;
      if(DRINK_CFG.splitDir==="reverse")drag.dir=-drag.dir;
      drag.target=((idx+drag.dir)%flat.length+flat.length)%flat.length;
      buildLayer(layers[1-front],flat[drag.target].item);
      if(e.pointerType==="mouse"){try{stage.setPointerCapture(e.pointerId)}catch(_){}}
    }
    var now=performance.now();
    if(now>drag.lastT)drag.vel=(e.clientX-drag.lastX)/(now-drag.lastT);
    drag.lastX=e.clientX;drag.lastT=now;drag.dx=dx;
    render(Math.min(1,Math.abs(drag.dx)/stage.clientWidth),drag.dir);
    if(!drag.raf){drag.raf=requestAnimationFrame(function(){
      drag.raf=0;if(!drag||!drag.locked)return;
      render(Math.min(1,Math.abs(drag.dx)/stage.clientWidth),drag.dir);
    })}
  });
  function endDrag(cancelled){
    if(!drag)return;
    var d=drag;drag=null;
    if(d.raf)cancelAnimationFrame(d.raf);
    if(!d.locked)return;
    var p=Math.min(1,Math.abs(d.dx)/stage.clientWidth);
    var threshold=DRINK_CFG.threshold==null?0.25:DRINK_CFG.threshold;
    var commit=!cancelled&&(p>=threshold||Math.abs(d.vel)>0.45&&Math.sign(d.vel)===-d.dir);
    if(DRINK_REDUCED){finish(commit,d.target);return}
    tween(p,commit?1:0,d.dir,d.target,commit?300:260,function(){finish(commit,d.target)});
  }
  stage.addEventListener("pointerup",function(e){if(drag&&e.pointerId===drag.id)endDrag(false)});
  stage.addEventListener("pointercancel",function(e){if(drag&&e.pointerId===drag.id)endDrag(true)});
  stage.addEventListener("lostpointercapture",function(){if(drag)endDrag(false)});
  window.addEventListener("resize",function(){if(drag)endDrag(true)});

  document.addEventListener("click",function(e){
    var chip=e.target.closest(".variant-chip");
    if(chip){
      var itemId=chip.getAttribute("data-item"),price=+chip.getAttribute("data-price");
      var row=chip.closest(".menu-row");
      $$(".variant-chip",row).forEach(function(c){c.setAttribute("aria-pressed",c===chip?"true":"false")});
      var priceEl=$('[data-price-for="'+itemId+'"]');
      if(priceEl&&byId[itemId])priceEl.innerHTML=priceHTML(byId[itemId],price);
      var slot=row?row.querySelector("[data-photo-slot]"):null;
      if(slot){
        var vimg=chip.getAttribute("data-image")||"";
        slot.innerHTML=vimg?'<img class="row-thumb" src="'+vimg+'" alt="'+esc(chip.getAttribute("data-alt")||"")+'" loading="lazy">':"";
      }
      return;
    }
    var pv=e.target.closest("[data-preview]");
    if(pv){
      e.preventDefault();
      var id=pv.getAttribute("data-preview");
      var t=flat.findIndex(function(f){return f.item.id===id});
      $("#drinks").scrollIntoView({behavior:REDUCED?"auto":"smooth"});
      if(t>-1&&t!==idx)setTimeout(function(){goTo(t,t>idx?1:-1)},REDUCED?0:350);
      return;
    }
    var go=e.target.closest("[data-goto-item],#heroMenuLink");
    if(go){
      var href=go.getAttribute("href")||"";
      var row2=document.querySelector(href);
      if(row2){setTimeout(function(){row2.classList.add("row-highlight");
        setTimeout(function(){row2.classList.remove("row-highlight")},1600)},450)}
    }
  });

  if("IntersectionObserver" in window){
    new IntersectionObserver(function(en){
      stage.classList.toggle("offscreen",!en[0].isIntersecting);
    },{threshold:0.05}).observe(stage);
  }
  window.__smDrinks={goTo:goTo,get idx(){return idx},flat:flat};
}

/* ---------- misc ---------- */
function initMisc(){
  var top=$("#backTop");
  window.addEventListener("scroll",function(){
    top.classList.toggle("show",window.scrollY>700);
  },{passive:true});
  top.addEventListener("click",function(){
    window.scrollTo({top:0,behavior:REDUCED?"auto":"smooth"});
  });
}
renderMenu();renderFeatured();wireSearch();initHero();initDrinks();initMisc();
})();

