(() => {
 const form=document.getElementById('contact-form'), status=document.getElementById('contact-status');
 if(!form || !status || !window.fetch) return;
 const button=form.querySelector('button[type=submit]'), original=button.innerHTML;
 form.addEventListener('submit',async event=>{
   event.preventDefault(); if(button.disabled)return;
   button.disabled=true;button.textContent=button.dataset.sending;form.setAttribute('aria-busy','true');
   status.hidden=true;
   try{
     const res=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'},credentials:'same-origin'});
     const data=await res.json();status.textContent=data.message;status.className='form-status '+(data.ok&&res.ok?'success':'error');
     if(data.ok&&res.ok)form.reset();
   }catch(_){status.className='form-status error';status.textContent=document.documentElement.lang==='ar'?'\u062a\u0639\u0630\u0631 \u0627\u0644\u0625\u0631\u0633\u0627\u0644. \u062d\u0627\u0648\u0644 \u0645\u062c\u062f\u062f\u0627\u064b.':'Could not send. Please try again.';}
   finally{status.hidden=false;button.disabled=false;button.innerHTML=original;form.removeAttribute('aria-busy');}
 });
})();
