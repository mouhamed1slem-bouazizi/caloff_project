<section class="section notifications">
  <div class="container">
    <div class="section-head">
      <h2>Notifications</h2>
    </div>
    <div class="grid tiles-3">
      <?php foreach ($rows as $n): ?>
      <div class="note-card <?php echo $n['severity']==='high' ? 'sev-high' : 'sev-normal'; ?>">
        <div class="note-top">
          <div class="app">CallOFF App</div>
          <button class="close" type="button" onclick="this.closest('.note-card').remove()">×</button>
        </div>
        <div class="time"><?php echo $n['created_at']; ?></div>
        <div class="title"><?php echo $n['title']; ?></div>
        <div class="desc"><?php echo $n['message']; ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section checklist-page">
  <div class="container">
    <div class="hero-slim">
      <div class="brand-mini">
        <img src="/images/logo.png" class="logo" alt="logo" onerror="this.src='/images/logo.svg';this.onerror=null">
      </div>
      <h1>Healthy Gaming Checklist</h1>
      <p class="subtitle">Stay balanced. Track your habits. Take mindful breaks.</p>
      <div class="timer-box">
        <div class="timer-row">
          <div class="time" id="timeDisplay">00:00</div>
          <div class="controls">
            <button type="button" class="btn btn-primary" id="timerStart">Start</button>
            <button type="button" class="btn btn-ghost" id="timerPause">Pause</button>
            <button type="button" class="btn btn-ghost" id="timerReset">Reset</button>
          </div>
        </div>
        <div class="timer-settings">
          <label>Timer (minutes)</label>
          <input type="number" id="timerMinutes" min="1" max="240" value="<?php echo (int)$timer_value; ?>">
        </div>
      </div>
      <div class="progress">
        <div class="bar" style="width: <?php echo (int)$progress; ?>%"></div>
        <div class="percent"><?php echo (int)$progress; ?>%</div>
      </div>
      <div class="motivator">Great job! Keep your gaming healthy and balanced!</div>
      <button class="btn btn-primary reminder" type="button">Daily Reminder</button>
    </div>

    <?php foreach ($items as $group => $keys): ?>
    <div class="checklist-group">
      <button class="toggle" type="button">
        <span class="title"><?php echo $group; ?></span>
        <span class="chev">▾</span>
      </button>
      <div class="content">
        <?php foreach ($keys as $key): ?>
        <?php $checked = !empty($statuses[$key]) ? 'checked' : ''; ?>
        <label class="item">
          <input type="checkbox" class="box" data-item="<?php echo $key; ?>" <?php echo $checked; ?>>
          <span class="text"><?php echo $labels[$key]; ?></span>
        </label>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
    <input type="hidden" id="signed" value="<?php echo $signed; ?>">
  </div>
</section>

<div class="toast" id="toast"></div>
<div class="popup" id="breakPopup">
  <div class="popup-card">
    <h3>Break Time!</h3>
    <p>Stand up, breathe, and stretch for a few minutes.</p>
    <button class="btn btn-primary" type="button" id="popupClose">Got it</button>
  </div>
</div>