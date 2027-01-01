;(()=>{
 const mobile=matchMedia('(max-width:700px)')
 const groups=document.querySelectorAll('.directory')
 const sync=()=>groups.forEach(group=>{
  group.open=!mobile.matches
  group.querySelector('summary').tabIndex=mobile.matches?0:-1
 })
 groups.forEach(group=>group.querySelector('summary').onclick=e=>{
  if(!mobile.matches)e.preventDefault()
 })
 sync()
 mobile.addEventListener('change',sync)
 const card=document.querySelector('.summit')
 if(card&&'IntersectionObserver' in window){
  const observer=new IntersectionObserver(([entry])=>{
   if(!entry.isIntersecting)return
   observer.disconnect()
   if(!matchMedia('(prefers-reduced-motion: reduce)').matches)card.classList.add('arrive')
  })
  observer.observe(card)
 }
})()

;(()=>{
 const host=document.querySelector('.summit')
 if(!host)return
 const wave=Array.from({length:22},(_,i)=>'<path d="M-30 '+(177+i*2)+' C330 '+(100+i*6)+' 375 '+(290-i*5)+' 660 '+(147+i*4)+' S1020 '+(185+i*2)+' 1250 '+(112+i*3)+'"/>').join('')
 host.insertAdjacentHTML('afterbegin','<svg class="vzWave" viewBox="0 0 1200 220" aria-hidden="true" preserveAspectRatio="none" fill="none" stroke="currentColor" stroke-width="0.8">'+wave+'</svg>')
})()

