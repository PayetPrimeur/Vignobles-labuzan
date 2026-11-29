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
      root.classList.remove("age-ask");age.hidden=true;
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

document.querySelectorAll("[data-cal]").forEach(function(box){
  var btn=box.querySelector("[data-cal-load]");
  if(!btn)return;
  btn.addEventListener("click",function(){
    var f=document.createElement("iframe");
    f.src=box.getAttribute("data-cal");f.title=btn.textContent.trim();f.loading="lazy";
    box.innerHTML="";box.appendChild(f);f.focus();
  });
});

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
})();
