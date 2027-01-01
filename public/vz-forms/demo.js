(()=>{
const field=document.querySelector('.demo24 select'),buttons=document.querySelectorAll('.pickDemo');
function sync(){buttons.forEach(btn=>btn.setAttribute('aria-pressed',String(btn.dataset.topic===field.value)))}
field.addEventListener('change',sync);
buttons.forEach(btn=>btn.addEventListener('click',()=>{field.value=btn.dataset.topic;field.dispatchEvent(new Event('change',{bubbles:true}))}));
sync();
})();