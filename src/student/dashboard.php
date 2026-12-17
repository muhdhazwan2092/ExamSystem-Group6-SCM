<?php
// Records page - CR-003 optimised queries
// Records page - CR-002 export link
require 'config.php';
$u = require_login();
$isAdmin = $u['role'] === 'admin';
if ($isAdmin) {
        $rows = $db->query("SELECT s.id, s.subject_code, s.assessment_title, s.submission_date, s.submission_ref, s.status,
                               s.resubmit_count, s.reject_reason, s.reviewed_at, u.full_name, ru.full_name AS reviewer
                        FROM submissions s JOIN users u ON u.id=s.student_id
                        LEFT JOIN users ru ON ru.id=s.reviewed_by
                        ORDER BY (s.status='Pending') DESC, s.id DESC")->fetchAll();
} else {
        $q = $db->prepare("SELECT s.id, s.subject_code, s.assessment_title, s.submission_date, s.submission_ref, s.status,
                              s.resubmit_count, s.reject_reason, s.reviewed_at, u.full_name, ru.full_name AS reviewer
                       FROM submissions s JOIN users u ON u.id=s.student_id
                       LEFT JOIN users ru ON ru.id=s.reviewed_by
                       WHERE s.student_id=? ORDER BY s.id DESC");
    $q->execute([$u['id']]); $rows = $q->fetchAll();
}
$count = ['All'=>count($rows),'Pending'=>0,'Accepted'=>0,'Rejected'=>0];
foreach ($rows as $r) $count[$r['status']]++;
$icon = ['Pending'=>'◔','Accepted'=>'✓','Rejected'=>'✕'];
$title = 'Records'; $page = 'dashboard';
include 'header.php';
?>
<div class="head">
  <div>
    <h1><?= $isAdmin ? 'Submission records' : 'My submissions' ?></h1>
    <p class="sub"><?php if ($isAdmin): ?>
      <?= $count['Pending'] ? '<b>' . $count['Pending'] . '</b> waiting for your review.' : 'Nothing is waiting for review.' ?>
      <?php else: ?>
      <?php if ($count['Rejected']): ?><b><?= $count['Rejected'] ?></b> rejected. Read the reason, fix the record and resubmit it.
      <?php elseif ($count['Pending']): ?>You have <b><?= $count['Pending'] ?></b> pending. You can still edit or delete these.
      <?php else: ?>Add a submission to start tracking it.<?php endif; ?>
      <?php endif; ?></p>
  </div>
  <?php if (!$isAdmin): ?><a class="btn" href="add.php">+ Add submission</a><?php endif; ?>
</div>

<?php if ($rows): ?>
<div class="toolbar">
  <div class="seg" role="group" aria-label="Filter by status">
    <?php foreach ($count as $k=>$n): ?>
      <button type="button" data-filter="<?= $k==='All' ? '' : e($k) ?>" aria-pressed="<?= $k==='All' ? 'true' : 'false' ?>"><?= e($k) ?> <span class="n"><?= $n ?></span></button>
    <?php endforeach; ?>
  </div>
  <div class="search"><label class="sr" for="q">Search records</label>
    <input id="q" type="search" placeholder="Search code, title or reference" autocomplete="off"></div>
</div>

<div class="table-wrap"><table id="rec">
  <thead><tr>
    <?php if ($isAdmin): ?><th scope="col">Student</th><?php endif; ?>
    <th scope="col">Subject</th><th scope="col">Assessment</th><th scope="col">Date</th>
    <th scope="col">Reference</th><th scope="col">Status</th><th scope="col"><span class="sr">Actions</span></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $id=(int)$r['id']; $label=$r['subject_code'].' · '.$r['assessment_title']; ?>
  <tr data-status="<?= e($r['status']) ?>">
    <?php if ($isAdmin): ?><td data-label="Student"><?= e($r['full_name']) ?></td><?php endif; ?>
    <td data-label="Subject"><strong><?= e($r['subject_code']) ?></strong></td>
    <td data-label="Assessment"><?= e($r['assessment_title']) ?></td>
    <td data-label="Date"><?= e(date('j M Y', strtotime($r['submission_date']))) ?></td>
    <td data-label="Reference"><code><?= e($r['submission_ref']) ?></code></td>
    <td data-label="Status"><div class="stat">
      <span class="badge <?= strtolower($r['status']) ?>"><span aria-hidden="true"><?= $icon[$r['status']] ?></span> <?= e($r['status']) ?></span>
      <?php if ($r['resubmit_count'] > 0): ?><span class="tag">Resubmitted <?= (int)$r['resubmit_count'] ?>×</span><?php endif; ?>
      <?php if ($r['status']==='Rejected' && $r['reject_reason']): ?>
        <div class="reason"><b>Reason:</b> <?= nl2br(e($r['reject_reason'])) ?>
          <small><?= e($r['reviewer'] ?: 'Administrator') ?><?= $r['reviewed_at'] ? ' · ' . e(date('j M Y', strtotime($r['reviewed_at']))) : '' ?></small></div>
      <?php elseif ($r['status']==='Pending' && $r['resubmit_count'] > 0 && $r['reject_reason']): ?>
        <div class="reason old"><b>Earlier rejection:</b> <?= nl2br(e($r['reject_reason'])) ?></div>
      <?php endif; ?>
    </div></td>
    <td class="actions">
    <?php if (!$isAdmin): ?><a class="btn ghost sm" href="export.php?id=<?= $id ?>" target="_blank">Export PDF</a><?php endif; ?>
    <?php if ($r['status']==='Pending'): ?>
      <?php if (!$isAdmin): ?>
        <a class="btn ghost sm" href="edit.php?id=<?= $id ?>">Edit</a>
        <form method="post" action="delete.php" class="js-confirm"
              data-title="Delete this record?" data-msg="<?= e($label) ?> (<?= e($r['submission_ref']) ?>) will be removed. This cannot be undone." data-ok="Delete record" data-tone="danger">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><button class="btn danger-o sm">Delete</button></form>
      <?php else: ?>
        <form method="post" action="review.php" class="js-confirm"
              data-title="Accept this record?" data-msg="<?= e($label) ?> from <?= e($r['full_name']) ?>. The student will no longer be able to change it." data-ok="Accept record">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="decision" value="Accepted"><button class="btn ok sm">Accept</button></form>
        <form method="post" action="review.php" class="js-confirm"
              data-title="Reject this record?" data-msg="<?= e($label) ?> from <?= e($r['full_name']) ?>. The student can read your reason, fix the record and resubmit it." data-ok="Reject record" data-tone="danger" data-reason="1">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="decision" value="Rejected"><input type="hidden" name="reason" value=""><button class="btn danger-o sm">Reject</button></form>
      <?php endif; ?>
    <?php elseif ($r['status']==='Rejected' && !$isAdmin): ?>
      <a class="btn sm" href="edit.php?id=<?= $id ?>">Edit &amp; resubmit</a>
    <?php else: ?>
      <span class="locked" title="Decided records cannot be changed">Decided<?php if ($r['reviewed_at']): ?> <?= e(date('j M', strtotime($r['reviewed_at']))) ?><?php endif; ?></span>
    <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<div class="empty" id="no-match" hidden><p><b>No matching records.</b></p><p class="hint">Try a different search or choose All.</p></div>

<?php else: ?>
<div class="empty">
  <p><b><?= $isAdmin ? 'No submissions yet.' : 'You have not added any submissions.' ?></b></p>
  <p class="hint"><?= $isAdmin ? 'Records appear here as soon as students add them.' : 'Add your first one. It takes about a minute.' ?></p>
  <?php if (!$isAdmin): ?><a class="btn" href="add.php">+ Add submission</a><?php endif; ?>
</div>
<?php endif; ?>
<?php include 'footer.php'; ?>