;(()=>{
 const wa=document.querySelector('.vz-footer-socials a[aria-label="WhatsApp" i]')?.href||'https://wa.me/9779746230853'
 const safeWa=wa.replace(/&/g,'&amp;').replace(/"/g,'&quot;')
 const dock=document.createElement('div')
 dock.className='vzDock'
 dock.innerHTML=`<a class="vzFloat vzGreen" href="${safeWa}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>WhatsApp</title><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
 <button type="button" class="vzFloat vzRobot" aria-expanded="false" aria-controls="vzHelper" aria-label="Open AI assistant">
 <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8V5M3 15v5m26-5v5"/><circle cx="16" cy="3.5" r="1.1"/><rect x="6" y="8" width="20" height="18" rx="6"/><path d="M12 15v2m8-2v2m-7 4q3 2 6 0"/></svg></button>
 <div id="vzHelper" role="dialog" aria-label="Vibezen AI assistant" data-lenis-prevent hidden>
 <div class="vzCap"><div class="vzCapBrand"><span class="vzCapAvatar"><img src="${document.documentElement.dataset.botImage || '/assets/vibezen-logo.svg?v=2'}" alt=""><i></i></span><div><strong>Vibezen AI</strong><small>Ask anything</small></div></div><div class="vzCapBtns"><button type="button" class="vzClose" aria-label="Minimize chatbot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div></div>
 <div class="vzPull" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg><span>Pull down to refresh</span></div>
 <div class="vzMessages" role="log" aria-label="Conversation" aria-live="polite" data-lenis-prevent></div>
 <div class="vzChoices"></div>
 <form class="vzChatForm"><input type="text" class="vzChatInput" placeholder="Ask about our services, pricing..." maxlength="1500" autocomplete="off" aria-label="Type your message"><button type="submit" class="vzChatSend" aria-label="Send message"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z"/></svg></button></form>
 <a class="vzHuman" href="${safeWa}" target="_blank" rel="noopener noreferrer">Talk to our team on WhatsApp</a></div>`
 if(!wa)dock.querySelectorAll('.vzGreen,.vzHuman').forEach(a=>a.hidden=true)
 document.body.append(dock)
 const get=s=>dock.querySelector(s)
 const toggle=get('.vzRobot'),panel=get('#vzHelper'),close=get('.vzClose'),pullBar=get('.vzPull'),pullText=pullBar.querySelector('span'),log=get('.vzMessages'),choices=get('.vzChoices'),form=get('.vzChatForm'),input=get('.vzChatInput'),sendBtn=get('.vzChatSend')
 const assistant=JSON.parse(document.querySelector('meta[name="vz-assistant"]')?.content||'{}')
 if(assistant.mode==='off'){toggle.remove();panel.remove();return}
 if(assistant.name){
  get('.vzCapBrand strong').textContent=assistant.name
  panel.setAttribute('aria-label',assistant.name)
 }
 const starters=(assistant.starters||'').split(/\r?\n/).map(s=>s.trim()).filter(Boolean).slice(0,8)

 let conversationId=null
 try{conversationId=sessionStorage.getItem('vz_chat_conv')||null}catch{}
 let busy=false

 function escHtml(s){
  return String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]))
 }

 function formatReply(text){
  const lines=String(text||'').replace(/\r\n?/g,'\n').split('\n')
  const out=[]
  let inList=false
  const inline=s=>escHtml(s).replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>').replace(/\*([^*\n]+?)\*/g,'<em>$1</em>')
  for(const raw of lines){
   const line=raw.trim()
   const bullet=line.match(/^[-*•]\s+(.*)$/)
   if(bullet){
    if(!inList){out.push('<ul>');inList=true}
    out.push('<li>'+inline(bullet[1])+'</li>')
   }else{
    if(inList){out.push('</ul>');inList=false}
    if(line)out.push('<p>'+inline(line)+'</p>')
   }
  }
  if(inList)out.push('</ul>')
  return out.join('')
 }

 function say(message,user=false){
  const bubble=document.createElement('div')
  if(user){
   bubble.textContent=message
   bubble.className='vzSent'
  }else{
   bubble.innerHTML=formatReply(message)
  }
  log.append(bubble)
  if(user)log.scrollTop=log.scrollHeight
  return bubble
 }

 function showTyping(){
  const t=document.createElement('div')
  t.className='vzTyping'
  t.innerHTML='<span></span><span></span><span></span>'
  log.append(t)
  log.scrollTop=log.scrollHeight
  return t
 }

 function renderStarters(){
  choices.innerHTML=''
  choices.hidden=false
  starters.forEach(q=>{
   const btn=document.createElement('button')
   btn.type='button';btn.textContent=q
   btn.onclick=()=>ask(q)
   choices.append(btn)
  })
 }

 async function ask(question){
  const q=question.trim()
  if(!q||busy)return
  busy=true
  input.value=''
  input.disabled=true
  sendBtn.disabled=true
  choices.hidden=true
  say(q,true)
  const typing=showTyping()
  try{
   const csrf=document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')||''
   const res=await fetch('/api/chat',{
    method:'POST',
    headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
    body:JSON.stringify({question:q,conversation_id:conversationId})
   })
   const data=await res.json().catch(()=>({}))
   typing.remove()
   if(!res.ok){
    say(data.error||'Sorry, I could not answer right now. Please try again or reach us on WhatsApp.')
   }else{
    if(data.conversation_id){
     conversationId=data.conversation_id
     try{sessionStorage.setItem('vz_chat_conv',conversationId)}catch{}
    }
    say(data.response||'Thanks for your message!')
   }
  }catch{
   typing.remove()
   say('Network error. Please try again or contact our team on WhatsApp.')
  }finally{
   busy=false
   input.disabled=false
   sendBtn.disabled=false
   input.focus()
  }
 }

 function resetChat(){
  conversationId=null
  try{sessionStorage.removeItem('vz_chat_conv')}catch{}
  log.innerHTML=''
  say(assistant.welcome||'Namaste! How can we help?')
  renderStarters()
 }

 form.addEventListener('submit',e=>{e.preventDefault();ask(input.value)})
 resetChat()

 // Pull-to-refresh (touch + mouse drag down at top of chat)
 let pullStartY=null,pullDist=0,pullActive=false,pullTimer=null
 const PULL_TRIGGER=46,PULL_MAX=70
 function startPull(y){
  if(busy||log.scrollTop>0)return
  pullStartY=y;pullDist=0;pullActive=false
  clearTimeout(pullTimer)
  pullBar.classList.remove('done','snap')
 }
 function movePull(y,e){
  if(pullStartY===null)return
  const dy=y-pullStartY
  if(dy<=4||log.scrollTop>0){
   if(pullActive){pullDist=0;pullBar.style.height='0px';pullBar.classList.remove('ready')}
   return
  }
  pullActive=true
  if(e&&e.cancelable)e.preventDefault()
  pullDist=Math.min(PULL_MAX,dy*0.52)
  pullBar.style.height=pullDist+'px'
  const ready=pullDist>=PULL_TRIGGER
  pullBar.classList.toggle('ready',ready)
  pullText.textContent=ready?'Release to refresh chat':'Pull down to refresh'
 }
 function endPull(){
  if(pullStartY===null)return
  pullStartY=null
  if(!pullActive){pullDist=0;return}
  pullActive=false
  pullBar.classList.add('snap')
  if(pullDist>=PULL_TRIGGER&&!busy){
   resetChat()
   pullBar.classList.remove('ready')
   pullBar.classList.add('done')
   pullText.textContent='Chat refreshed'
   pullBar.style.height='36px'
   pullTimer=setTimeout(()=>{
    pullBar.style.height='0px'
    setTimeout(()=>pullBar.classList.remove('done','snap'),220)
   },550)
  }else{
   pullBar.classList.remove('ready')
   pullBar.style.height='0px'
  }
  pullDist=0
 }
 log.addEventListener('touchstart',e=>{if(e.touches.length===1)startPull(e.touches[0].clientY)},{passive:true})
 log.addEventListener('touchmove',e=>{if(e.touches.length===1)movePull(e.touches[0].clientY,e)},{passive:false})
 log.addEventListener('touchend',endPull)
 log.addEventListener('touchcancel',endPull)
 log.addEventListener('mousedown',e=>{if(e.button===0&&!e.target.closest('a,button'))startPull(e.clientY)})
 window.addEventListener('mousemove',e=>{if(pullStartY!==null)movePull(e.clientY,e)})
 window.addEventListener('mouseup',endPull)

 function open(on){
  panel.hidden=!on
  get('.vzGreen').hidden=on
  toggle.setAttribute('aria-expanded',String(on))
  toggle.setAttribute('aria-label',on?'Hide AI assistant':'Open AI assistant')
  if(on){input.focus({preventScroll:true});log.scrollTop=log.scrollHeight}
  else toggle.focus({preventScroll:true})
 }
 toggle.onclick=()=>open(panel.hidden)
 close.onclick=()=>open(false)
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)open(false)})
 document.addEventListener('pointerdown',e=>{if(!panel.hidden&&!dock.contains(e.target))open(false)})
})()

