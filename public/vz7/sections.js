(()=>{
const q=s=>document.querySelector(s), shelf=q('.readShelf');
const light=()=>!document.documentElement.hasAttribute('data-dark-style');
const art={
'Google Ads':'<path d="M4 19 12 5" stroke="#fbbc04" stroke-width="8" stroke-linecap="round"/><path d="M12 5 20 19" stroke="#4285f4" stroke-width="8" stroke-linecap="round"/><circle cx="4" cy="19" r="4" fill="#34a853"/>',
Vite:'<linearGradient id="v" x2="0.75" y2="1"><stop stop-color="#41d1ff"/><stop offset="1" stop-color="#bd34fe"/></linearGradient><path fill="url(#v)" d="M0 3 12 5 24 3 12 24Z"/><path fill="#ffcf27" d="M8 2 18 0 15 7 18 6 10 21 12 12 7 13Z"/>',
JavaScript:'<path fill="#f7df1e" d="M0 0H24V24H0Z"/><text x="22.5" y="21.8" text-anchor="end" font-family="Arial,sans-serif" font-weight="bold" font-size="13">JS</text>'
};
document.querySelectorAll('.techname').forEach(el=>{
 const name=el.textContent.trim();
 if(art[name]){
 el.dataset.logo=name;
 el.style.setProperty('--badge','url("data:image/svg+xml;base64,'+btoa('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">'+art[name]+'</svg>')+'")');
 }
});
q('.homefaq .ask>div')?.insertAdjacentHTML('afterbegin','<svg class="vzAdded" aria-hidden="true" width="50" height="50" viewBox="0 0 50 50"><rect width="50" height="50" rx="14" fill="#22456b"/><path d="M15 36l1.5-6a11 11 0 1 1 4 4Z" fill="none" stroke="#73c6ff" stroke-width="2"/></svg>');
if(light()&&q(".homefaq details"))q('.homefaq details').open=true;
if(!shelf||shelf.children.length<2)return;
shelf.querySelectorAll('.readStory>div:last-child').forEach(el=>{if(!el.querySelector('span'))el.insertAdjacentHTML('beforeend','<span class="vzAdded">Read article</span>')});
shelf.insertAdjacentHTML('afterend','<div class="vzPage vzAdded"><button type="button" aria-label="Previous article">←</button><button type="button" aria-label="Next article">→</button></div>');
const [prev,next]=document.querySelectorAll('.vzPage button');
function update(){prev.disabled=shelf.scrollLeft<2;next.disabled=shelf.scrollLeft+shelf.clientWidth>=shelf.scrollWidth-2}
function move(dir){shelf.scrollBy({left:dir*(shelf.children[1].offsetLeft-shelf.children[0].offsetLeft),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'})}
prev.onclick=()=>move(-1);next.onclick=()=>move(1);
shelf.addEventListener('scroll',update,{passive:true});new ResizeObserver(update).observe(shelf);update();
})();
