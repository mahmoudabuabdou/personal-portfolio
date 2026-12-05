(() => {
 const reduce=matchMedia('(prefers-reduced-motion: reduce)');
 if(reduce.matches)return;
 const progress=document.querySelector('.scroll-progress i');let pending=false;
 const update=()=>{const max=document.documentElement.scrollHeight-innerHeight;if(progress)progress.style.transform=`scaleX(${max>0?Math.min(1,Math.max(0,scrollY/max)):0})`;pending=false;};
 addEventListener('scroll',()=>{if(!pending){pending=true;requestAnimationFrame(update)}},{passive:true});addEventListener('resize',update,{passive:true});update();
 document.querySelectorAll('.service-grid,.projects-grid,.skills-grid,.about-bento').forEach(grid=>[...grid.children].forEach((el,i)=>el.style.setProperty('--delay',`${Math.min(i,4)*75}ms`)));
 if(!matchMedia('(hover:hover) and (pointer:fine)').matches)return;
 const hero=document.querySelector('.hero'), frame=document.querySelector('.portrait-frame');
 if(hero)hero.addEventListener('pointermove',e=>{const r=hero.getBoundingClientRect();hero.style.setProperty('--mx',`${(e.clientX-r.left)/r.width*100}%`);hero.style.setProperty('--my',`${(e.clientY-r.top)/r.height*100}%`);},{passive:true});
 if(frame){frame.addEventListener('pointermove',e=>{if(reduce.matches)return;const r=frame.getBoundingClientRect();const x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;frame.style.transform=`perspective(900px) rotateX(${-y*9}deg) rotateY(${x*9}deg)`;});frame.addEventListener('pointerleave',()=>frame.style.transform='');}
 document.querySelectorAll('.service-card,.mini-card,.skill-group,.project-card').forEach(card=>card.addEventListener('pointermove',e=>{const r=card.getBoundingClientRect();card.style.setProperty('--cx',`${e.clientX-r.left}px`);card.style.setProperty('--cy',`${e.clientY-r.top}px`);},{passive:true}));
})();
