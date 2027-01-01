;(()=>{
 const $=(s,n=document)=>n.querySelector(s),all=(s,n=document)=>Array.from(n.querySelectorAll(s))
 const theme=$('#adminTheme'),seek=$('#seek'),csrf=$('[name=csrf-token]').content
 if(!theme)return
 function mode(dark){document.documentElement.classList.toggle('night',dark);theme.textContent=dark?'☀':'☾';try{localStorage.setItem('vz-admin-theme',dark?'dark':'light')}catch{}}
 try{mode(localStorage.getItem('vz-admin-theme')==='dark')}catch{}
 theme.onclick=()=>mode(!document.documentElement.classList.contains('night'))
 seek.oninput=()=>{for(let a of all('#sidebar nav a'))a.hidden=!a.innerText.toLowerCase().includes(seek.value.trim().toLowerCase());if(seek.value&&window.innerWidth<950)$('#menu').click()}
 document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key==='k'){e.preventDefault();seek.focus()}})
 const element=(tag,cls,text)=>{const e=document.createElement(tag);if(cls)e.className=cls;if(text)e.textContent=text;return e}
 const btn=(text,fn,cls='')=>{let b=element('button',cls,text);b.type='button';b.onclick=fn;return b}
 const api=async(path,data)=>{
  const r=await fetch('/admin/media'+path,{method:data?'POST':'GET',body:data,headers:{'X-CSRF-TOKEN':csrf,Accept:'application/json'}})
  const res=await r.json();if(!r.ok)throw Error(res.message||'Unable to save image.');return res
 }
 async function library(use){
  const main=$('main'),panel=element('section','lib'),y=window.scrollY
  main.hidden=true;main.after(panel);window.scrollTo(0,0)
  panel.innerHTML=`<div class="row"><h1>Media Library</h1><button type="button" class="back">← Back to editor</button></div><div class="columns"><section><div class="panel row"><input type="search" placeholder="Search media" aria-label="Search media"><button type="button" class="primary upload">Upload images</button><input hidden type="file" multiple accept="image/webp,image/png,image/jpeg,image/gif"></div><p role="status">Loading images…</p><div class="mediaGrid"></div></section><section class="panel detail"><h2>Image details</h2><img class="large" alt=""><label>Alt text<input name="alt" maxlength="250"></label><label>Title<input name="title" required maxlength="180"></label><label>Image caption<textarea rows="2" name="caption"></textarea></label><label>Description<textarea rows="3" name="description"></textarea></label><input aria-label="File URL" readonly class="path"><div class="row"><button type="button" class="primary use">Use this image</button><button class="copy" type="button">Copy URL</button></div><small role="status"></small></section></div>`
  const q=s=>$(s,panel),file=q('[type=file]'),grid=q('.mediaGrid'),search=q('[type=search]'),msg=q('p'),detail=q('.detail')
  const finish=()=>{panel.remove();main.hidden=false;window.scrollTo(0,y)}
  q('.back').onclick=finish;detail.hidden=true
  let list=[],selected
  function select(m){
   selected=m;detail.hidden=false
   q('.large').src=m.path;q('.path').value=new URL(m.path,location.origin).href
   all('[name]',detail).forEach(e=>e.value=m[e.name]||'')
   all('.mediaTile',grid).forEach(t=>t.classList.toggle('chosen',t.dataset.id==m.id))
   if(window.innerWidth<850)detail.scrollIntoView({block:'start'})
  }
  function draw(){
   grid.replaceChildren()
   for(const m of list.filter(x=>(x.title+' '+x.alt+' '+x.path).toLowerCase().includes(search.value.toLowerCase()))){
    const b=btn('',()=>select(m),'mediaTile'),im=new Image()
    im.loading='lazy';im.src=m.path;im.alt=m.alt||'';b.dataset.id=m.id
    b.append(im,element('b','',m.title));grid.append(b)
   }
   msg.textContent=grid.children.length+' images · select one to edit its details'
  }
  async function load(path){try{list=await api('/choices');search.value='';draw();if(path)select(list.find(x=>x.path===path))}catch(e){msg.textContent=e.message}}
  search.oninput=draw
  q('.upload').onclick=()=>file.click()
  file.onchange=async()=>{
   if(!file.files.length)return
   let d=new FormData;for(let f of file.files)d.append('files[]',f)
   msg.textContent='Uploading…'
   try{let r=await api('',d);await load(r.uploaded[0])}catch(e){msg.textContent=e.message}
  }
  q('.copy').onclick=async()=>{try{await navigator.clipboard.writeText(q('.path').value);q('.copy').textContent='Copied'}catch{q('.path').select()}}
  q('.use').onclick=async()=>{
   if(!selected)return
   let d=new FormData;d.append('_method','PUT')
   const attrs=all('[name]',detail)
   for(const input of attrs)d.append(input.name,input.value)
   try{
    if(attrs.some(i=>i.value!==(selected[i.name]||'')))selected=await api('/'+selected.id,d)
    finish();use(selected)
   }catch(e){q('small').textContent=e.message}
  }
  await load()
 }
 for(const b of all('[data-pick]')){
  const name=b.dataset.pick,field=Array.from(b.closest('form').elements).find(e=>e.name===name),img=b.nextElementSibling
  if(!field)continue
  const show=src=>{img.hidden=!src;if(src)img.src=src;b.textContent=src?'Replace image':'Choose image'}
  if(name!=='target'){show(field.value);field.onchange=()=>show(field.value);b.parentElement.append(btn('Remove',()=>{field.value='';show('')},'removeLink'))}
  b.onclick=()=>library(m=>{field.value=name==='target'?m.id:name==='seo[image]'?new URL(m.path,location.origin).href:m.path;show(m.path);if($('#applyPlacement'))$('#applyPlacement').disabled=false})
 }
 for(const field of all('textarea[data-rich]')){
  const editor=element('div','rich'),bar=element('div','rbar'),tools=element('div','rtools'),body=element('div','visual'),words=element('div','words')
  field.before(editor);editor.append(bar,tools,body,field,words)
  field.hidden=true;body.contentEditable='true';body.setAttribute('role','textbox');body.setAttribute('aria-label','Page content')
  function safe(html){
   const tpl=element('template');tpl.innerHTML=html
   for(const e of all('*',tpl.content)){
    if(!/^(P|BR|HR|H[234]|B|I|EM|STRONG|U|S|STRIKE|UL|OL|LI|A|BLOCKQUOTE|CODE|PRE|FIGURE|FIGCAPTION|IMG|DIV|SPAN)$/.test(e.tagName)){e.replaceWith(...e.childNodes);continue}
    let src=e.getAttribute('src'),href=e.getAttribute('href'),alt=e.getAttribute('alt'),title=e.getAttribute('title'),align=e.style.textAlign
    for(let a of [...e.attributes])e.removeAttribute(a.name)
    if(e.tagName==='A'&&/^(https?:\/\/|\/(?!\/)|#|mailto:|tel:)/i.test(href||''))e.setAttribute('href',href)
    if(e.tagName==='IMG'){if(!/^\/(media|assets)\/[\w./-]+$/i.test(src||'')){e.remove();continue}e.src=src;e.alt=alt||'';e.title=title||''}
    if(['left','right','center'].includes(align))e.style.textAlign=align
   }
   return tpl.innerHTML
  }
  body.innerHTML=safe(field.value)
  let saved
  function remember(){let sel=window.getSelection();if(sel.rangeCount&&body.contains(sel.anchorNode))saved=sel.getRangeAt(0).cloneRange()}
  function sync(){if(field.hidden)field.value=body.innerHTML;words.textContent='Word count · '+((field.hidden?body.innerText:field.value.replace(/<[^>]*>/g,' ')).match(/\S+/g)||[]).length}
  function run(k,arg){body.focus();if(saved&&body.contains(saved.startContainer)){let s=window.getSelection();s.removeAllRanges();s.addRange(saved)}document.execCommand(k,false,arg);remember();sync()}
  body.onkeyup=body.onmouseup=body.onblur=remember
  body.oninput=field.oninput=sync;field.form.addEventListener('submit',sync)
  body.onpaste=e=>{e.preventDefault();run('insertText',e.clipboardData.getData('text/plain'))}
  body.ondrop=e=>e.preventDefault()
  function switchMode(code){sync();field.hidden=!code;tools.hidden=body.hidden=code;if(!code){body.innerHTML=safe(field.value);saved=null}sync()}
  bar.append(btn('＋ Add Media',()=>library(m=>{let fig=element('figure'),img=new Image;img.src=m.path;img.alt=m.alt||'';img.title=m.title;fig.append(img);if(m.caption)fig.append(element('figcaption','',m.caption));if(field.hidden)run('insertHTML',fig.outerHTML+'<p><br></p>');else field.value+=fig.outerHTML})),btn('Visual',()=>switchMode(false)),btn('Code',()=>switchMode(true)))
  let format=element('select');format.setAttribute('aria-label','Paragraph style')
  for(const [tag,name] of Object.entries({p:'Paragraph',h2:'Heading 2',h3:'Heading 3',h4:'Heading 4',blockquote:'Quote'}))format.add(new Option(name,tag))
  format.onchange=()=>run('formatBlock',format.value);tools.append(format)
  for(let [k,l] of Object.entries({bold:'𝐁',italic:'𝑰',underline:'U',insertUnorderedList:'• List',insertOrderedList:'1. List',justifyLeft:'Left',justifyCenter:'Center',justifyRight:'Right',createLink:'Link',unlink:'Unlink',undo:'↶',redo:'↷',removeFormat:'Clear'})){
   let action=btn(l,()=>{if(k!=='createLink')return run(k);const url=prompt('Link URL · https:// or /path/');if(/^(https?:\/\/|\/(?!\/)|#|mailto:|tel:)/i.test(url||''))run(k,url)})
   action.title=k;tools.append(action)
  }
  sync()
 }
 const profiles=$('textarea[name=profiles]')
 if(profiles){
  profiles.hidden=true;let holder=element('div','profiles')
  profiles.after(holder)
  function sync(){profiles.value=all('.profileLink',holder).map(row=>all('input',row).map(i=>i.value.trim()).join(' | ')).filter(s=>s!==' | ').join('\n')}
  function add(n='',u=''){
   const line=element('div','profileLink'),name=element('input'),url=element('input')
   name.placeholder='Network';name.value=n.trim();name.setAttribute('list','networks');url.placeholder='https://';url.value=u.trim()
   line.append(name,url,btn('↑',()=>{line.previousElementSibling?.before(line);sync()}),btn('↓',()=>{line.nextElementSibling?.after(line);sync()}),btn('×',()=>{line.remove();sync()},'removeLink'));holder.append(line)
  }
  for(let pair of profiles.value.split('\n'))if(pair.trim())add(...pair.split('|'))
  holder.oninput=sync;holder.after(btn('＋ Add social profile',()=>add()))
  const names=element('datalist');names.id='networks';for(let n of ['LinkedIn','Instagram','Facebook','X','TikTok','WhatsApp','YouTube','Threads','GitHub','Dribbble','Behance','Website'])names.append(new Option(n,n));holder.after(names)
 }
})()
