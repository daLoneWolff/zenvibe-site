;(()=>{
 const root=document.querySelector('.sv')
 if(!root)return
 const $=s=>root.querySelector(s),all=s=>[...root.querySelectorAll(s)]
 const reduce=matchMedia('(prefers-reduced-motion: reduce)')
 function enter(node,delay=0){
  if(!reduce.matches&&node.animate)node.animate([{opacity:0,transform:'translateY(15px)'},{opacity:1,transform:'translateY(0)'}],{duration:530,delay,easing:'cubic-bezier(.19,.76,.29,1)',fill:'backwards'})
 }
 function tabs(id,update){
  const buttons=all('#'+id+' button')
  if(!buttons.length)return
  buttons.forEach((button,i)=>button.onclick=()=>{
   buttons.forEach(b=>b.setAttribute('aria-pressed',b===button))
   update(i)
  })
  update(0)
 }
 tabs('period',i=>{
  all('.plan').forEach((plan,j)=>{
   const price=plan.querySelector('[data-rate]'),link=plan.querySelector('a')
   price.textContent='NPR '+(Number(price.dataset.rate)*(i?12:1)).toLocaleString('en-IN')
   plan.querySelector('.term').textContent=i?'/ year':'/ month'
   link.href='/contact-us/?topic=hosting-'+j+'-'+(i?'yearly':'monthly')+'#enquiry'
   enter(price)
  })
 })
 tabs('sitepicker',i=>all('.browserdemo').forEach((box,n)=>{box.hidden=i!==n;if(i===n)enter(box)}))
 tabs('departure',i=>$('output').textContent='Selected · '+['9 am','1 pm','4 pm'][i])
 tabs('format',i=>{$('.socialpic').classList.toggle('portrait',i===1);enter($('.socialpic'))})
 tabs('palette',i=>{$('.brandlab').style.background=['#8c3824','#135744','#383288'][i];enter($('.brandlab strong'))})
 tabs('prototype',i=>{$('output').textContent=i?'Share your URL and one thing you want to improve.':'Choose the pages for your first launch.';enter($('output'))})
 tabs('workflow',i=>{
  $('#workflowSteps').replaceChildren(...[['Capture enquiry','Assign owner','Send quote','Record sale'],['Request stock','Approve order','Receive goods','Update balance'],['Create workspace','Invite team','Choose plan','Manage billing']][i].map((name,j)=>{
   let step=document.createElement('div');step.textContent=name;enter(step,j*90);return step
  }))
 })
 tabs('goals',i=>{
  const [goal,measure]=[['Connect a search ad to a dedicated landing page and a short form.','Qualified enquiries and cost per lead'],['Test catalogue creatives against high-intent shopping searches.','Completed orders and cost per purchase'],['Review local listings, service pages and location targeting.','Calls, direction requests and local enquiries']][i]
  $('.goalcopy').innerHTML='<p>'+goal+'</p><strong>Measure</strong> '+measure
  enter($('.goalcopy'))
 })
 if($('#headline'))$('#headline').oninput=e=>$('output').textContent=e.target.value.trim()||'Your headline'
 if($('#advance')){
  let stage=0
  $('#advance').onclick=()=>{
   stage=(stage+1)%3
   $('.track').style.setProperty('--progress',stage*50+'%')
   all('.track b').forEach((el,j)=>el.classList.toggle('done',j<=stage))
   $('.flowbox output').textContent=['A supervisor requests 20 bags of cement.','The manager approves the quantity and cost.','Purchasing sends the order to the supplier.'][stage]
   $('#advance').textContent=['Approve request','Place order','Restart example'][stage]
   enter($('.flowbox output'))
  }
 }
 if($('#money')){
  const money=n=>'NPR '+n.toLocaleString('en-IN')
  function update(){
   const total=+$('#money').value,percent=+$('#splitrange').value,share=total*percent/100
   $('#amount').textContent=money(total)
   $('#splitrange').setAttribute('aria-valuetext',percent+'% Google Ads')
   $('.allocation').style.setProperty('--share',percent+'%')
   $('.budget output').textContent='Google Ads '+percent+'% · '+money(share)+'\nMeta Ads '+(100-percent)+'% · '+money(total-share)
  }
  $('#money').oninput=$('#splitrange').oninput=update;update()
 }
 if('IntersectionObserver' in window){
  const io=new IntersectionObserver(changes=>changes.forEach(e=>{
   if(e.isIntersecting){enter(e.target,[...e.target.parentNode.children].indexOf(e.target)*85);io.unobserve(e.target)}
  }))
  all('.plan,.deliver,.svserver').forEach(n=>io.observe(n))
 }
})()
