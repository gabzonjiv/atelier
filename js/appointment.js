if(!sessionStorage.getItem('login'))window.location.href='login.html';
function updateTotal(){
  const sel=document.getElementById('service'),price=parseFloat(sel.options[sel.selectedIndex]?.dataset.price||0);
  document.getElementById('total-price').textContent=price>0?price.toFixed(2)+' ₽':'—';
  document.getElementById('btn-book').disabled=price<=0;
}
async function book(){
  const serviceId=document.getElementById('service').value,date=document.getElementById('date').value,time=document.getElementById('time').value,comment=document.getElementById('comment').value.trim();
  ['service','date','time','general'].forEach(f=>document.getElementById('err-'+f).textContent='');
  let ok=true;
  if(!serviceId){document.getElementById('err-service').textContent='Выберите услугу';ok=false;}
  if(!date){document.getElementById('err-date').textContent='Выберите дату';ok=false;}
  if(!time){document.getElementById('err-time').textContent='Выберите время';ok=false;}
  if(!ok)return;
  const today=new Date();today.setHours(0,0,0,0);
  if(new Date(date)<today){document.getElementById('err-date').textContent='Дата не может быть в прошлом';return;}
  const res=await fetch('php/appointment.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({service_id:parseInt(serviceId),date,time,comment})});
  const data=await res.json();
  if(data.success){alert('Запись оформлена!');window.location.href='myappointments.html';}
  else document.getElementById('err-general').textContent=data.error;
}
async function loadServices(){
  const res=await fetch('php/services.php'),services=await res.json();
  const sel=document.getElementById('service');
  services.forEach(s=>{const o=document.createElement('option');o.value=s.id;o.dataset.price=s.price;o.textContent=`${s.title} — ${s.price} ₽`;sel.appendChild(o);});
  const pre=new URLSearchParams(location.search).get('id');if(pre)sel.value=pre;
  updateTotal();
}
loadServices();
