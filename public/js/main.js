const getJSON=u=>fetch(u).then(r=>r.json())
const q=s=>document.querySelector(s)
const qAll=s=>document.querySelectorAll(s)
const renderBanner=async()=>{
  try{const d=await getJSON('/api/banner.php');const el=q('#bannerText');if(el)el.textContent=d.text||'BOZ STAR'}catch(e){}
}
const renderGallery=async()=>{
  const grid=q('#galleryGrid');if(!grid)return
  try{const items=await getJSON('/api/gallery.php');grid.innerHTML='';items.forEach(i=>{const f=document.createElement('figure');f.className='tile';const img=document.createElement('img');img.src=i.url;img.alt=i.caption||'';const cap=document.createElement('figcaption');cap.textContent=i.caption||'';f.appendChild(img);f.appendChild(cap);grid.appendChild(f)})}catch(e){}
}
const renderContacts=async()=>{
  const list=q('#contactsList');if(!list)return
  try{const items=await getJSON('/api/contacts.php');list.innerHTML='';items.forEach(i=>{const li=document.createElement('div');li.className='contact-item';const b=document.createElement('span');b.className='badge';b.textContent=i.type==='whatsapp'?'W':'T';const a=document.createElement('a');a.href=i.type==='whatsapp'?`https://wa.me/${i.value}`:`tel:${i.value}`;a.textContent=i.value;li.appendChild(b);li.appendChild(a);list.appendChild(li)})}catch(e){}
}
document.addEventListener('DOMContentLoaded',()=>{renderBanner();renderGallery();renderContacts()})
