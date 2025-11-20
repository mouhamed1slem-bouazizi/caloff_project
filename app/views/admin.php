<section class="section admin-page">
  <div class="container">
    <h2>Admin Dashboard</h2>
    <div class="grid-2 admin-grid">
      <div class="card">
        <h3>Broadcast Notification</h3>
        <form action="/admin/notify" method="POST" class="admin-form">
          <label>Target</label>
          <select name="target">
            <option value="all">All users</option>
            <?php foreach ($users as $u): ?>
              <option value="<?php echo $u['id']; ?>"><?php echo $u['email']; ?></option>
            <?php endforeach; ?>
          </select>
          <label>Title</label>
          <input type="text" name="title" placeholder="Notification title" required>
          <label>Message</label>
          <textarea name="message" placeholder="Notification message" required></textarea>
          <label>Severity</label>
          <select name="severity">
            <option value="normal">Normal</option>
            <option value="high">High</option>
          </select>
          <button class="btn btn-gradient" type="submit">Send</button>
        </form>
      </div>
      <div class="card">
        <h3>Reset User Password</h3>
        <form action="/admin/update-password" method="POST" class="admin-form">
          <label>User</label>
          <select name="user_id" required>
            <?php foreach ($users as $u): ?>
              <option value="<?php echo $u['id']; ?>"><?php echo $u['email']; ?><?php if ((int)$u['is_admin']) echo ' (admin)'; ?></option>
            <?php endforeach; ?>
          </select>
          <label>New Password</label>
          <input type="password" name="password" placeholder="Enter new password" required>
          <button class="btn btn-primary" type="submit">Update Password</button>
        </form>
      </div>
    </div>
    <div class="card">
      <h3>Users</h3>
      <table class="table">
        <thead><tr><th>ID</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr><td><?php echo $u['id']; ?></td><td><?php echo $u['email']; ?></td><td><?php echo ((int)$u['is_admin'])?'Admin':'User'; ?></td><td><?php echo $u['created_at']; ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>