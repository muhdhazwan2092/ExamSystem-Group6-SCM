<?php
require 'config.php';
if (!empty($_SESSION['user'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_SESSION['fails'] ?? 0) >= 5 && time() < ($_SESSION['lock'] ?? 0)) {
        $error = 'Too many failed attempts. Wait one minute, then try again.';
    } else {
        $q = $db->prepare("SELECT * FROM users WHERE username=?");
        $q->execute([trim($_POST['username'] ?? '')]);
        $row = $q->fetch();
        if ($row && password_verify(strtolower($_POST['password'] ?? ''), $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>$row['id'],'username'=>$row['username'],'full_name'=>$row['full_name'],'role'=>$row['role']];
            $_SESSION['fails'] = 0;
            audit($db, 'LOGIN', null);
            flash('Welcome back, ' . $row['full_name'] . '.');
            redirect('dashboard.php');
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= 5) $_SESSION['lock'] = time() + 60;
        $error = 'Username or password is incorrect. Check both and try again.';
    }
}
$title = 'Log in'; $page = 'login';
include 'header.php';
?>
<section class="login">
  <div class="login-intro">
    <h1>Keep track of every examination submission.</h1>
    <ul class="ticks">
      <li><b>Students</b> add a submission and follow its status.</li>
      <li><b>Administrators</b> review each record and accept or reject it.</li>
    </ul>
  </div>
  <div class="panel">
    <h2>Log in</h2>
    <?php if ($error): ?><div class="inline-err" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate><?= csrf_field() ?>
      <div class="field"><label for="username">Username</label>
        <input id="username" name="username" autocomplete="username" required autofocus></div>
      <div class="field"><label for="password">Password</label>
        <div class="pw"><input id="password" type="password" name="password" autocomplete="current-password" required>
        <button type="button" class="btn ghost sm" data-toggle-pw aria-controls="password">Show</button></div>
        <p class="hint caps" hidden>Caps Lock is on.</p></div>
      <button class="btn block">Log in</button>
    </form>
    <details class="demo"><summary>Demo accounts</summary>
      <p><code>admin</code> / <code>admin123</code><br><code>student1</code> / <code>student123</code><br><code>student2</code> / <code>student123</code></p>
    </details>
  </div>
</section>
<?php include 'footer.php'; ?>

