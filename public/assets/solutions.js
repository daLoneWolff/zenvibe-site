;(()=>{
 const group=document.querySelector('.chooser')
 if(!group)return
 const buttons=[...group.querySelectorAll('button')]
 for(const button of buttons)button.onclick=()=>{
  for(const item of buttons){
   const selected=item===button
   item.setAttribute('aria-pressed',String(selected))
   document.getElementById(item.getAttribute('aria-controls')).hidden=!selected
  }
 }
})()

;(()=>{
 const root=document.querySelector('.px, #solutions')
 if(!root)return
 const el=s=>root.querySelector(s),all=s=>[...root.querySelectorAll(s)]
 const money=n=>'NPR '+n.toLocaleString('en-US')
 const reduced=()=>matchMedia('(prefers-reduced-motion: reduce)').matches
 function show(node,delay=0){
 if(!reduced())node.animate([{opacity:0,transform:'translateY(17px)'},{opacity:1,transform:'none'}],{duration:530,easing:'cubic-bezier(.22,1,.36,1)',delay,fill:'backwards'})
 }
 const obs=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{
 if(isIntersecting){show(target,target.matches('.pxCards>div')?all('.pxCards>div').indexOf(target)*95:0);obs.unobserve(target)}
 }),{threshold:.08})
 all('.pxCards>div,.pxPrice,#request form,.pxHero .pxGrid>div:first-child').forEach(n=>obs.observe(n))
 function choose(selector,fn){
 const buttons=all(selector+' button')
 buttons.forEach((b,i)=>b.onclick=()=>{buttons.forEach(c=>c.setAttribute('aria-pressed',String(b===c)));fn(i)})
 }
 function phase(i){
 const [pct,cost,est,task]=[[100,480000,500000,'Start ground-floor columns'],[74,888000,1200000,'Inspect the third-floor slab'],[18,96000,600000,'Approve the floor tile sample']][i]
 el('#arc').setAttribute('stroke-dasharray',pct+' 100')
 el('#pct').textContent=pct+'%'
 el('#cost').textContent=money(cost)
 el('#budget').textContent='of '+money(est)+' estimated'
 el('#task').textContent=task
 show(el('.pxChart div'));show(el('.pxChart + .pxNote'))
 }
 choose('#stages',phase)
 if(el('#sitePhase'))el('#sitePhase').onchange=e=>phase(e.target.selectedIndex)
 if(el('#items')){
 const q=[2,1],paid=el('#paid')
 function compute(){
 const sum=q[0]*750+q[1]*100,d=sum-paid.valueAsNumber
 el('#total').textContent='Total · '+money(sum)
 el('#due').textContent=!paid.validity.valid||!paid.value?'Enter whole rupees from 0':d===0?(sum?'Paid in full':'No items'):(d>0?'Balance':'Change')+' · '+money(Math.abs(d))
 }
 all('#items>div').forEach((row,i)=>{
 const [minus,plus]=row.querySelectorAll('button')
 function adjust(step){q[i]+=step;minus.disabled=!q[i];plus.disabled=q[i]>=999;row.querySelector('div b').textContent=q[i];compute();show(el('#items ~ .pxNote'))}
 minus.onclick=()=>adjust(-1);plus.onclick=()=>adjust(1)
 })
 paid.oninput=compute
 }
 all('.pxChat>*,#items>div,#items~.pxNote').forEach((node,index)=>show(node,340+index*220))
 const initial=el('.pxChat span')?.textContent
 all('#prompts button').forEach((b,i)=>b.onclick=()=>{
 el('.pxChat b').textContent=b.textContent
 el('.pxChat span').innerHTML=[initial,'The AI preview is NPR 2,999 per month. <a href="#pricing">Compare sample prices</a>.','You can <a href="tel:+9779746230853">call our team</a> or <a href="/request-demo/?topic=ai">request a guided demo</a>.'][i]
 if(root.id==='solutions')el('.pxChat span a[href^="#"]')?.setAttribute('href',(i===1?'/our-solutions/ai/#pricing':'/request-demo/?topic=ai'))
 show(el('.pxChat b'));show(el('.pxChat span'),280)
 })
 choose('.pxPrice .pxTabs',i=>{
 const n=el('.pxPrice>strong')
 n.innerHTML=money(Number(el('.pxPrice').dataset.cost)*(i?12:1))+' <small>/ '+(i?'year':'month')+'</small>'
 show(n)
 })
})()

;(()=>{
 document.querySelectorAll('.vzChooser').forEach(group=>{
 const picks=[...group.querySelectorAll('.vzPick')]
 const wide=matchMedia('(min-width:1061px)')
 function select(btn,collapse=false){
 const on=!(collapse&&!wide.matches&&btn.getAttribute('aria-expanded')==='true')
 picks.forEach(item=>{
  const active=on&&item===btn
  item.setAttribute('aria-expanded',String(active))
  item.nextElementSibling.hidden=!active
 })
 }
 picks.forEach((button,i)=>{
 let hover
 button.addEventListener('click',()=>{
 select(button,true)
 if(!wide.matches){
 const nav=document.querySelector('#nav')
 const gap=button.getBoundingClientRect().top-nav.getBoundingClientRect().top
 if(gap<0||gap+button.offsetHeight+button.nextElementSibling.offsetHeight>nav.clientHeight)nav.scrollTop+=gap-8
 }
 })
 button.onpointerenter=e=>{
 if(wide.matches&&e.pointerType==='mouse'&&!document.querySelector('.vzInfo:focus-within'))hover=setTimeout(()=>select(button),125)
 }
 button.onpointerleave=()=>clearTimeout(hover)
 button.onkeydown=e=>{
 const dest={ArrowUp:i-1,ArrowDown:i+1,Home:0,End:picks.length-1}[e.key]
 if(dest===undefined)return
 e.preventDefault()
 const next=picks[(dest+picks.length)%picks.length]
 select(next);next.focus()
 }
 })
 wide.addEventListener('change',()=>{if(wide.matches&&picks.length&&picks.every(b=>b.nextElementSibling.hidden))select(picks[0])})
})
})()

