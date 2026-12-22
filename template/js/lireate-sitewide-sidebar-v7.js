/* LIREATE Sitewide Sidebar V7 + menu-01 (public pages only). */
(function(){
"use strict";
var FRAGMENT_PHP="/template/lireate/lireate-sidebar-v7-fragment.php";
var FRAGMENT="/template/lireate/lireate-sidebar-v7.html";
var SKIP=/^\/(?:admin|bitrix|wp-admin|wp-json|api|auth|login|personal|ajax|cron|vendor|upload|assets|template)\b/i;
if(SKIP.test(location.pathname))return;
var body=document.body;
function sidebarOptOut(){
 var b=document.body;
 if(b && b.getAttribute("data-lsv7-opt-out")==="1")return true;
 var html=document.documentElement;
 if(html && html.getAttribute("data-lsv7-opt-out")==="1")return true;
 return false;
}
if(sidebarOptOut())return;
function init(){
 body=document.body;
 if(!body || body.getAttribute("data-lsv7-loaded"))return;
 if(sidebarOptOut())return;
 body.setAttribute("data-lsv7-loaded","1");
 var existing=document.getElementById("leftSideBar");
 if(existing){
   body.classList.add("lsv7-sidebar-present");
   var style=window.getComputedStyle(existing);
   existing.classList.add("lsv7-sidebar");
   if(!existing.classList.contains("lr-menu01")){
     existing.classList.add("lr-menu01");
   }
   if(!existing.getAttribute("data-lireate-sidebar-origin")){
     existing.setAttribute("data-lireate-sidebar-origin","server-inline");
   }
   body.classList.add("lsv7-managed");
   if(window.innerWidth>1150 && (style.display==="none" || style.visibility==="hidden")){
     body.classList.add("lsv7-recovered");
   }
   bind(existing);
   return;
 }
 function loadFragment(url){
   if(window.fetch){
     return fetch(url,{credentials:"same-origin",cache:"default"}).then(function(res){
       if(!res.ok)throw new Error("Sidebar fragment HTTP "+res.status+" "+url);
       return res.text();
     });
   }
   return new Promise(function(resolve,reject){
     var xhr=new XMLHttpRequest();xhr.open("GET",url,true);
     xhr.onload=function(){if(xhr.status===200)resolve(xhr.responseText);else reject(new Error("HTTP "+xhr.status+" "+url));};
     xhr.onerror=function(){reject(new Error("Network error "+url));};xhr.send();
   });
 }
 var request=loadFragment(FRAGMENT_PHP).catch(function(){
   return loadFragment(FRAGMENT);
 });
 request.then(function(html){
   if(document.getElementById("leftSideBar"))return;
   var wrap=document.createElement("div");wrap.innerHTML=html;
   var sidebar=wrap.querySelector("#leftSideBar");
   if(!sidebar)throw new Error("Missing #leftSideBar in sidebar fragment");
   sidebar.classList.add("lsv7-sidebar","lr-menu01");
   sidebar.setAttribute("data-lireate-sidebar-origin","sitewide-v7");
   body.classList.add("lsv7-managed","lsv7-injected");
   body.insertBefore(sidebar,body.firstChild);
   bind(sidebar);
 }).catch(function(err){
   body.removeAttribute("data-lsv7-loaded");
   body.setAttribute("data-lsv7-error","fragment-unavailable");
   if(window.console && console.warn)console.warn("[LIREATE sidebar]",err.message||err);
 });
}
function bind(sidebar){
 var soc=sidebar.querySelector(".leftSideSoc");
 if(soc)soc.classList.add("lr-menu01-soc");
 var page=(location.pathname||"/").replace(/\/+$/,"")||"/";
 var questions=Array.prototype.slice.call(sidebar.querySelectorAll(".js-question"));
 var answers=Array.prototype.slice.call(sidebar.querySelectorAll(".js-answer"));
 var homeExpanded=false;
 questions.forEach(function(q,i){
   var answer=answers[i];if(!answer)return;
   var id="lsv7-nav-"+i;
   if(!answer.id)answer.id=id;
   if(!answer.hasAttribute("data-lr-persist-open")){
     answer.hidden=true;
     q.setAttribute("aria-expanded","false");
   }
   q.setAttribute("role","button");
   q.setAttribute("tabindex","0");
   q.setAttribute("aria-controls",answer.id);
   if(q.getAttribute("aria-expanded")!=="true"){
     q.setAttribute("aria-expanded","false");
   }
   answer.style.height="";
   function toggle(){
     var open=q.getAttribute("aria-expanded")!=="true";
     questions.forEach(function(other,j){
       if(other===q)return;
       other.setAttribute("aria-expanded","false");
       if(answers[j])answers[j].hidden=true;
     });
     q.setAttribute("aria-expanded",open?"true":"false");
     answer.hidden=!open;
   }
   q.addEventListener("click",toggle);
   q.addEventListener("keydown",function(ev){
     if(ev.key==="Enter"||ev.key===" "){ev.preventDefault();toggle();}
   });
 });
 var matchedCurrent=false;
 var links=sidebar.querySelectorAll(
   "a.leftSideNaviInSection,a.lr-menu01-link,a.leftSideNaviButton.lr-menu01-link"
 );
 Array.prototype.forEach.call(links,function(link){
   if(link.classList.contains("leftSideLogo"))return;
   if(link.protocol!=="http:"&&link.protocol!=="https:")return;
   if(link.hostname!==location.hostname)return;
   var dest=link.pathname.replace(/\/+$/,"")||"/";
   var current=(dest===page) || (dest==="/patentnye-zadachi" && page.indexOf(dest+"/")===0);
   if(!current)return;
   matchedCurrent=true;
   link.classList.add("lsv7-current","lsn-current");
   link.setAttribute("aria-current","page");
   var group=link.closest(".js-answer");
   if(group&&group.previousElementSibling){
      group.hidden=false;
      group.previousElementSibling.setAttribute("aria-expanded","true");
      group.previousElementSibling.classList.add("lr-menu01-has-current");
   }
 });
 if(page==="/" && !matchedCurrent && questions[0]&&answers[0]){
   answers[0].hidden=false;
   questions[0].setAttribute("aria-expanded","true");
   questions[0].classList.add("lr-menu01-has-current");
   homeExpanded=true;
 }
 var collapse=sidebar.querySelector("#collapseSide");
 if(collapse){
   collapse.addEventListener("click",function(){
      var isCollapsed=body.classList.toggle("lsv7-collapsed");
      collapse.setAttribute("aria-pressed",isCollapsed?"true":"false");
      collapse.setAttribute("aria-label",isCollapsed?"Развернуть левое меню":"Свернуть левое меню");
   });
 }
 var phoneToggle=sidebar.querySelector(".js-lr-phone-toggle");
 var phonePanel=sidebar.querySelector("#lr-menu01-phone-panel");
 if(phoneToggle&&phonePanel){
   phoneToggle.addEventListener("click",function(){
     var open=phoneToggle.getAttribute("aria-expanded")!=="true";
     phoneToggle.setAttribute("aria-expanded",open?"true":"false");
     phonePanel.hidden=!open;
   });
 }
 var burger=document.createElement("button");
 burger.type="button";
 burger.id="lsv7-mobile-toggle";
 burger.className="lsv7-mobile-toggle";
 burger.setAttribute("aria-controls","leftSideBar");
 burger.setAttribute("aria-expanded","false");
 burger.setAttribute("aria-label","Открыть меню сайта");
 burger.textContent="☰ Меню";
 var veil=document.createElement("div");
 veil.className="lsv7-veil";
 veil.hidden=true;
 veil.setAttribute("aria-hidden","true");
 body.appendChild(veil);
 body.appendChild(burger);
 function openMenu(value){
   body.classList.toggle("lsv7-open",value);
   burger.setAttribute("aria-expanded",value?"true":"false");
   burger.setAttribute("aria-label",value?"Закрыть меню сайта":"Открыть меню сайта");
   burger.textContent=value?"✕ Закрыть":"☰ Меню";
   veil.hidden=!value;
   if(value&&collapse){collapse.setAttribute("tabindex","-1");}
   else if(collapse){collapse.removeAttribute("tabindex");}
 }
 burger.addEventListener("click",function(){openMenu(!body.classList.contains("lsv7-open"));});
 veil.addEventListener("click",function(){openMenu(false);});
 document.addEventListener("keydown",function(ev){
   if(ev.key==="Escape"){
     openMenu(false);
     if(phoneToggle&&phonePanel&&!phonePanel.hidden){
       phoneToggle.setAttribute("aria-expanded","false");
       phonePanel.hidden=true;
     }
   }
 });
 sidebar.addEventListener("click",function(ev){
   var t=ev.target.closest("a");
   if(t)openMenu(false);
 });
 window.addEventListener("resize",function(){if(window.innerWidth>1150)openMenu(false);},{passive:true});
 if(homeExpanded&&window.console&&console.debug)console.debug("[LIREATE sidebar] home group expanded");
}
if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",init,{once:true});else init();
})();