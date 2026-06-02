<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root {
    --bg: #0d0f14;
    --surface: #161b25;
    --border: #252d3d;
    --accent: #4f8ef7;
    --warn: #f7c94f;
    --danger: #f7564f;
    --text: #e8ecf4;
    --muted: #6b7694;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; min-height: 100vh; }

  .topbar {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .topbar h1 { font-family: 'Space Mono', monospace; font-size: 1.1rem; color: var(--accent); }
  .topbar span { font-size: .8rem; color: var(--muted); }

  .container { max-width: 560px; margin: 48px auto; padding: 0 24px; }

  .back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--muted);
    font-size: .85rem;
    text-decoration: none;
    margin-bottom: 24px;
    transition: color .2s;
  }
  .back:hover { color: var(--accent); }

  h2 { font-size: 1.6rem; margin-bottom: 8px; }
  h2 span { color: var(--warn); }
  .sub { color: var(--muted); font-size: .9rem; margin-bottom: 32px; }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 32px;
  }

  .field { margin-bottom: 24px; }

  label {
    display: block;
    font-size: .82rem;
    color: var(--muted);
    letter-spacing: .05em;
    text-transform: uppercase;
    font-family: 'Space Mono', monospace;
    margin-bottom: 8px;
  }

  input {
    width: 100%;
    background: #0d0f14;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 12px 16px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: .95rem;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  input:focus { border-color: var(--warn); box-shadow: 0 0 0 3px rgba(247,201,79,.1); }
  input.is-error { border-color: var(--danger); }

  .error-msg {
    color: var(--danger);
    font-size: .8rem;
    margin-top: 6px;
    display: block;
  }

  .btn-submit {
    width: 100%;
    padding: 14px;
    background: var(--warn);
    color: #0d0f14;
    border: none;
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s;
    margin-top: 8px;
  }
  .btn-submit:hover {
    opacity: .9;
    transform: translateY(-1px);
    box-shadow: 0 6px 24px rgba(247,201,79,.25);
  }
</style>
</head>
<body>

<div class="topbar">
  <h1>// USER_MANAGEMENT_SYSTEM</h1>
  <span>Lab 12 &middot; CodeIgniter 4</span>
</div>

<div class="container">
  <a href="/users" class="back">&#8592; Back to Users</a>
  <h2>Edit <span>User</span></h2>
  <p class="sub">Modify the details below. All fields are required.</p>

  <div class="card">
    <form action="/users/edit/<?= $user['id'] ?>" method="post">
      <?= csrf_field() ?>

      <!-- Name Field -->
      <div class="field">
        <label for="name">Full Name</label>
        <input
          type="text"
          name="name"
          id="name"
          value="<?= isset($old['name']) ? esc($old['name']) : esc($user['name']) ?>"
          class="<?= (isset($validation) && $validation->getError('name')) ? 'is-error' : '' ?>"
          placeholder="e.g. Danish Ahmad">
        <?php if (isset($validation) && $validation->getError('name')): ?>
          <span class="error-msg"><?= $validation->getError('name') ?></span>
        <?php endif; ?>
      </div>

      <!-- Email Field -->
      <div class="field">
        <label for="email">Email Address</label>
        <input
          type="text"
          name="email"
          id="email"
          value="<?= isset($old['email']) ? esc($old['email']) : esc($user['email']) ?>"
          class="<?= (isset($validation) && $validation->getError('email')) ? 'is-error' : '' ?>"
          placeholder="e.g. danish@example.com">
        <?php if (isset($validation) && $validation->getError('email')): ?>
          <span class="error-msg"><?= $validation->getError('email') ?></span>
        <?php endif; ?>
      </div>

      <!-- Phone Field -->
      <div class="field">
        <label for="phone">Phone Number</label>
        <input
          type="text"
          name="phone"
          id="phone"
          value="<?= isset($old['phone']) ? esc($old['phone']) : esc($user['phone']) ?>"
          class="<?= (isset($validation) && $validation->getError('phone')) ? 'is-error' : '' ?>"
          placeholder="03001234567 (exactly 11 digits)">
        <?php if (isset($validation) && $validation->getError('phone')): ?>
          <span class="error-msg"><?= $validation->getError('phone') ?></span>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-submit">Update User</button>
    </form>
  </div>
</div>

</body>
</html>
