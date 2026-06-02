<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management System</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;700&display=swap');
  :root {
    --bg: #0d0f14;
    --surface: #161b25;
    --border: #252d3d;
    --accent: #4f8ef7;
    --danger: #f7564f;
    --success: #3ecf8e;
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
  .topbar h1 { font-family: 'Space Mono', monospace; font-size: 1.1rem; color: var(--accent); letter-spacing: .05em; }
  .topbar span { font-size: .8rem; color: var(--muted); }

  .container { max-width: 1000px; margin: 40px auto; padding: 0 24px; }

  .header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
  }
  .header-row h2 { font-size: 1.5rem; font-weight: 700; }
  .header-row h2 span { color: var(--accent); }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all .2s;
  }
  .btn-primary { background: var(--accent); color: #fff; }
  .btn-primary:hover { background: #3a7ae8; transform: translateY(-1px); box-shadow: 0 4px 20px rgba(79,142,247,.3); }
  .btn-edit {
    background: rgba(79,142,247,.12);
    color: var(--accent);
    border: 1px solid rgba(79,142,247,.25);
    padding: 6px 14px;
    font-size: .82rem;
  }
  .btn-edit:hover { background: rgba(79,142,247,.22); }
  .btn-del {
    background: rgba(247,86,79,.12);
    color: var(--danger);
    border: 1px solid rgba(247,86,79,.25);
    padding: 6px 14px;
    font-size: .82rem;
  }
  .btn-del:hover { background: rgba(247,86,79,.22); }

  .alert {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 24px;
    font-size: .9rem;
    background: rgba(62,207,142,.1);
    border: 1px solid rgba(62,207,142,.3);
    color: var(--success);
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
  }
  table { width: 100%; border-collapse: collapse; }
  thead tr { background: rgba(79,142,247,.06); }
  th {
    padding: 14px 20px;
    text-align: left;
    font-family: 'Space Mono', monospace;
    font-size: .72rem;
    color: var(--muted);
    letter-spacing: .1em;
    text-transform: uppercase;
    border-bottom: 1px solid var(--border);
  }
  td { padding: 16px 20px; border-bottom: 1px solid var(--border); font-size: .9rem; }
  tbody tr:last-child td { border-bottom: none; }
  tbody tr:hover { background: rgba(255,255,255,.02); }

  .badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .75rem;
    background: rgba(79,142,247,.12);
    color: var(--accent);
    font-family: 'Space Mono', monospace;
  }
  .empty { text-align: center; padding: 48px; color: var(--muted); }
  .actions { display: flex; gap: 8px; }
</style>
</head>
<body>

<div class="topbar">
  <h1>// USER_MANAGEMENT_SYSTEM</h1>
  <span>CodeIgniter 4 &middot; MVC &middot; CRUD &middot; Lab 12</span>
</div>

<div class="container">
  <div class="header-row">
    <h2>All <span>Users</span></h2>
    <a href="/users/create" class="btn btn-primary">+ Add New User</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $i => $user): ?>
          <tr>
            <td><span class="badge"><?= $i + 1 ?></span></td>
            <td><?= esc($user['name']) ?></td>
            <td><?= esc($user['email']) ?></td>
            <td><?= esc($user['phone']) ?></td>
            <td>
              <div class="actions">
                <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-edit">Edit</a>
                <a href="/users/delete/<?= $user['id'] ?>" class="btn btn-del"
                   onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="empty">No users found. Click "Add New User" to get started.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
