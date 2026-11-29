(function(){
"use strict";
var root=document.documentElement;
var calm=window.matchMedia("(prefers-reduced-motion:reduce)").matches;

var age=document.querySelector(".age");
if(age){
  var asked=root.classList.contains("age-ask");
  if(asked){
    age.hidden=false;
    var yes=age.querySelector('[data-age="yes"]'),no=age.querySelector('[data-age="no"]'),msg=age.querySelector(".age-no");
    var focusables=[yes,no];
    setTimeout(function(){yes.focus()},50);
    age.addEventListener("keydown",function(e){
      if(e.key!=="Tab")return;
      var i=focusables.indexOf(document.activeElement);
      if(e.shiftKey&&i<=0){e.preventDefault();focusables[focusables.length-1].focus()}
      else if(!e.shiftKey&&i===focusables.length-1){e.preventDefault();focusables[0].focus()}
    });
    yes.addEventListener("click",function(){
      try{localStorage.setItem("labuzan-age",String(Date.now()))}catch(err){}
      root.classList.remove("age-ask");age.hidden=true;document.dispatchEvent(new Event("age:ok"));
    });
    no.addEventListener("click",function(){msg.hidden=false;no.disabled=true});
  }
}

var nav=document.querySelector(".nav"),burger=document.querySelector(".burger");
if(nav&&burger){
  var setMenu=function(open){
    nav.classList.toggle("open",open);root.classList.toggle("menu-open",open);
    burger.setAttribute("aria-expanded",String(open));
  };
  burger.addEventListener("click",function(){setMenu(!nav.classList.contains("open"))});
  nav.querySelectorAll(".nav-links a").forEach(function(a){a.addEventListener("click",function(){setMenu(false)})});
  document.addEventListener("keydown",function(e){if(e.key==="Escape")setMenu(false)});
  window.matchMedia("(min-width:1201px)").addEventListener("change",function(e){if(e.matches)setMenu(false)});
}

var dd=document.querySelector(".dd"),ddBtn=document.querySelector(".dd-btn");
if(dd&&ddBtn){
  var pinned=false,desktop=window.matchMedia("(min-width:1201px) and (hover:hover)");
  var setDD=function(open){dd.classList.toggle("open",open);ddBtn.setAttribute("aria-expanded",String(open));if(!open)pinned=false};
  ddBtn.addEventListener("click",function(e){
    e.stopPropagation();
    if(!dd.classList.contains("open")){setDD(true);pinned=true}
    else if(pinned||!desktop.matches){setDD(false)}
    else{pinned=true}
  });
  document.addEventListener("click",function(e){if(!dd.contains(e.target))setDD(false)});
  dd.addEventListener("keydown",function(e){if(e.key==="Escape"&&dd.classList.contains("open")){e.stopPropagation();setDD(false);ddBtn.focus()}});
  dd.addEventListener("focusout",function(e){if(desktop.matches&&!dd.contains(e.relatedTarget))setDD(false)});
  dd.addEventListener("mouseenter",function(){if(desktop.matches)setDD(true)});
  dd.addEventListener("mouseleave",function(){if(desktop.matches&&!pinned)setDD(false)});
}

var CK="labuzan-consent",CK_MAX=15552e6;
var ckGet=function(){try{var o=JSON.parse(localStorage.getItem(CK)||"null");if(o&&Date.now()-o.t<CK_MAX)return o}catch(e){}return null};
var ckSet=function(o){o.t=Date.now();try{localStorage.setItem(CK,JSON.stringify(o))}catch(e){}return o};
var embeds={
  cal:{sel:"[data-cal]",attr:"data-cal",btn:"[data-cal-load]",title:function(b){return b.querySelector("[data-cal-load]").textContent.trim()}},
  map:{sel:"[data-map]",attr:"data-map",btn:"[data-map-load]",title:function(){return "Google Maps"}}
};
var embedOn=function(k){
  document.querySelectorAll(embeds[k].sel).forEach(function(box){
    if(box.classList.contains("on"))return;
    var f=document.createElement("iframe");f.src=box.getAttribute(embeds[k].attr);f.title=embeds[k].title(box);f.loading="lazy";
    if(k==="map"){f.referrerPolicy="no-referrer-when-downgrade";f.allowFullscreen=true}
    box.innerHTML="";box.appendChild(f);box.classList.add("on");
  });
};
var ckApply=function(o){Object.keys(embeds).forEach(function(k){if(o&&o[k])embedOn(k)})};
Object.keys(embeds).forEach(function(k){
  document.querySelectorAll(embeds[k].sel+" "+embeds[k].btn).forEach(function(b){
    b.addEventListener("click",function(){var o=ckGet()||{cal:false,map:false};o[k]=true;ckSet(o);embedOn(k);ckHide()});
  });
});
var ck=document.querySelector("[data-ck]"),ckHide=function(){if(ck)ck.hidden=true};
if(ck){
  var opts=ck.querySelector("[data-ck-opts]"),more=ck.querySelector("[data-ck-more]"),save=ck.querySelector("[data-ck-save]"),
      boxes=[].slice.call(ck.querySelectorAll("[data-ck-key]"));
  var ckShow=function(custom){
    var o=ckGet();boxes.forEach(function(x){x.checked=!!(o&&o[x.getAttribute("data-ck-key")])});
    opts.hidden=!custom;save.hidden=!custom;more.hidden=!!custom;ck.hidden=false;
  };
  var ckDone=function(o){var old=ckGet();ckSet(o);ckHide();if(old&&Object.keys(embeds).some(function(k){return old[k]&&!o[k]}))location.reload();else ckApply(o)};
  ck.querySelector("[data-ck-all]").addEventListener("click",function(){ckDone({cal:true,map:true})});
  ck.querySelectorAll("[data-ck-deny]").forEach(function(b){b.addEventListener("click",function(){ckDone({cal:false,map:false})})});
  more.addEventListener("click",function(){ckShow(true);boxes[0].focus()});
  save.addEventListener("click",function(){var o={};boxes.forEach(function(x){o[x.getAttribute("data-ck-key")]=x.checked});ckDone(o)});
  document.querySelectorAll("[data-ck-open]").forEach(function(b){b.addEventListener("click",function(){ckShow(true)})});
  if(!ckGet()){
    if(root.classList.contains("age-ask"))document.addEventListener("age:ok",function(){ckShow(false)},{once:true});
    else ckShow(false);
  }
}
ckApply(ckGet());

var hs=document.querySelector("[data-slider]");
if(hs){
  var slides=[].slice.call(hs.querySelectorAll(".hs-slide")),names=[].slice.call(hs.querySelectorAll(".hs-name")),
      tints=[].slice.call(hs.querySelectorAll(".hs-tint")),dots=[].slice.call(hs.querySelectorAll(".hs-dot")),
      cur=0,busy=false,timer=null,paused=false,n=slides.length;
  var setFocusable=function(el,on){el.querySelectorAll("a").forEach(function(a){if(on)a.removeAttribute("tabindex");else a.setAttribute("tabindex","-1")});if(el.tagName==="A"){if(on)el.removeAttribute("tabindex");else el.setAttribute("tabindex","-1")}};
  var go=function(to,dir){
    if(busy||to===cur||n<2)return;
    busy=true;dir=dir||(to>cur?"next":"prev");
    var from=slides[cur],next=slides[to];
    from.classList.remove("on","enter-next","enter-prev");
    from.classList.add("leaving","leave-"+dir);
    next.classList.remove("leaving","leave-next","leave-prev");
    next.classList.add("on","enter-"+dir);
    [from,names[cur]].forEach(function(el){el.setAttribute("aria-hidden","true");setFocusable(el,false)});
    [next,names[to]].forEach(function(el){el.removeAttribute("aria-hidden");setFocusable(el,true)});
    names[cur].classList.remove("on");names[to].classList.add("on");
    tints[cur].classList.remove("on");tints[to].classList.add("on");
    dots[cur].removeAttribute("aria-current");dots[to].setAttribute("aria-current","true");
    var done=function(){from.classList.remove("leaving","leave-next","leave-prev");next.classList.remove("enter-next","enter-prev");busy=false};
    setTimeout(done,calm?0:1150);
    try{hs.dispatchEvent(new CustomEvent("hs:change",{detail:{from:cur,to:to,dir:dir}}))}catch(err){}
    cur=to;
  };
  var step=function(d){go((cur+d+n)%n,d>0?"next":"prev")};
  var start=function(){stop();if(!calm&&!paused)timer=setInterval(function(){if(!document.hidden)step(1)},6500)};
  var stop=function(){if(timer){clearInterval(timer);timer=null}};
  hs.querySelector("[data-prev]").addEventListener("click",function(){step(-1);start()});
  hs.querySelector("[data-next]").addEventListener("click",function(){step(1);start()});
  dots.forEach(function(d){d.addEventListener("click",function(){var i=+d.getAttribute("data-go");go(i,i>cur?"next":"prev");start()})});
  hs.addEventListener("keydown",function(e){if(e.target.closest("input,textarea"))return;if(e.key==="ArrowLeft"){step(-1);start()}if(e.key==="ArrowRight"){step(1);start()}});
  hs.addEventListener("mouseenter",function(){paused=true;stop()});
  hs.addEventListener("mouseleave",function(){paused=false;start()});
  hs.addEventListener("focusin",function(){paused=true;stop()});
  hs.addEventListener("focusout",function(e){if(!hs.contains(e.relatedTarget)){paused=false;start()}});
  var x0=null;
  hs.addEventListener("touchstart",function(e){x0=e.touches[0].clientX},{passive:true});
  hs.addEventListener("touchend",function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>45){step(dx<0?1:-1);start()}x0=null},{passive:true});
  start();
}

