setInterval(()=>{
 fetch('kpi_data.php').then(r=>r.json()).then(d=>{
  document.getElementById('kpi-pay').innerText=d.payments;
  document.getElementById('kpi-fail').innerText=d.fails;
  document.getElementById('kpi-proxy').innerText=d.proxies;
 });
},5000);