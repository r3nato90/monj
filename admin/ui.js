function toggleTheme(){
 document.body.classList.toggle('light');
 localStorage.theme=document.body.classList.contains('light')?'light':'dark';
}
function toggleMenu(){
 document.querySelector('.sidebar').classList.toggle('open');
}
window.onload=()=>{
 if(localStorage.theme==='light')document.body.classList.add('light');
}