document.querySelectorAll("[data-cslider]").forEach(function(cs){
  var tr=cs.querySelector(".pgrid"),pv=cs.querySelector(".cs-prev"),nx=cs.querySelector(".cs-next");
  if(!tr||!pv||!nx)return;
  var upd=function(){var max=tr.scrollWidth-tr.clientWidth,over=max>2;pv.hidden=nx.hidden=!over;if(over){pv.disabled=tr.scrollLeft<=2;nx.disabled=tr.scrollLeft>=max-2}};
  var go=function(d){tr.scrollBy({left:d*tr.clientWidth,behavior:calm?"auto":"smooth"})};
  pv.addEventListener("click",function(){go(-1)});nx.addEventListener("click",function(){go(1)});
  tr.addEventListener("scroll",upd,{passive:true});window.addEventListener("resize",upd);upd();
});

var tl=document.querySelector("[data-timeline]");
if(tl){
  var tItems=[].slice.call(tl.querySelectorAll("[data-tl-item]")),tBgs=[].slice.call(tl.querySelectorAll(".tl-bg")),
      tBtns=[].slice.call(tl.querySelectorAll("[data-tl-go]")),tTrack=tl.querySelector(".tl-track"),
      tFill=tl.querySelector(".tl-axis-fill"),tMeter=tl.querySelector(".tl-meter span"),tn=tItems.length,tCur=-1,tTick=false;
  tl.setAttribute("data-ready","");
  var tRange=function(){var r=tl.getBoundingClientRect(),pin=tl.querySelector(".tl-pin");return{top:r.top+window.scrollY-(parseFloat(getComputedStyle(pin).top)||0),len:tl.offsetHeight-pin.offsetHeight}};
  var tSet=function(i){
    if(i===tCur)return;tCur=i;
    tItems.forEach(function(el,k){el.classList.toggle("on",k===i);el.classList.toggle("near",Math.abs(k-i)===1)});
    tBgs.forEach(function(el,k){el.classList.toggle("on",k===i)});
    tBtns.forEach(function(b,k){if(k===i)b.setAttribute("aria-current","step");else b.removeAttribute("aria-current")});
    var a=tBtns[i];if(a&&a.parentNode.parentNode.scrollWidth>a.parentNode.parentNode.clientWidth){a.parentNode.parentNode.parentNode.scrollTo({left:a.offsetLeft-40,behavior:"smooth"})}
  };
  var tUpdate=function(){
    tTick=false;
    var g=tRange(),p=g.len>0?Math.min(1,Math.max(0,(window.scrollY-g.top)/g.len)):0,f=p*(tn-1);
    tTrack.style.transform="translateY("+(-f*62)+"vh)";
    if(tFill)tFill.style.height=(p*100)+"%";
    if(tMeter)tMeter.style.height=(p*100)+"%";
    tSet(Math.round(f));
    tl.classList.toggle("done",p>.98);
  };
  window.addEventListener("scroll",function(){if(!tTick){tTick=true;requestAnimationFrame(tUpdate)}},{passive:true});
  window.addEventListener("resize",tUpdate);
  tBtns.forEach(function(b){b.addEventListener("click",function(){
    var i=+b.getAttribute("data-tl-go"),g=tRange();
    window.scrollTo({top:g.top+(tn>1?i/(tn-1):0)*g.len+1,behavior:calm?"auto":"smooth"});
  })});
  tUpdate();
}

