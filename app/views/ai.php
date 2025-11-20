<section class="section ai-page">
  <div class="container">
    <h2>AI Coach</h2>
    <form action="/ai/query" method="POST" class="ai-form">
      <input type="text" name="prompt" placeholder="Ask a gaming question" required>
      <button class="btn btn-gradient" type="submit">Ask</button>
    </form>
    <?php if (!empty($question)): ?>
    <div class="ai-result">
      <div class="q">Q: <?php echo htmlspecialchars($question); ?></div>
      <div class="a">A: <?php echo nl2br(htmlspecialchars($answer)); ?></div>
    </div>
    <?php endif; ?>
  </div>
</section>