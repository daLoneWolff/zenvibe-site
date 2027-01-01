;(()=>{
 const one=s=>document.querySelector(s)
 const trial=one('#trial'),ask=one('#askBot'),status=one('#botStatus')
 const token=one('.desk input[name="_token"]').value
 async function api(path,body,method='POST'){
  const res=await fetch(path,{method,body,headers:{'X-CSRF-TOKEN':token,Accept:'application/json'}})
  const data=await res.json().catch(()=>({}))
  if(!res.ok||(!data.response&&!data.message))throw Error(data.error||data.message||'Request failed. Check your login and file limits.')
  return data
 }
 function line(text,visitor=false){
  const div=document.createElement('div')
  div.textContent=text
  if(visitor)div.className='visitor'
  trial.append(div);trial.scrollTop=trial.scrollHeight
 }
 let uuid=''
 ask.onsubmit=async e=>{
  e.preventDefault()
  const btn=ask.querySelector('button'),body=new FormData(ask)
  if(btn.disabled||!body.get('question').trim())return
  if(uuid)body.set('conversation_id',uuid)
  line(body.get('question'),true);btn.disabled=true;ask.reset()
  try{
   const data=await api('/api/chat',body)
   uuid=data.conversation_id;line(data.response)
  }catch(err){line(err.message)}
  finally{btn.disabled=false}
 }
 document.querySelectorAll('.tryQuestion').forEach(b=>b.onclick=()=>{ask.elements.question.value=b.textContent;ask.requestSubmit()})
})()