var ws=document.querySelector("[data-wshow]");
if(ws){
  var wItems=[].slice.call(ws.querySelectorAll("[data-ws-item]")),wBtns=[].slice.call(ws.querySelectorAll("[data-ws-go]")),
      wNum=ws.querySelector("[data-ws-num]"),wBar=ws.querySelector("[data-ws-bar]"),wn=wItems.length,wCur=-1,wTick=false;
  ws.setAttribute("data-ready","");
  var wRange=function(){var r=ws.getBoundingClientRect(),pin=ws.querySelector(".ws-pin");return{top:r.top+window.scrollY-(parseFloat(getComputedStyle(pin).top)||0),len:ws.offsetHeight-pin.offsetHeight}};
  var wSet=function(i){
    if(i===wCur)return;wCur=i;
    wItems.forEach(function(el,k){el.classList.toggle("on",k===i);el.classList.toggle("past",k<i);el.setAttribute("aria-hidden",k===i?"false":"true");if("inert" in el)el.inert=k!==i});
    wBtns.forEach(function(b,k){if(k===i)b.setAttribute("aria-current","true");else b.removeAttribute("aria-current")});
    ws.style.setProperty("--panel",wItems[i].getAttribute("data-panel"));
    if(wNum)wNum.textContent=(i<9?"0":"")+(i+1);
  };
  var wUpdate=function(){
    wTick=false;
    var g=wRange(),p=g.len>0?Math.min(1,Math.max(0,(window.scrollY-g.top)/g.len)):0;
    if(wBar)wBar.style.transform="scaleX("+(wn>1?p:1)+")";
    wSet(Math.min(wn-1,Math.round(p*(wn-1))));
  };
  window.addEventListener("scroll",function(){if(!wTick){wTick=true;requestAnimationFrame(wUpdate)}},{passive:true});
  window.addEventListener("resize",wUpdate);
  wBtns.forEach(function(b){b.addEventListener("click",function(){
    var i=+b.getAttribute("data-ws-go"),g=wRange();
    window.scrollTo({top:g.top+(wn>1?i/(wn-1):0)*g.len+1,behavior:calm?"auto":"smooth"});
  })});
  wUpdate();
}

