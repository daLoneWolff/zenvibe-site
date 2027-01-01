;(()=>{
 const $=s=>document.querySelector(s),all=s=>[...document.querySelectorAll(s)]
 const plan=JSON.parse($('#sourcePlan').textContent),status=$('#botStatus'),progress=$('#trainingProgress'),stop=$('#stopJob')
 const notice=sessionStorage.getItem('trainNotice')
 if(notice){status.textContent=notice;sessionStorage.removeItem('trainNotice')}
 let busy=false,halt=false
 async function api(path,body,method='POST'){
  const res=await fetch('/admin/chatbot/'+path,{method,body,headers:{Accept:'application/json','X-CSRF-TOKEN':$('#trainToken').value}})
  const data=await res.json().catch(()=>({}))
  if(!res.ok||!data.message)throw Error(data.error||data.message||'Request failed. Check your login and PHP limits.')
  return data
 }
 async function work(run){
  if(busy)return
  busy=true;halt=false
  const buttons=all('.desk button:not(:disabled)').filter(b=>b!==stop)
  buttons.forEach(b=>b.disabled=true)
  status.textContent='Processing…'
  try{
   const msg=await run()
   sessionStorage.setItem('trainNotice',msg)
   location.assign('/admin/chatbot/documents?updated='+Date.now()+'#botStatus')
  }catch(err){
   status.textContent=err.message
   status.scrollIntoView({block:'center'})
   buttons.forEach(b=>b.disabled=false);busy=false;progress.hidden=true
  }
 }
 stop.onclick=()=>{halt=true;stop.textContent='Stopping…'}
 function batch(keys,title='',full=false){
  if(!keys.length||!confirm('Send '+keys.length+' source(s) to Gemini for indexing? This may use paid API quota.'))return
  work(async()=>{
   let done=0,chunks=0
   progress.hidden=false;progress.scrollIntoView({block:'center'})
   const bar=progress.querySelector('progress')
   bar.max=keys.length;bar.value=0
   for(const key of keys){
    if(halt)break
    $('#jobLabel').textContent=(done+1)+' / '+keys.length+' · '+plan[key][1]
    try{
     const data=await api('index',new URLSearchParams({source:key,title}))
     chunks+=data.chunks;bar.value=++done
    }catch(e){throw Error(done+' completed. Stopped at '+plan[key][1]+'. '+e.message)}
   }
   if(full&&!halt)await api('index',new URLSearchParams({source:'finish'}))
   return (halt?'Stopped. ':'')+done+' sources indexed · '+chunks+' chunks.'
  })
 }
 $('#indexAll').onclick=()=>batch(Object.keys(plan),'',true)
 $('[data-reindex]').onclick=()=>batch(Object.keys(plan).filter(k=>plan[k][0]==='cms'),'',true)
 all('[data-source]').forEach(b=>b.onclick=()=>batch([b.dataset.source]))
 $('#folderBot').onsubmit=e=>{e.preventDefault();const f=e.target.elements;batch([f.source.value],f.title.value)}
 $('#uploadBot').onsubmit=e=>{e.preventDefault();const data=new FormData(e.target);work(async()=> (await api('documents',data)).message)}
 all('[data-remove-doc]').forEach(b=>b.onclick=()=>{if(confirm('Remove this index and its chunks?'))work(async()=> (await api('documents/'+b.dataset.removeDoc,null,'DELETE')).message)})
 $('#findDoc').oninput=e=>all('#knowledge .studioItem').forEach(x=>x.hidden=!x.textContent.toLowerCase().includes(e.target.value.toLowerCase()))
})()
