;(()=>{
 const reduced=matchMedia('(prefers-reduced-motion: reduce)')
 const all=(s,parent=document)=>[...parent.querySelectorAll(s)]
 const easing='cubic-bezier(.2,.74,.23,1)'
 const playing=new Set()
 function reveal(el,delay=0,offset=20){
  if(reduced.matches||!el.animate)return
  const effect=el.animate([{opacity:0,transform:'translateY('+offset+'px)'},{opacity:1,transform:'translateY(0)'}],{duration:650,delay,easing,fill:'backwards'})
  playing.add(effect)
  effect.onfinish=()=>playing.delete(effect)
 }
 reduced.addEventListener('change',()=>{if(reduced.matches){playing.forEach(e=>e.finish());playing.clear()}})
 all('.stack').forEach(stack=>{
  const btn=stack.querySelector('.stoptape')
  btn.onclick=()=>{
   const paused=stack.classList.toggle('paused')
   btn.setAttribute('aria-label',(paused?'Resume':'Pause')+' logo animation')
   btn.querySelector('span').textContent=paused?'Resume':'Pause'
  }
  if('IntersectionObserver' in window)new IntersectionObserver(([e])=>stack.classList.toggle('asleep',!e.isIntersecting)).observe(stack)
 })
 const work=document.querySelector('.selection .grid')
 all('.worktabs button').forEach((btn,i,buttons)=>btn.onclick=()=>{
  buttons.forEach(b=>b.setAttribute('aria-pressed',b===btn))
  work.classList.toggle('filtered',i!==0)
  all('.case',work).forEach((c,j)=>{c.hidden=i!==0&&j!==i-1;if(!c.hidden)reveal(c,i?0:j*75,12)})
 })
 all('.industry button').forEach((btn,i)=>btn.addEventListener('click',()=>reveal(all('.panel')[i],0,10)))
 all('main details').forEach(d=>d.addEventListener('toggle',()=>{if(d.open&&d.querySelector('p'))reveal(d.querySelector('p'),0,7)}))
 if(!('IntersectionObserver' in window))return
 const view=new IntersectionObserver(entries=>entries.forEach(({target:el,isIntersecting})=>{
  if(!isIntersecting)return
  view.unobserve(el)
  if(reduced.matches)return
  if(el.hasAttribute('data-count')){
   const finish=Number(el.dataset.count),start=performance.now()
   const step=t=>{
    const p=reduced.matches?1:Math.min(1,(t-start)/1000)
    el.textContent=Math.round(finish*(1-(1-p)**2))
    if(p<1)requestAnimationFrame(step)
   }
   requestAnimationFrame(step)
  }else{
   const delay=Math.min(3,[...el.parentElement.children].indexOf(el))*80
   reveal(el,delay)
  }
 }),{rootMargin:'0px 0px -3% 0px'})
 all('.readStory,.specItem,[data-count],main .heading,.grid>.tile,.grid>.offer,.selection .case,.newsitem,.homefaq details,.values .box,.postgrid>.postcard,.foliogrid>.folio,.newshead').forEach(el=>view.observe(el))
})()

;(()=>{
 const code=document.querySelector('.vzCode')
 if(!document.querySelector('.vzSlide'))return
 const many=s=>[...document.querySelectorAll(s)]
 const reduced=matchMedia('(prefers-reduced-motion: reduce)')
 function enter(el,delay=0){
 if(!reduced.matches)el.animate([{opacity:0,transform:'translateY(22px)'},{opacity:1,transform:'none'}],{duration:610,delay,easing:'cubic-bezier(.22,1,.36,1)',fill:'backwards'})
 }
 many('.vzCode span').forEach((line,i)=>line.style.setProperty('--i',i))
 const scenes=many('.vzScene'),steps=many('.vzSteps button'),slides=many('.vzSlide')
 function display(list,i){
 list.forEach((node,j)=>node.hidden=i!==j)
 enter(list[i])
 list[i].querySelectorAll('.vzArt div>div>*,blockquote,strong').forEach((n,j)=>enter(n,120+j*105))
 }
 steps.forEach((btn,i)=>btn.onclick=()=>{
 steps.forEach(b=>b.setAttribute('aria-pressed',String(btn===b)))
 display(scenes,i)
 })
 let index=0
 many('.vzHead button').forEach((b,i)=>b.onclick=()=>{
 index=(index+slides.length+(i?1:-1))%slides.length
 display(slides,index)
 })
 const observer=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{
 if(!isIntersecting)return
 observer.unobserve(target)
 if(target===code)code.classList.add('on')
 else enter(target)
 }),{threshold:.12})
 many('.vzIntro>div,.teamVista,#approach>div,.vzSlide,.dispatch>a').forEach(n=>observer.observe(n))
})()

;(()=>{
 const wall=document.querySelector('.logoWall')
 if(!wall||matchMedia('(prefers-reduced-motion: reduce)').matches)return
 const obs=new IntersectionObserver(entries=>{
 if(!entries[0].isIntersecting)return
 obs.disconnect()
 Array.from(wall.children).forEach((card,i)=>card.animate([{opacity:0,transform:'translateY(18px)'},{opacity:1,transform:'none'}],{duration:480,delay:i*47,easing:'ease-out',fill:'backwards'}))
 })
 obs.observe(wall)
})()

;(()=>{
 const path=document.querySelector('.journey')
 if(!path)return
 const io=new IntersectionObserver(([e])=>{
 if(e.isIntersecting){path.classList.add('draw');io.disconnect()}
 })
 io.observe(path)
})()

