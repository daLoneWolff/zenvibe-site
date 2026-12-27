const el=s=>document.querySelector(s)
if(el('#menu')){
 const menu=open=>{
 el('#sidebar').classList.toggle('open',open)
 el('#shade').hidden=!open
 el('#menu').setAttribute('aria-expanded',open)
 }
 el('#menu').onclick=()=>menu(true)
 el('#shade').onclick=()=>menu(false)
 document.addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)})
 const current=new URL(location.href)
 for(const a of document.querySelectorAll('nav a')){
 const link=new URL(a.href)
 a.classList.toggle('on',link.pathname===current.pathname&&['section','kind'].every(k=>link.searchParams.get(k)===current.searchParams.get(k)))
 }
}
document.querySelectorAll('input[type=color]').forEach(i=>i.oninput=()=>i.nextElementSibling.textContent=i.value)
for(const [field,tag] of [['title','h3'],['description','p'],['canonical','small']]){
 const input=document.getElementsByName('seo['+field+']')[0]
 if(input)input.oninput=()=>el('.preview '+tag).textContent=input.value
}
