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
 <button type="button" class="vzFloat vzRobot" aria-expanded="false" aria-controls="vzHelper" aria-label="Open chatbot">
 <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8V5M3 15v5m26-5v5"/><circle cx="16" cy="3.5" r="1.1"/><rect x="6" y="8" width="20" height="18" rx="6"/><path d="M12 15v2m8-2v2m-7 4q3 2 6 0"/></svg></button>
 <div id="vzHelper" role="dialog" aria-label="Vibezen assistant" hidden>
 <div class="vzCap"><div>Vibezen assistant<small>Automated quick replies</small></div><button type="button" aria-label="Close chatbot">×</button></div>
 <div class="vzMessages" role="log" aria-label="Conversation"></div>
 <div class="vzChoices"></div>
 <a class="vzHuman" href="${wa}" target="_blank" rel="noopener noreferrer">Talk to our team on WhatsApp ↗</a></div>`
 document.body.append(dock)
 const get=s=>dock.querySelector(s),toggle=get('.vzRobot'),panel=get('#vzHelper'),close=get('.vzCap button'),log=get('.vzMessages')
 const replies=[
 ['Services','We design websites and apps, build custom software, and offer hosting, branding and digital marketing.','Browse services','/services/'],
 ['Pricing','Sample monthly prices are NPR 4,999 for construction management, NPR 999 for billing and NPR 2,999 for AI. Ask our team for a confirmed quote.','Compare solutions','/our-solutions/'],
 ['Request a demo','Choose a solution to open its demo request form. Send the prepared email to arrange a time.'],
 ['Contact','Our team is based in Kalanki, Kathmandu. Call +977 9746230853 or email info@vibezentechnology.com.','Contact us','/contact-us/']]
 function say(message,user=false){
 const bubble=document.createElement('div')
 bubble.textContent=message
 if(user)bubble.className='vzSent'
 log.append(bubble)
 return bubble
 }
 function link(bubble,label,url){
 const a=document.createElement('a');a.textContent=label+' →';a.href=url;bubble.append(a)
 }
 say('Namaste! How can I help you today?')
 replies.forEach(([label,answer,action,url],i)=>{
 const btn=document.createElement('button')
 btn.type='button';btn.textContent=label
 btn.onclick=()=>{
 say(label,true)
 const bubble=say(answer)
 if(i===2)['construction-management','billing','ai'].forEach((slug,j)=>link(bubble,['Construction','Billing','AI assistant'][j],'/our-solutions/'+slug+'/#request'))
 else link(bubble,action,url)
 log.scrollTop=log.scrollHeight
 }
 get('.vzChoices').append(btn)
 })
 function open(on){
 panel.hidden=!on
 get('.vzGreen').hidden=on
 toggle.setAttribute('aria-expanded',String(on))
 toggle.setAttribute('aria-label',on?'Hide chatbot':'Open chatbot')
 if(on){close.focus({preventScroll:true});log.scrollTop=log.scrollHeight}
 else toggle.focus({preventScroll:true})
 }
 toggle.onclick=()=>open(panel.hidden)
 close.onclick=()=>open(false)
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!panel.hidden)open(false)})
 document.addEventListener('pointerdown',e=>{if(!panel.hidden&&!dock.contains(e.target))open(false)})
})()
