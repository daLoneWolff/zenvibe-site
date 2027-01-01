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
 if(s==='#filters'){
  all('[data-cat]').forEach(x=>x.dataset.filterOut=(i!==0&&Number(x.dataset.cat)!==i)?'1':'')
  document.dispatchEvent(new CustomEvent('vz:filters-changed'))
 }else all('.panel').forEach((x,j)=>x.hidden=i!==j)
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
 const isProjects=listing.classList.contains('foliogrid')||!!sort
 const perPage=20
 const pager=document.createElement('nav')
 pager.className='vz-pagination'
 pager.setAttribute('aria-label',isProjects?'Projects pagination':'Blog pagination')
 pager.hidden=true
 listing.insertAdjacentElement('afterend',pager)

 let category='',tag='',currentPage=1

 function pageList(cur,total){
  if(total<=7)return Array.from({length:total},(_,i)=>i+1)
  const out=[1]
  if(cur>3)out.push('…')
  for(let p=Math.max(2,cur-1);p<=Math.min(total-1,cur+1);p++)out.push(p)
  if(cur<total-2)out.push('…')
  out.push(total)
  return out
 }

 function goPage(p){
  currentPage=p
  refresh(false)
  const target=listing
  if(target)target.scrollIntoView({behavior:'smooth',block:'start'})
 }

 function renderPager(totalPages){
  pager.hidden=totalPages<=1;
  pager.replaceChildren();
  if(pager.hidden)return;
  const base=isProjects?'/projects/':'/blog/';
  function link(p,label,rel){
   const disabled=p<1||p>totalPages;
   const a=document.createElement(disabled?'span':'a');
   a.className='vz-page-btn'+(rel?' vz-page-nav':'')+(p===currentPage?' is-active':'');
   a.textContent=label;
   if(disabled){a.setAttribute('aria-disabled','true');pager.append(a);return}
   const query=new URLSearchParams();
   if(search.value.trim())query.set('q',search.value.trim());
   if(category)query.set('category',category);
   if(tag)query.set('tag',tag);
   if(Number(sort?.value))query.set('sort',sort.value);
   if(p>1)query.set('page',p);
   a.href=base+(query.size?'?'+query:'');
   if(rel)a.rel=rel;
   a.setAttribute('aria-label',rel?rel==='prev'?'Previous page':'Next page':'Page '+p);
   if(p===currentPage)a.setAttribute('aria-current','page');
   a.onclick=e=>{e.preventDefault();e.stopPropagation();if(currentPage!==p)goPage(p)};
   pager.append(a);
  }
  link(currentPage-1,'← Prev','prev');
  for(const p of pageList(currentPage,totalPages)){
   if(p==='…'){const el=document.createElement('span');el.textContent=p;pager.append(el)}
   else link(p,String(p),'')
  }
  link(currentPage+1,'Next →','next');
 }
 function refresh(resetPage=true){
  if(resetPage)currentPage=1
  let q=search.value.trim().toLowerCase()
  const direction=Number(sort?.value||0)
  const sorted=direction?[...items].sort((a,b)=>direction*a.dataset.title.localeCompare(b.dataset.title)):items
  const matched=[]
  sorted.forEach(el=>{
   const ok=!((category&&el.dataset.category!==category)||(tag&&!el.dataset.tags?.split(',').includes(tag))||!(el.textContent+' '+el.dataset.keywords+' '+el.dataset.category).toLowerCase().includes(q))
   if(ok)matched.push(el)
   el.hidden=true
   listing.append(el)
  })
  const count=matched.length
  const totalPages=Math.max(1,Math.ceil(count/perPage))
  if(currentPage>totalPages)currentPage=totalPages
  const start=(currentPage-1)*perPage
  const visible=matched.slice(start,start+perPage)
  visible.forEach(el=>{el.hidden=false})
  renderPager(totalPages)

  for(const b of choices)b.setAttribute('aria-pressed',b.dataset.choice===category)
  const noun=isProjects?' projects':' articles'
  const statusText=count
   ?(totalPages>1
     ?'Showing '+(start+1)+'–'+(start+visible.length)+' of '+count+noun
     :count+' of '+items.length+noun)
   :'No matches. Try another search.'
  bar.querySelector('span').textContent=statusText+(tag?' · '+tag:'')
  clear.hidden=!(category||tag||q||direction)
  const params=new URLSearchParams()
  if(q)params.set('q',search.value)
  if(category)params.set('category',category)
  if(tag)params.set('tag',tag)
  if(direction)params.set('sort',direction)
  if(currentPage>1)params.set('page',currentPage)
  const canonical=document.querySelector('link[rel="canonical"]')
  if(canonical){
   const dest=new URL(canonical.href,location.href)
   if(currentPage>1)dest.searchParams.set('page',currentPage)
   else dest.searchParams.delete('page')
   canonical.href=dest.href
  }
  if(window.updatePageSEO)window.updatePageSEO(currentPage)
  history.replaceState(null,'',location.pathname+(params.size?'?'+params:''))
 }
 const params=new URLSearchParams(location.search)
 search.value=params.get('q')||''
 category=params.get('category')||'';tag=params.get('tag')||''
 currentPage=Math.max(1,parseInt(params.get('page')||'1',10)||1)
 if(sort){sort.value=params.get('sort')||'0';sort.onchange=()=>refresh(true)}
 search.oninput=()=>refresh(true)
 search.onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();refresh(true)}}
 clear.onclick=()=>{category=tag=search.value='';if(sort)sort.value='0';refresh(true)}
 for(const b of choices)b.onclick=()=>{category=b.dataset.choice;tag='';refresh(true)}
 refresh(false)
})()

