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
 const wa='https://wa.me/9779746230853'
 const dock=document.createElement('div')
 dock.className='vzDock'
 dock.innerHTML=`<a class="vzFloat vzGreen" href="${wa}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><i></i></a>
 <button type="button" class="vzFloat vzRobot" aria-expanded="false" aria-controls="vzHelper" aria-label="Open AI assistant">
 <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8V5M3 15v5m26-5v5"/><circle cx="16" cy="3.5" r="1.1"/><rect x="6" y="8" width="20" height="18" rx="6"/><path d="M12 15v2m8-2v2m-7 4q3 2 6 0"/></svg></button>
 <div id="vzHelper" role="dialog" aria-label="Vibezen AI assistant" data-lenis-prevent hidden>
 <div class="vzCap"><div class="vzCapBrand"><span class="vzCapAvatar"><img src="/assets/vibezen-logo.svg?v=2" alt=""><i></i></span><div><strong>Vibezen AI</strong><small>Ask anything</small></div></div><div class="vzCapBtns"><button type="button" class="vzClose" aria-label="Minimize chatbot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div></div>
 <div class="vzPull" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg><span>Pull down to refresh</span></div>
 <div class="vzMessages" role="log" aria-label="Conversation" aria-live="polite" data-lenis-prevent></div>
 <div class="vzChoices"></div>
 <form class="vzChatForm"><input type="text" class="vzChatInput" placeholder="Ask about our services, pricing..." maxlength="1500" autocomplete="off" aria-label="Type your message"><button type="submit" class="vzChatSend" aria-label="Send message"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z"/></svg></button></form>
 <a class="vzHuman" href="${wa}" target="_blank" rel="noopener noreferrer">Talk to our team on WhatsApp</a></div>`
 document.body.append(dock)
 const get=s=>dock.querySelector(s)
 const toggle=get('.vzRobot'),panel=get('#vzHelper'),close=get('.vzClose'),pullBar=get('.vzPull'),pullText=pullBar.querySelector('span'),log=get('.vzMessages'),choices=get('.vzChoices'),form=get('.vzChatForm'),input=get('.vzChatInput'),sendBtn=get('.vzChatSend')
 const starters=['What services do you offer?','Tell me about software pricing','How do I request a demo?','Where is Vibezen located?']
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
  say("Namaste! I'm the Vibezen AI assistant. Ask me anything about our services, software solutions, hosting, or starting a project.")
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
