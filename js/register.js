function togglePass() {
  const inp = document.getElementById('password');
  const btn = document.getElementById('toggle-pass');
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.textContent = inp.type === 'password' ? 'Показать' : 'Скрыть';
}
async function register() {
  const fio=document.getElementById('fio').value.trim(),login=document.getElementById('login').value.trim(),password=document.getElementById('password').value,phone=document.getElementById('phone').value.trim(),email=document.getElementById('email').value.trim();
  ['fio','login','password','phone','email','general'].forEach(f=>document.getElementById('err-'+f).textContent='');
  let ok=true;
  if(!fio||fio.length<5){document.getElementById('err-fio').textContent='Введите полное ФИО';ok=false;}
  if(!/^[а-яёА-ЯЁ\s]+$/.test(fio)){document.getElementById('err-fio').textContent='ФИО только на русском';ok=false;}
  if(login.length<6){document.getElementById('err-login').textContent='Минимум 6 символов';ok=false;}
  if(!/^[a-zA-Z0-9]+$/.test(login)){document.getElementById('err-login').textContent='Только латиница и цифры';ok=false;}
  if(password.length<8){document.getElementById('err-password').textContent='Минимум 8 символов';ok=false;}
  if(!/[a-zA-Z]/.test(password)){document.getElementById('err-password').textContent='Нужна буква';ok=false;}
  if(!/[0-9]/.test(password)){document.getElementById('err-password').textContent='Нужна цифра';ok=false;}
  if(!/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(phone)){document.getElementById('err-phone').textContent='Формат: +7(XXX)XXX-XX-XX';ok=false;}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){document.getElementById('err-email').textContent='Неверный email';ok=false;}
  if(!ok)return;
  const res=await fetch('php/register.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({fio,login,password,phone,email})});
  const data=await res.json();
  if(data.success){alert('Аккаунт создан!');window.location.href='login.html';}
  else document.getElementById('err-general').textContent=data.error;
}
