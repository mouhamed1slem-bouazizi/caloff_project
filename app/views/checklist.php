<section class="section checklist-page">
  <div class="container">
    <div class="hero-slim">
      <div class="brand-mini">
        <img src="/images/logo.svg" class="logo" alt="logo">
      </div>
      <h1>Healthy Gaming Checklist</h1>
      <p class="subtitle">Track your habits. Improve your gaming life.</p>
      <div class="progress">
        <div class="bar" style="width: <?php echo (int)$progress; ?>%"></div>
        <div class="percent"><?php echo (int)$progress; ?>%</div>
      </div>
      <div class="motivator">Great job! Keep your gaming healthy and balanced!</div>
      <button class="btn btn-gradient reminder" type="button">Daily Reminder</button>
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