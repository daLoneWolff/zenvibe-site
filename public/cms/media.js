;(()=>{
 const one=(s,n=document)=>n.querySelector(s)
 const drop=one('.drop'),files=one('#images')
 if(drop&&files){
  one('#chooseFiles').onclick=()=>files.click()
  files.onchange=()=>{
   const queue=one('#queue'),batch=Array.from(files.files)
   queue.hidden=!batch.length
   const invalid=batch.length>10||batch.some(f=>f.size>5242880)
   one('p',queue).textContent=invalid?'Select up to 10 files of 5 MB each.':batch.map(f=>f.name).join(' · ')
   one('button',queue).disabled=invalid
  }
  drop.ondragover=e=>{e.preventDefault();drop.classList.add('over')}
  drop.ondragleave=()=>drop.classList.remove('over')
  drop.ondrop=e=>{e.preventDefault();drop.classList.remove('over');files.files=e.dataTransfer.files;files.onchange()}
 }
 for(const box of document.querySelectorAll('[data-filter-grid]')){
  const q=one('input[type=search]',box),type=one('select',box)
  function filter(){
   let n=0
   for(const item of box.querySelectorAll('[data-search]')){
    item.hidden=!item.dataset.search.toLowerCase().includes(q.value.trim().toLowerCase())||!!(type?.value&&!item.dataset.kind.includes(type.value))
    if(!item.hidden)n++
   }
   if(one('[data-count]',box))one('[data-count]',box).textContent=n+' results'
  }
  q.oninput=filter
  if(type)type.onchange=filter
  filter()
 }
 const copy=one('[data-copy]')
 if(copy)copy.onclick=async()=>{try{await navigator.clipboard.writeText(copy.dataset.copy);copy.textContent='Copied'}catch{prompt('Copy image URL',copy.dataset.copy)}}
 const modal=one('#mediaPicker')
 if(!modal)return
 const open=one('[data-pick]'),field=open.dataset.pick,input=document.getElementsByName(field)[0],preview=open.nextElementSibling,grid=one('.mediaGrid',modal)
 function show(src){preview.hidden=!src;if(src)preview.src=src}
 if(field!=='target'){show(input.value);input.addEventListener('change',()=>show(input.value))}
 async function load(){
  grid.textContent='Loading…'
  try{
   const res=await fetch('/admin/media/choices',{headers:{Accept:'application/json'},cache:'no-store'})
   if(!res.ok)throw Error()
   const list=await res.json()
   grid.replaceChildren()
   for(const item of list){
    const card=document.createElement('button'),img=new Image(),title=document.createElement('b')
    card.type='button';card.className='mediaTile';card.dataset.search=item.title+' '+item.path
    img.loading='lazy';img.src=item.path;img.alt='';title.textContent=item.title
    card.append(img,title)
    card.onclick=()=>{
     input.value=field==='target'?item.id:field==='image'?item.path:new URL(item.path,location.origin).href
     show(item.path);modal.close()
     if(one('#applyPlacement'))one('#applyPlacement').disabled=false
    }
    grid.append(card)
   }
   one('input',modal).oninput()
  }catch{grid.textContent='Unable to load images. Check your login and refresh.'}
 }
 open.onclick=()=>{modal.showModal();load()}
 one('[data-close]',modal).onclick=()=>modal.close()
 one('[data-reload]',modal).onclick=load
})()
