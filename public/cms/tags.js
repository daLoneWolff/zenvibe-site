;(()=>{
 const field=document.getElementById('postTags'),items=document.querySelectorAll('#suggestTags button')
 function values(){return field.value.split(',').map(s=>s.trim()).filter(Boolean)}
 function update(){
  const keys=values().map(s=>s.toLowerCase())
  items.forEach(b=>b.setAttribute('aria-pressed',keys.includes(b.dataset.name.toLowerCase())))
 }
 items.forEach(b=>b.onclick=()=>{
  const name=b.dataset.name,all=values(),rest=all.filter(s=>s.toLowerCase()!==name.toLowerCase())
  if(rest.length===all.length)rest.push(name)
  field.value=rest.join(', ');update()
 })
 field.addEventListener('input',update);update()
})()
