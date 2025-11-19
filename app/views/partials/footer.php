</main>
  <footer class="footer">
    <div class="container grid-3">
      <div>
        <h4>About</h4>
        <p>Safer and smarter gaming for everyone.</p>
      </div>
      <div>
        <h4>Links</h4>
        <ul class="list">
          <li><a href="/home">Home</a></li>
          <li><a href="/about">About</a></li>
          <li><a href="/blog">Blog</a></li>
          <li><a href="/games">Games</a></li>
        </ul>
      </div>
      <div>
        <h4>Newsletter</h4>
        <form action="/newsletter/subscribe" method="POST" class="newsletter-inline">
          <input type="email" name="email" placeholder="Your email" required>
          <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
      </div>
    </div>
    <div class="container small muted">© <?php echo date('Y'); ?> CallOFF Games</div>
  </footer>
</div>
<script src="/js/main.js"></script>
</body>
</html>