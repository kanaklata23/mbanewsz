document.addEventListener('DOMContentLoaded',()=>{
 const nav=document.querySelector('#links'); if(!nav)return;
 const desktop=matchMedia('(min-width:992px) and (hover:hover) and (pointer:fine)');
 const sub=nav.querySelector('.submenu'), btn=sub.querySelector('.submenu-toggle'), panel=sub.querySelector('.submenu-panel');
 const setSub=open=>{panel.classList.toggle('show',open);btn.setAttribute('aria-expanded',String(open));};
 btn.addEventListener('click',e=>{e.stopPropagation();setSub(!panel.classList.contains('show'));});
 sub.addEventListener('mouseenter',()=>{if(desktop.matches)setSub(true);});
 sub.addEventListener('mouseleave',()=>{if(desktop.matches&&!sub.contains(document.activeElement))setSub(false);});
 sub.addEventListener('keydown',e=>{if(e.key==='Escape'&&panel.classList.contains('show')){e.stopPropagation();setSub(false);btn.focus();}});
 nav.querySelectorAll('.nav-item.dropdown').forEach(item=>{
 const toggle=item.querySelector('.navdrop'); if(!window.bootstrap)return;
 const drop=bootstrap.Dropdown.getOrCreateInstance(toggle);
 toggle.addEventListener('show.bs.dropdown',()=>{nav.querySelectorAll('.navdrop').forEach(other=>{if(other!==toggle)bootstrap.Dropdown.getInstance(other)?.hide();});});
 item.addEventListener('mouseenter',()=>{if(desktop.matches)drop.show();});
 item.addEventListener('mouseleave',()=>{if(desktop.matches)drop.hide();});
 toggle.addEventListener('hidden.bs.dropdown',()=>{if(item.contains(sub))setSub(false);});
 });
 document.querySelector('#nav')?.addEventListener('hide.bs.collapse',()=>{nav.querySelectorAll('.navdrop').forEach(t=>window.bootstrap?.Dropdown.getInstance(t)?.hide());setSub(false);});
});