;(()=>{
 // Universal automatic pagination for all growing / CMS-driven card grids
 function vzPageList(cur,total){
  if(total<=7)return Array.from({length:total},(_,i)=>i+1)
  const out=[1]
  if(cur>3)out.push('…')
  for(let p=Math.max(2,cur-1);p<=Math.min(total-1,cur+1);p++)out.push(p)
  if(cur<total-2)out.push('…')
  out.push(total)
  return out
 }

 function attachGridPagination(container,perPage,label,scrollTarget){
  if(!container||container.dataset.vzPaginated)return null
  container.dataset.vzPaginated='1'
  const items=Array.from(container.children).filter(el=>el.nodeType===1)
  const pager=document.createElement('nav')
  pager.className='vz-pagination'
  pager.setAttribute('aria-label',label)
  pager.hidden=true
  container.insertAdjacentElement('afterend',pager)

  let page=Math.max(1,parseInt(new URLSearchParams(location.search).get('page')||'1',10)||1)

  function update(reset=false,shouldScroll=false){
   if(reset)page=1
   const matched=items.filter(el=>el.dataset.filterOut!=='1')
   const totalPages=Math.max(1,Math.ceil(matched.length/perPage))
   if(page>totalPages)page=totalPages
   const start=(page-1)*perPage
   items.forEach(el=>{el.hidden=true})
   matched.slice(start,start+perPage).forEach(el=>{el.hidden=false})

   if(totalPages<=1){
    pager.hidden=true
    pager.innerHTML=''
   }else{
    pager.hidden=false
    pager.innerHTML=''
    const prev=document.createElement('button')
    prev.type='button'
    prev.className='vz-page-btn vz-page-nav'
    prev.textContent='← Prev'
    prev.disabled=page<=1
    prev.onclick=()=>{if(page>1){page--;update(false,true)}}
    pager.append(prev)

    for(const p of vzPageList(page,totalPages)){
     if(p==='…'){
      const dots=document.createElement('span')
      dots.className='vz-page-dots'
      dots.textContent='…'
      dots.setAttribute('aria-hidden','true')
      pager.append(dots)
     }else{
      const btn=document.createElement('button')
      btn.type='button'
      btn.className='vz-page-btn'+(p===page?' is-active':'')
      btn.textContent=String(p)
      if(p===page)btn.setAttribute('aria-current','page')
      btn.onclick=()=>{if(p!==page){page=p;update(false,true)}}
      pager.append(btn)
     }
    }

    const next=document.createElement('button')
    next.type='button'
    next.className='vz-page-btn vz-page-nav'
    next.textContent='Next →'
    next.disabled=page>=totalPages
    next.onclick=()=>{if(page<totalPages){page++;update(false,true)}}
    pager.append(next)
   }

   if(shouldScroll){
    const anchor=scrollTarget||container
    anchor.scrollIntoView({behavior:'smooth',block:'start'})
   }
  }

  update(false,false)
  return update
 }

 // 1. Testimonials page: 3 cards/row, 6 per page
 attachGridPagination(document.querySelector('.testimonials-sec .grid'),20,'Testimonials pagination',document.querySelector('.testimonials-sec'))

 // 2. Services page: 3 cards/row, 6 per page (synced with #filters tabs)
 const svcGrid=document.querySelector('#filters + .grid')
 if(svcGrid){
  const updateSvc=attachGridPagination(svcGrid,20,'Services pagination',document.querySelector('#filters'))
  if(updateSvc)document.addEventListener('vz:filters-changed',()=>updateSvc(true,false))
 }

 // 3. Our Solutions comparison grid: 3 cards/row, 6 per page
 attachGridPagination(document.querySelector('.compare .grid'),20,'Solutions pagination',document.querySelector('.compare'))

 // 4. Our Team / generic inner .box grids: 3 cards/row, 6 per page
 if(!document.body.classList.contains('is-home')){
  document.querySelectorAll('main .grid').forEach(g=>{
   if(!g.classList.contains('listing')&&!g.dataset.vzPaginated&&g.querySelector(':scope > .box')){
    attachGridPagination(g,20,'Items pagination',g.closest('section')||g)
   }
  })
 }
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
