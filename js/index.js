const userLogin=sessionStorage.getItem('login'),userRole=sessionStorage.getItem('role');
if(!userLogin)window.location.href='login.html';
document.getElementById('user-info').textContent=userLogin;
if(userRole==='admin')document.getElementById('admin-link').style.display='inline';
function logout(){fetch('php/logout.php').then(()=>{sessionStorage.clear();window.location.href='login.html';});}

let cur=0;
const slides=document.querySelectorAll('.slide'),dots=document.querySelectorAll('.dot');
function goSlide(n){slides[cur].classList.remove('active');dots[cur].classList.remove('active');cur=n;slides[cur].classList.add('active');dots[cur].classList.add('active');}
setInterval(()=>goSlide((cur+1)%slides.length),3000);

async function loadServices(){
  const search=document.getElementById('search').value.trim(),cat=document.getElementById('cat-filter').value;
  const p=new URLSearchParams();if(search)p.set('search',search);if(cat)p.set('category',cat);
  const res=await fetch('php/services.php?'+p),services=await res.json();
  const icons={'Пошив':'👗','Ремонт':'🧵'};
  document.getElementById('catalog').innerHTML=services.length?services.map(s=>`
    <div class="service-card">
      <div class="service-icon">${icons[s.category]||'✂️'}</div>
      <div class="service-title">${s.title}</div>
      <div class="service-category">${s.category}</div>
      <div class="service-meta">
        <span class="service-price">${s.price} ₽</span>
        <span class="service-duration">⏱ ${s.duration} мин</span>
      </div>
      <a class="btn-book" href="appointment.html?id=${s.id}">Записаться</a>
    </div>`).join(''):'<p style="color:#888;padding:40px;">Ничего не найдено</p>';
}
loadServices();
