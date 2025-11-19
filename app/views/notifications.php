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