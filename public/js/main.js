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
  var timeDisplay=document.getElementById('timeDisplay');
  var timerMinutesInput=document.getElementById('timerMinutes');
  var btnStart=document.getElementById('timerStart');
  var btnPause=document.getElementById('timerPause');
  var btnReset=document.getElementById('timerReset');
  var popup=document.getElementById('breakPopup');
  var popupClose=document.getElementById('popupClose');
  var running=false, paused=false, remaining=0, endAt=0, rafId=null;
  function fmt(ms){var s=Math.max(0,Math.floor(ms/1000));var m=Math.floor(s/60);var r=s%60;return (m<10?'0'+m:m)+':'+(r<10?'0'+r:r);} 
  function endActions(){try{var C=window.AudioContext||window.webkitAudioContext; if(C){var ctx=new C(); var o=ctx.createOscillator(); var g=ctx.createGain(); o.frequency.value=660; g.gain.value=0.02; o.connect(g); g.connect(ctx.destination); o.start(); setTimeout(function(){o.stop(); ctx.close();},1200);} }catch(e){} if(popup){popup.classList.add('show');} if('Notification' in window && Notification.permission==='granted'){new Notification('Break Time!',{body:'Stand up, breathe, and stretch for a few minutes.'});}}
  if(popupClose){popupClose.addEventListener('click',function(){popup.classList.remove('show');});}
  function update(){if(!running) return; var now=Date.now(); remaining=endAt-now; if(remaining<=0){running=false; remaining=0; if(timeDisplay) timeDisplay.textContent='00:00'; endActions(); return;} if(timeDisplay) timeDisplay.textContent=fmt(remaining); rafId=requestAnimationFrame(update);} 
  function start(){var mins=parseInt(timerMinutesInput ? timerMinutesInput.value : '45',10); if(isNaN(mins)||mins<1) mins=45; remaining=mins*60*1000; endAt=Date.now()+remaining; running=true; paused=false; if(rafId) cancelAnimationFrame(rafId); update();}
  function pause(){paused=true; running=false; if(rafId) cancelAnimationFrame(rafId);} 
  function reset(){paused=false; running=false; remaining=0; if(timeDisplay) timeDisplay.textContent='00:00'; if(rafId) cancelAnimationFrame(rafId);} 
  if(timeDisplay){ var init=parseInt(timerMinutesInput && timerMinutesInput.value ? timerMinutesInput.value : '45',10); if(isNaN(init)) init=45; timeDisplay.textContent=fmt(init*60*1000); }
  if(btnStart){ btnStart.addEventListener('click',start); }
  if(btnPause){ btnPause.addEventListener('click',pause); }
  if(btnReset){ btnReset.addEventListener('click',reset); }
  if(timerMinutesInput){ timerMinutesInput.addEventListener('change',function(){ var val=parseInt(timerMinutesInput.value,10)||45; if(timeDisplay) timeDisplay.textContent=fmt(val*60*1000); if (signed && signed.value==='1'){ var fd=new FormData(); fd.append('timer_value', val); fetch('/checklist/timer',{method:'POST',body:fd}); } }); }
});