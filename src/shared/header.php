<?php
$u = $_SESSION['user'] ?? null;
$page = $page ?? basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Exam Submissions') ?> · Exam Submissions</title>
<link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . "/style.css") ?>"></head><body>
<a class="skip" href="#main">Skip to main content</a>
<header class="top"><div class="wrap bar">
  <a class="brand" href="<?= $u ? 'dashboard.php' : 'index.php' ?>"><span class="mark" aria-hidden="true"></span>Exam Submissions</a>
  <?php if ($u): ?>
  <nav aria-label="Main">
    <a href="dashboard.php" <?= $page==='dashboard' ? 'aria-current="page"' : '' ?>>Records</a>
    <?php if ($u['role']==='student'): ?><a href="add.php" <?= $page==='add' ? 'aria-current="page"' : '' ?>>Add submission</a><?php endif; ?>
  </nav>
  <div class="user">
    <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($u['full_name'],0,1))) ?></span>
    <span class="uname"><?= e($u['full_name']) ?><small><?= $u['role']==='admin' ? 'Administrator' : 'Student' ?></small></span>
    <a href="logout.php" class="btn ghost sm">Log out</a>
  </div><?php endif; ?>
</div></header>
<?php if (!empty($_SESSION['flash'])): [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="toast <?= e($t) ?>" role="<?= $t==='err' ? 'alert' : 'status' ?>" data-toast>
  <span class="ico" aria-hidden="true"><?= $t==='err' ? '!' : '✓' ?></span><span><?= e($m) ?></span>
  <button type="button" class="x" aria-label="Dismiss message" data-dismiss>×</button>
</div>
<?php endif; ?>
<main id="main" class="wrap">
