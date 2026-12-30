(()=>{
const $=s=>document.querySelector(s), all=s=>Array.from(document.querySelectorAll(s)), nav=$('nav'), menu=$('#menu')
try{; try{
function toggle(on){nav.classList.toggle('open',on);menu.setAttribute('aria-expanded',on);menu.textContent=on?'×':'☰'}
const branches=all('.branch'),drop=$('.drop'),desktop=matchMedia('(min-width:1061px)')
let timer
function show(branch){
 clearTimeout(timer)
 if(branch)drop.open=false
 branches.forEach(b=>{
 b.querySelector('.trigger').setAttribute('aria-expanded',b===branch)
 b.querySelector('.fly').hidden=b!==branch
 })
}
function closeNav(){show(null);toggle(false);drop.open=false}
if(menu) menu.onclick=()=>nav.classList.contains('open')?closeNav():toggle(true)
drop.querySelector('summary').addEventListener('click',()=>show(null))
for(const b of branches){
 const trigger=b.querySelector('.trigger')
 let hovering=false
 trigger.onclick=e=>{
 const opened=trigger.getAttribute('aria-expanded')==='true'
 show(opened&&!(hovering&&e.detail)?null:b)
 hovering=false
 }
 trigger.onpointerenter=e=>{if(desktop.matches&&e.pointerType==='mouse'&&trigger.getAttribute('aria-expanded')!=='true'){show(b);hovering=true}}
 b.onpointerleave=e=>{hovering=false;if(desktop.matches&&e.pointerType==='mouse'&&!b.querySelector('.fly').hidden)timer=setTimeout(()=>show(null),230)}
 b.onpointerenter=()=>clearTimeout(timer)
}
document.addEventListener('click',e=>{
 if(!e.target.closest('header')||e.target.closest('a'))closeNav()
 else if(!e.target.closest('.drop'))drop.open=false
})
document.addEventListener('focusin',e=>{
 if(!e.target.closest('header'))closeNav()
 else if(!e.target.closest('.branch'))show(null)
 if(!e.target.closest('.drop'))drop.open=false
})
document.addEventListener('keydown',e=>{
 if(e.key!=='Escape')return
 const active=$('.trigger[aria-expanded=true]')
 if(active){show(null);active.focus()}
 else if(drop.open){drop.open=false;drop.querySelector('summary').focus()}
 else if(nav.classList.contains('open')){closeNav();menu.focus()}
})
function resizeMenu(){closeNav()}
desktop.addEventListener('change',resizeMenu);resizeMenu()
}catch(_){}
}catch(_e){}
for(const s of ['#filters','.industry'])all(s+' button').forEach((b,i,list)=>b.onclick=()=>{
 list.forEach(x=>x.setAttribute('aria-pressed',x===b))
 if(s==='#filters')all('[data-cat]').forEach(x=>x.hidden=i!==0&&Number(x.dataset.cat)!==i)
 else all('.panel').forEach((x,j)=>x.hidden=i!==j)
})
if($('#search'))$('#search').oninput=e=>{all('article details').forEach(x=>x.hidden=!x.textContent.toLowerCase().includes(e.target.value.toLowerCase().trim()));$('#empty').hidden=!!$('article details:not([hidden])')}
if($('#qty'))$('#qty').oninput=e=>$('#qty').closest('.demo').querySelector('output').textContent=e.target.value&&e.target.validity.valid?'NPR '+(750*e.target.value).toLocaleString('en-IN'):'Enter 1 to 999 units'
if($('#phase'))$('#phase').onchange=e=>{$('progress').value=e.target.value;$('#phase').closest('.demo').querySelector('output').textContent=e.target.value+'% complete'}
all('.question').forEach((b,i)=>b.onclick=()=>b.closest('.demo').querySelector('output').textContent=i?'Yes. Choose Request a demo and share your use case.':'Kalanki, Ward 14, Kathmandu, Nepal.')
if($('.copyurl'))$('.copyurl').onclick=async e=>{
 try{await navigator.clipboard.writeText(location.href.split('#')[0]);$('.copyurl').textContent='Link copied'}
 catch{window.prompt('Copy the article link',location.href.split('#')[0])}
}
all('.share-bar [data-share]').forEach(a=>{
 const u=encodeURIComponent(location.href.split('#')[0]),t=encodeURIComponent(document.title)
 const map={
  facebook:'https://www.facebook.com/sharer/sharer.php?u='+u,
  x:'https://twitter.com/intent/tweet?url='+u+'&text='+t,
  linkedin:'https://www.linkedin.com/sharing/share-offsite/?url='+u,
  whatsapp:'https://wa.me/?text='+t+'%20'+u
 }
 if(map[a.dataset.share])a.href=map[a.dataset.share]
})
if($('#topic')){
 const t=$('#topic'),v=new URLSearchParams(location.search).get('topic')
 if([...t.options].some(o=>o.value===v))t.value=v
}
})()
document.querySelector('#showmap')?.addEventListener('click',function(){
 const map=this.previousElementSibling
 map.hidden=false
 map.src=map.dataset.src
 this.hidden=true
})
;(()=>{
 const toggle=document.querySelector('#theme'),root=document.documentElement
 function setTheme(dark){
 root.dataset.theme=dark?'dark':'light'
 toggle.title=dark?'Switch to light theme':'Switch to dark theme'
 toggle.setAttribute('aria-label',toggle.title)
 }
 setTheme(root.dataset.theme==='dark')
 toggle.onclick=()=>{
  setTheme(root.dataset.theme!=='dark')
  try{localStorage.setItem('vz-theme',root.dataset.theme)}catch{}
 }
 window.addEventListener('storage',e=>{if(e.key==='vz-theme')setTheme(e.newValue==='dark')})
 window.addEventListener('pageshow',()=>{try{setTheme(localStorage.getItem('vz-theme')==='dark')}catch{}})
})()
;(()=>{
 const search=document.querySelector('#lookup')
 if(!search)return
 const listing=document.querySelector('.listing')
 if(!listing){
  search.onkeydown=e=>{if(e.key==='Enter')location.href='/blog/?q='+encodeURIComponent(search.value.trim())}
  return
 }
 const items=Array.from(listing.children),sort=document.querySelector('#ordering'),choices=[...document.querySelectorAll('[data-choice]')],bar=document.querySelector('.resultbar'),clear=bar.querySelector('button')
 let category='',tag=''
 function refresh(){
  let q=search.value.trim().toLowerCase(),count=0
  const direction=Number(sort?.value||0)
  const sorted=direction?[...items].sort((a,b)=>direction*a.dataset.title.localeCompare(b.dataset.title)):items
  sorted.forEach(el=>{
   el.hidden=!!((category&&el.dataset.category!==category)||(tag&&!el.dataset.tags?.split(',').includes(tag))||!(el.textContent+' '+el.dataset.keywords+' '+el.dataset.category).toLowerCase().includes(q))
   if(!el.hidden)count++
   listing.append(el)
  })
  for(const b of choices)b.setAttribute('aria-pressed',b.dataset.choice===category)
  bar.querySelector('span').textContent=(count?count+' of '+items.length+(sort?' projects':' articles'):'No matches. Try another search.')+(tag?' · '+tag:'')
  clear.hidden=!(category||tag||q||direction)
  const params=new URLSearchParams()
  if(q)params.set('q',search.value)
  if(category)params.set('category',category)
  if(tag)params.set('tag',tag)
  if(direction)params.set('sort',direction)
  history.replaceState(null,'',location.pathname+(params.size?'?'+params:''))
 }
 const params=new URLSearchParams(location.search)
 search.value=params.get('q')||''
 category=params.get('category')||'';tag=params.get('tag')||''
 if(sort){sort.value=params.get('sort')||'0';sort.onchange=refresh}
 search.oninput=refresh
 search.onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();refresh()}}
 clear.onclick=()=>{category=tag=search.value='';if(sort)sort.value='0';refresh()}
 for(const b of choices)b.onclick=()=>{category=b.dataset.choice;tag='';refresh()}
 refresh()
})()

;(()=>{
 const fine=matchMedia('(hover:hover) and (pointer:fine) and (prefers-reduced-motion:no-preference) and (forced-colors:none)')
 const mark=document.createElement('div')
 mark.className='vzPointer'
 mark.setAttribute('aria-hidden','true')
 mark.hidden=true
 document.body.append(mark)
 function hide(){mark.hidden=true;mark.classList.remove('down')}
 window.addEventListener('pointermove',e=>{
 if(!fine.matches||e.pointerType!=='mouse'||e.target.closest('input,select,textarea,[contenteditable]')||e.buttons&&window.getSelection()?.toString())return hide()
 mark.style.transform='translate3d('+(e.clientX-16)+'px,'+(e.clientY-16)+'px,0)'
 mark.classList.toggle('over',!!e.target.closest('a,button,summary'))
 mark.hidden=false
 },{passive:true})
 document.documentElement.addEventListener('pointerleave',hide)
 window.addEventListener('blur',hide)
 window.addEventListener('pointerdown',()=>mark.classList.add('down'))
 window.addEventListener('pointerup',()=>mark.classList.remove('down'))
 fine.addEventListener('change',hide)
})()
