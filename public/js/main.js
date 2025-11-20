document.addEventListener('DOMContentLoaded',function(){
  var forms=document.querySelectorAll('form');
  forms.forEach(function(f){f.setAttribute('novalidate','');});
  var groups=document.querySelectorAll('.checklist-group');
  groups.forEach(function(g){
    var t=g.querySelector('.toggle');
    var c=g.querySelector('.content');
    if (t&&c){
      c.style.display='none';
      t.addEventListener('click',function(){
        var open=c.style.display!=='none';
        c.style.display=open?'none':'grid';
      });
    }
  });
  var boxes=document.querySelectorAll('.checklist-page .box');
  var signed=document.getElementById('signed');
  function calc(){
    var total=boxes.length;
    var checked=0;
    boxes.forEach(function(b){if(b.checked) checked++;});
    var pct=total?Math.round((checked/total)*100):0;
    var bar=document.querySelector('.progress .bar');
    var percent=document.querySelector('.progress .percent');
    if (bar) bar.style.width=pct+'%';
    if (percent) percent.textContent=pct+'%';
    var m=document.querySelector('.motivator');
    if (m){
      if (pct===100) m.textContent='Excellent! You nailed all healthy habits!';
      else if (pct>=50) m.textContent='Great job! Keep your gaming healthy and balanced!';
      else m.textContent='Small steps count. Check a few more items today.';
    }
  }
  boxes.forEach(function(b){
    b.addEventListener('change',function(){
      calc();
      if (signed && signed.value==='1'){
        var fd=new FormData();
        fd.append('item',b.dataset.item);
        fd.append('status',b.checked?1:0);
        fetch('/checklist/update',{method:'POST',body:fd});
      }
    });
  });
  calc();
  var reminder=document.querySelector('.reminder');
  var toast=document.getElementById('toast');
  function showToast(msg){
    if (!toast) return;
    toast.textContent=msg;
    toast.classList.add('show');
    setTimeout(function(){toast.classList.remove('show');},2500);
  }
  if (reminder){
    reminder.addEventListener('click',function(){
      if ('Notification' in window){
        if (Notification.permission==='granted'){new Notification('Daily Reminder',{body:'Keep play healthy. Take breaks and hydrate.'});}
        else if (Notification.permission!=='denied'){Notification.requestPermission().then(function(p){if(p==='granted'){new Notification('Daily Reminder',{body:'Keep play healthy. Take breaks and hydrate.'});} else {showToast('Reminder set. Stay balanced today!');}});} else {showToast('Reminder set. Stay balanced today!');}
      } else {showToast('Reminder set. Stay balanced today!');}
    });
  }
  var heroAreas=document.querySelectorAll('.hero-media');
  heroAreas.forEach(function(area){
    var img=area.querySelector('.hero-img');
    if(!img) return;
    var raf=null;
    function apply(tx,ty){
      var rx=(-ty*8);
      var ry=(tx*8);
      img.style.transform='rotateX('+rx+'deg) rotateY('+ry+'deg) scale(1.02)';
    }
    area.addEventListener('mousemove',function(e){
      var r=area.getBoundingClientRect();
      var tx=(e.clientX-r.left)/r.width-0.5;
      var ty=(e.clientY-r.top)/r.height-0.5;
      if(raf) cancelAnimationFrame(raf);
      raf=requestAnimationFrame(function(){apply(tx,ty);});
    });
    area.addEventListener('mouseleave',function(){img.style.transform='';});
  });
});