var items=[].slice.call(document.querySelectorAll(".reveal"));
if(items.length){
  if(calm||!("IntersectionObserver" in window)){items.forEach(function(el){el.classList.add("in")})}
  else{
    var groups=new Map();
    items.forEach(function(el){var p=el.parentNode,n=groups.get(p)||0;groups.set(p,n+1);el.style.setProperty("--d",Math.min(n,4)*90+"ms")});
    var io=new IntersectionObserver(function(entries){entries.forEach(function(en){if(en.isIntersecting){en.target.classList.add("in");io.unobserve(en.target)}})},{threshold:.12,rootMargin:"0px 0px -6% 0px"});
    items.forEach(function(el){io.observe(el)});
  }
}
var pars=[].slice.call(document.querySelectorAll("[data-par]"));
if(pars.length&&!calm&&window.matchMedia("(min-width:901px) and (pointer:fine)").matches&&"IntersectionObserver" in window){
  var pOn=new Set(),pTick=false;
  var pRun=function(){pTick=false;var vh=window.innerHeight;pOn.forEach(function(img){var r=img.parentNode.getBoundingClientRect();img.style.transform="translate3d(0,"+((r.top+r.height/2-vh/2)*-.09).toFixed(1)+"px,0)"})};
  var pIo=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)pOn.add(e.target);else pOn.delete(e.target)});pRun()},{rootMargin:"120px 0px"});
  pars.forEach(function(img){pIo.observe(img)});
  window.addEventListener("scroll",function(){if(!pTick&&pOn.size){pTick=true;requestAnimationFrame(pRun)}},{passive:true});
  window.addEventListener("resize",pRun);
}
})();
