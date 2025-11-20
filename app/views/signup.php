<section class="join split">
  <div class="split-media">
    <img src="/images/vr.svg" alt="vr" class="vr-img">
  </div>
  <div class="split-form">
    <div class="form-box">
      <h2>Create your account</h2>
      <form action="/signup" method="POST" class="auth-form">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <h3>Gaming Awareness</h3>
        <label class="field-label">How many hours per day do you usually play?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="hours_per_day" value="Less than 1 hour" required><span>Less than 1 hour</span></label>
          <label class="option-card"><input type="radio" name="hours_per_day" value="1–2 hours" required><span>1–2 hours</span></label>
          <label class="option-card"><input type="radio" name="hours_per_day" value="2–4 hours" required><span>2–4 hours</span></label>
          <label class="option-card"><input type="radio" name="hours_per_day" value="4–6 hours" required><span>4–6 hours</span></label>
          <label class="option-card"><input type="radio" name="hours_per_day" value="More than 6 hours" required><span>More than 6 hours</span></label>
        </div>
        <label class="field-label">At what time do you usually stop gaming?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="gaming_stop_time" value="Before 9 PM" required><span>Before 9 PM</span></label>
          <label class="option-card"><input type="radio" name="gaming_stop_time" value="Between 9–11 PM" required><span>Between 9–11 PM</span></label>
          <label class="option-card"><input type="radio" name="gaming_stop_time" value="After 11 PM" required><span>After 11 PM</span></label>
          <label class="option-card"><input type="radio" name="gaming_stop_time" value="Very late / until early morning" required><span>Very late / until early morning</span></label>
        </div>
        <label class="field-label">Do you often lose track of time while gaming?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="lose_track" value="Never" required><span>Never</span></label>
          <label class="option-card"><input type="radio" name="lose_track" value="Sometimes" required><span>Sometimes</span></label>
          <label class="option-card"><input type="radio" name="lose_track" value="Often" required><span>Often</span></label>
          <label class="option-card"><input type="radio" name="lose_track" value="Almost always" required><span>Almost always</span></label>
        </div>
        <label class="field-label">Do you take regular breaks while gaming?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="breaks" value="Yes, every hour" required><span>Yes, every hour</span></label>
          <label class="option-card"><input type="radio" name="breaks" value="Sometimes" required><span>Sometimes</span></label>
          <label class="option-card"><input type="radio" name="breaks" value="Rarely" required><span>Rarely</span></label>
          <label class="option-card"><input type="radio" name="breaks" value="Never" required><span>Never</span></label>
        </div>
        <label class="field-label">Do you experience any of these while gaming?</label>
        <div class="chips">
          <label class="chip"><input type="checkbox" name="health_issues[]" value="Eye strain"><span>Eye strain</span></label>
          <label class="chip"><input type="checkbox" name="health_issues[]" value="Back/neck pain"><span>Back/neck pain</span></label>
          <label class="chip"><input type="checkbox" name="health_issues[]" value="Headache"><span>Headache</span></label>
          <label class="chip"><input type="checkbox" name="health_issues[]" value="Sleep issues"><span>Sleep issues</span></label>
        </div>
        <label class="field-label">Do you consider gaming your main way to cope with stress?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="stress_reliance" value="No" required><span>No</span></label>
          <label class="option-card"><input type="radio" name="stress_reliance" value="Yes" required><span>Yes</span></label>
        </div>
        <label class="field-label">How do you feel after long gaming sessions?</label>
        <div class="option-grid">
          <label class="option-card"><input type="radio" name="emotional_state" value="Relaxed" required><span>Relaxed</span></label>
          <label class="option-card"><input type="radio" name="emotional_state" value="Neutral" required><span>Neutral</span></label>
          <label class="option-card"><input type="radio" name="emotional_state" value="Tired" required><span>Tired</span></label>
          <label class="option-card"><input type="radio" name="emotional_state" value="Irritable" required><span>Irritable</span></label>
          <label class="option-card"><input type="radio" name="emotional_state" value="Depressed" required><span>Depressed</span></label>
        </div>
        <button type="submit" class="btn btn-gradient">Sign up</button>
      </form>
      <div class="auth-alt">
        <a href="/signin" class="btn btn-ghost">Already have an account? Sign in</a>
      </div>
    </div>
  </div>
</section>