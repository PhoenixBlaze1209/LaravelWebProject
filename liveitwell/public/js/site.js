document.addEventListener('DOMContentLoaded', function(){
  const btn = document.getElementById('mobile-open');
  if(btn){
    btn.addEventListener('click', ()=>{
      let nav = document.querySelector('nav');
      if(nav) nav.classList.toggle('hidden');
    });
  }

  // button hover animation
  document.querySelectorAll('button').forEach(b=>{
    b.addEventListener('mouseenter', ()=> b.classList.add('scale-105'));
    b.addEventListener('mouseleave', ()=> b.classList.remove('scale-105'));
  });
});