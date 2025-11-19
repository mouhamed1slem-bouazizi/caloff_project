<section class="join split">
  <div class="split-media">
    <img src="/images/vr.svg" alt="vr" class="vr-img">
  </div>
  <div class="split-form">
    <div class="form-box">
      <h2>Join Us</h2>
      <form action="/signup" method="POST" class="auth-form">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn btn-gradient">Sign up</button>
      </form>
      <button class="btn btn-google" type="button">
        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="#4285F4" d="M12 12.2v3.6h5.1c-.2 1.3-1.5 3.7-5.1 3.7-3.1 0-5.7-2.6-5.7-5.8s2.6-5.8 5.7-5.8c1.8 0 3 .8 3.7 1.5l2.5-2.4C16.8 5.9 14.6 5 12 5 7.5 5 3.8 8.7 3.8 13.2S7.5 21.4 12 21.4c6.1 0 8.1-4.3 8.1-7.1 0-.5-.1-.9-.1-1.1H12z"/></svg>
        Sign up with Google
      </button>
      <div class="auth-alt">
        <form action="/login" method="POST" class="auth-form inline">
          <input type="email" name="email" placeholder="Email">
          <input type="password" name="password" placeholder="Password">
          <button type="submit" class="btn btn-ghost">Log in</button>
        </form>
      </div>
    </div>
  </div>
</section>