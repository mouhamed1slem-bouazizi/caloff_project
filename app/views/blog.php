<section class="section blog-hero">
  <div class="container">
    <h2>Insights & Articles About Healthy and Responsible Gaming</h2>
    <form class="searchbar" method="GET" action="/blog">
      <input type="text" name="q" placeholder="Search articles">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
  </div>
</section>

<?php
$main = isset($posts[0]) ? $posts[0] : null;
$side = array_slice($posts, 1);
?>

<section class="section blog-main">
  <div class="container grid-2">
    <div class="article-big">
      <?php if ($main): ?>
      <div class="big-image" style="background-image:url('<?php echo $main['image']; ?>')"></div>
      <h3><?php echo $main['title']; ?></h3>
      <p><?php echo $main['description']; ?></p>
      <a class="btn btn-gradient" href="#">Read Article</a>
      <?php endif; ?>
    </div>
    <aside class="sidebar">
      <ul class="articles">
        <?php foreach ($side as $p): ?>
        <li class="article-item">
          <div class="thumb" style="background-image:url('<?php echo $p['image']; ?>')"></div>
          <div class="info">
            <div class="title"><?php echo $p['title']; ?></div>
            <div class="desc"><?php echo $p['description']; ?></div>
            <a class="btn btn-ghost" href="#">Read more</a>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>
</section>

<section class="section blog-secondary">
  <div class="container">
    <?php $second = isset($posts[1]) ? $posts[1] : null; ?>
    <?php if ($second): ?>
    <div class="article-big">
      <div class="big-image" style="background-image:url('<?php echo $second['image']; ?>')"></div>
      <h3><?php echo $second['title']; ?></h3>
      <p><?php echo $second['description']; ?></p>
      <a class="btn btn-gradient" href="#">Read Article</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="section newsletter">
  <div class="container">
    <div class="newsletter-box">
      <h3>Subscribe for updates</h3>
      <p>Responsible gaming insights direct to your inbox.</p>
      <form action="/newsletter/subscribe" method="POST" class="newsletter-form">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button class="btn btn-primary" type="submit">Subscribe</button>
      </form>
    </div>
  </div>
</section>