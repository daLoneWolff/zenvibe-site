(()=>{
const doc=document.documentElement;
for(const host of document.querySelectorAll('[data-vz7]')){
 const root=host.attachShadow({mode:'open'});
 const css=document.createElement('link');
 css.rel='stylesheet';css.href='/vz7/ui.css';
 root.append(css,...Array.from(host.childNodes));
 const $=s=>root.querySelector(s),all=s=>root.querySelectorAll(s);
 const sync=()=>$('.skin').classList.toggle('light',!(doc.hasAttribute('data-dark-style')||doc.dataset.theme==='dark'));
 sync();new MutationObserver(sync).observe(doc,{attributes:true,attributeFilter:['data-theme','data-dark-style']});
 if(host.dataset.vz7==='footer')footer();
 if(host.dataset.vz7==='team')team();
 if(host.dataset.vz7==='jobs')jobs();
 function footer(){
 if($('.totop'))$('.totop').onclick=()=>window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'instant':'smooth'});
 const mobile=matchMedia('(max-width:750px)');
 all('details').forEach(d=>{
   d.open=!mobile.matches;
   d.querySelector('summary').onclick=e=>{if(!mobile.matches)e.preventDefault()};
   mobile.addEventListener('change',()=>d.open=!mobile.matches);
 });
 if(!$('.word'))return;
all('.wave g').forEach((g,j)=>{for(let i=0;i<28;i++){let y=i*3;g.innerHTML+='<path d="M-10 '+(60+y+j*38)+' C240 '+(350-y)+' 310 '+(-80+y*2)+' 690 160 S1140 '+(310-y*3)+' 1450 '+(48+y+j*48)+'" opacity="'+(.25+i/45)+'"/>'}})
all('.wave g').forEach((g,j)=>{
 const light=g.children[j?7:18].cloneNode(false);
 light.setAttribute('class','spark'); light.setAttribute('pathLength','1600');
 light.setAttribute('opacity','.95'); light.style.animationDelay=j?'-3s':'-1s';
 g.append(light)
})
;(()=>{
 const word=root.querySelector('.word'),art=root.querySelector('.art'),lens=root.querySelector('.lens');
 const letters=Array.from(word.querySelectorAll('.reactive'));
 const centers=[123,310,416,560,690,812,960];
 const reduce=matchMedia('(prefers-reduced-motion:reduce)');
 let timer;
 function release(){
   clearTimeout(timer);
   letters.forEach(el=>el.style.transform='');
   lens.classList.remove('visible');
 }
 function move(e){
   if(reduce.matches)return;
   clearTimeout(timer);
   const r=word.getBoundingClientRect(),a=art.getBoundingClientRect();
   const x=(e.clientX-r.left)*982/r.width;
   const y=Math.max(-1,Math.min(1,2*(e.clientY-r.top)/r.height-1));
   letters.forEach((el,i)=>{
     const distance=(centers[i]-x)/135;
     const strength=.30+.70*Math.exp(-distance*distance*.55);
     const sign=i%2===0?-1:1;
     const lift=sign*strength*26+strength*y*6;
     const tilt=sign*strength*4.2+Math.tanh(distance)*1.1;
     el.style.transform='translateY('+lift+'px) rotate('+tilt+'deg)';
   });
   lens.style.left=(e.clientX-a.left)+'px';
   lens.style.top=(e.clientY-a.top)+'px';
   lens.classList.add('visible');
 }
 word.addEventListener('pointerdown',move);
 word.addEventListener('pointermove',move);
 word.addEventListener('pointerleave',e=>{if(e.pointerType!=='touch')release()});
 word.addEventListener('pointerup',e=>{if(e.pointerType!=='mouse')timer=setTimeout(release,320)});
 word.addEventListener('pointercancel',release);
 window.addEventListener('blur',release);
 reduce.addEventListener('change',release);
})();

 }
 function team(){
 all('.person').forEach(button=>{
   const dialog=button.nextElementSibling;
   button.onclick=()=>dialog.showModal();
   dialog.querySelector('.close').onclick=()=>dialog.close();
   dialog.onclick=e=>{if(e.target===dialog)dialog.close()};
 });
 }
 function jobs(){
 all('.toggle').forEach(b=>b.onclick=()=>{
    const d=root.getElementById(b.getAttribute('aria-controls'));
    d.hidden=!d.hidden;b.setAttribute('aria-expanded',String(!d.hidden));b.textContent=d.hidden?'View details +':'Hide details −';
 });
 const form=$('#candidate');
 if(!form)return;
 const role=$('#position'),file=$('#resume'),review=$('#review');
 const edit=()=>{review.hidden=true;form.hidden=false};
 role.onchange=()=>{
   const selected=role.selectedOptions[0];
   $('#jobtitle').textContent=selected.textContent;
   $('#description').textContent=selected.dataset.description;
   $('aside .jobmeta').textContent=selected.dataset.meta;
   history.replaceState(null,'','?apply='+role.value);
 };
const val=id=>$('#'+id).value.trim();
function checkFile(){
 const f=file.files[0];$('#filelabel').textContent=f?f.name:'Choose a PDF';
 const msg=f&&(!/\.pdf$/i.test(f.name)||f.size>5242880||!f.size)?'Choose a non-empty PDF up to 5 MB.':'';
 file.setCustomValidity(msg);$('.error').textContent=msg;
}
file.onchange=checkFile;
$('#phone').oninput=()=>{const phone=val('phone');$('#phone').setCustomValidity(/^\+?[\d ()-]+$/.test(phone)&&/^\d{7,15}$/.test(phone.replace(/\D/g,''))?'':'Enter a phone number with 7 to 15 digits.')};
function fields(){return [['Position',role.selectedOptions[0].textContent],['Full name',val('fullname')],['Email',val('email')],['Phone',val('phone')],['Portfolio',val('portfolio')],['Cover note',val('note')],['CV',file.files[0].name]].filter(pair=>pair[1])}
form.onsubmit=async e=>{
 e.preventDefault();checkFile();$('#phone').oninput();if(!form.reportValidity())return;
 const f=file.files[0];try{if(await f.slice(0,5).text()!=='%PDF-')throw Error()}catch{$('.error').textContent='Could not read this PDF. Choose another file.';return}
 if(f!==file.files[0])return;
 const dl=$('#review dl');dl.replaceChildren();
 fields().forEach(([k,v])=>{const dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=k;dd.textContent=v;dl.append(dt,dd)});
 form.hidden=true;review.hidden=false;review.scrollIntoView({block:'start'});$('#edit').focus({preventScroll:true});
};
$('#edit').onclick=()=>{edit();form.scrollIntoView();role.focus({preventScroll:true})};

 $('#send').onclick=async()=>{
  const btn=$('#send'),status=$('#status');
  btn.disabled=true;$('#edit').disabled=true;status.textContent='Submitting…';
  try{
   const response=await fetch(form.action,{method:'POST',headers:{Accept:'application/json'},body:new FormData(form),credentials:'same-origin'});
   const result=await response.json().catch(()=>({}));
   if(!response.ok||!result.saved){
     status.textContent=({413:'The file exceeds the server upload limit.',419:'Session expired. Refresh before applying.',429:'Too many attempts. Please try later.',404:'This vacancy is no longer available.'})[response.status]||(response.status===422?result.message:null)||'Could not confirm submission. Please contact Vibezen.';
     return;
   }
   form.reset();review.hidden=true;$('.done').hidden=false;$('.done').scrollIntoView({block:'center'});
  }catch{status.textContent='Connection interrupted. Submission could not be confirmed.'}
  finally{btn.disabled=false;$('#edit').disabled=false}
 }
 }
}
})();
