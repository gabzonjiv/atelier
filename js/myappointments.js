if(!sessionStorage.getItem('login'))window.location.href='login.html';
const statusClass={Новая:'status-new',Подтверждена:'status-confirmed',Выполнена:'status-done',Отменена:'status-cancelled'};
async function load(){
  const res=await fetch('php/appointment.php'),list=await res.json();
  document.getElementById('list').innerHTML=list.length?list.map(a=>`
    <div class="appt-card">
      <div>
        <div class="appt-title">${a.title}</div>
        <div class="appt-meta">📅 ${a.appt_date} в ${a.appt_time}<br>⏱ ${a.duration} мин${a.comment?'<br>💬 '+a.comment:''}</div>
        <div class="appt-price">${a.price} ₽</div>
        <span class="status-badge ${statusClass[a.status]||'status-new'}">${a.status}</span>
      </div>
      <button class="btn-secondary" onclick="cancel(${a.id})" ${a.status==='Отменена'?'disabled':''}>Отменить</button>
    </div>`).join(''):'<div class="empty-state"><p>Записей пока нет</p><a href="index.html">Перейти к услугам →</a></div>';
}
async function cancel(id){
  if(!confirm('Отменить запись?'))return;
  await fetch('php/appointment.php',{method:'PATCH',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
  load();
}
load();