;(()=>{
 const footer=document.querySelector('footer.vz-footer')
 if(!footer||footer.querySelector('.vz-footer-snow'))return
 const reduced=()=>window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches
 const isDark=()=>document.documentElement.hasAttribute('data-dark-style')

 const canvas=document.createElement('canvas')
 canvas.className='vz-footer-snow'
 canvas.setAttribute('aria-hidden','true')
 footer.insertBefore(canvas,footer.firstChild)

 const ctx=canvas.getContext('2d',{alpha:true})
 if(!ctx)return

 let w=1,h=1,dpr=1,inView=false,rafId=0,lastMs=0
 const flakes=[],wisps=[]

 function seed(){
  flakes.length=0
  wisps.length=0
  const count=Math.max(95,Math.min(180,Math.round(w/9)))
  for(let i=0;i<count;i++){
   const depth=0.35+Math.random()*0.65
   flakes.push({
    x:Math.random()*w,
    y:Math.random()*h,
    r:(1.0+Math.random()*2.3)*depth,
    vx:(2.0+Math.random()*3.6)*depth,
    vy:(-0.35+Math.random()*0.8)*depth,
    phase:Math.random()*Math.PI*2,
    amp:0.25+Math.random()*0.6,
    alpha:(0.4+Math.random()*0.55)*depth
   })
  }
  for(let i=0;i<9;i++){
   wisps.push({
    x:Math.random()*w,
    y:h*(0.18+Math.random()*0.72),
    len:120+Math.random()*180,
    vx:3.0+Math.random()*2.6,
    phase:Math.random()*Math.PI*2,
    alpha:0.1+Math.random()*0.11
   })
  }
 }

 function resize(){
  const rect=canvas.getBoundingClientRect()
  w=Math.max(1,Math.round(rect.width))
  h=Math.max(1,Math.round(rect.height))
  dpr=Math.min(window.devicePixelRatio||1,1.5)
  canvas.width=Math.round(w*dpr)
  canvas.height=Math.round(h*dpr)
  seed()
 }

 function draw(now){
  ctx.setTransform(dpr,0,0,dpr,0,0)
  ctx.clearRect(0,0,w,h)
  const t=now*0.001
  const gust=1+0.28*Math.sin(t*0.95)+0.14*Math.cos(t*2.1)

  // Soft wispy windblown snow streaks gliding left -> right
  ctx.lineCap='round'
  for(let i=0;i<wisps.length;i++){
   const wp=wisps[i]
   wp.x+=wp.vx*gust
   if(wp.x-wp.len>w+20){
    wp.x=-wp.len-Math.random()*120
    wp.y=h*(0.22+Math.random()*0.64)
   }
   const waveY=Math.sin(t*1.6+wp.phase)*6
   const g=ctx.createLinearGradient(wp.x-wp.len,wp.y,wp.x,wp.y+waveY)
   g.addColorStop(0,'rgba(255,255,255,0)')
   g.addColorStop(0.55,`rgba(255,255,255,${wp.alpha})`)
   g.addColorStop(1,'rgba(255,255,255,0)')
   ctx.strokeStyle=g
   ctx.lineWidth=1.8
   ctx.beginPath()
   ctx.moveTo(wp.x-wp.len,wp.y)
   ctx.quadraticCurveTo(wp.x-wp.len*0.45,wp.y-5+waveY*0.5,wp.x,wp.y+waveY)
   ctx.stroke()
  }

  // Windblown snow particles sweeping left -> right across the peaks
  for(let i=0;i<flakes.length;i++){
   const f=flakes[i]
   f.x+=f.vx*gust
   f.y+=f.vy+Math.sin(t*2.2+f.phase)*f.amp
   if(f.x>w+10){f.x=-8-Math.random()*30;f.y=Math.random()*h}
   if(f.y<-10)f.y=h+8
   else if(f.y>h+10)f.y=-8

   // Tiny motion-streaked snow grain
   ctx.fillStyle=`rgba(255,255,255,${f.alpha})`
   ctx.beginPath()
   ctx.ellipse(f.x,f.y,f.r*1.55,f.r*0.85,-0.12,0,Math.PI*2)
   ctx.fill()
  }
 }

 function frame(now){
  rafId=0
  if(!inView||document.hidden||isDark()||reduced())return
  if(now-lastMs>=32){lastMs=now;draw(now)}
  rafId=requestAnimationFrame(frame)
 }

 function sync(){
  if(!inView||document.hidden||isDark()||reduced()){
   if(rafId){cancelAnimationFrame(rafId);rafId=0}
   return
  }
  if(!rafId){resize();rafId=requestAnimationFrame(frame)}
 }

 if('IntersectionObserver' in window){
  new IntersectionObserver(entries=>{
   inView=entries[0]?.isIntersecting!==false
   sync()
  },{threshold:0.01}).observe(footer)
 }else{inView=true}

 window.addEventListener('resize',()=>{if(inView&&!isDark())resize()},{passive:true})
 document.addEventListener('visibilitychange',sync)
 new MutationObserver(sync).observe(document.documentElement,{attributes:true,attributeFilter:['data-dark-style']})
 sync()
})()

;(()=>{
 const wm=document.querySelector('.vz-footer .type-wordmark')
 if(!wm||!('IntersectionObserver' in window))return
 if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)return
 let armed=true,timer=0
 new IntersectionObserver(entries=>{
  const visible=!!entries[0]?.isIntersecting
  if(visible&&armed){
   armed=false
   clearTimeout(timer)
   wm.classList.add('is-wave')
   timer=setTimeout(()=>wm.classList.remove('is-wave'),950)
  }else if(!visible){
   armed=true
   clearTimeout(timer)
   wm.classList.remove('is-wave')
  }
 },{threshold:0.35}).observe(wm)
})()
