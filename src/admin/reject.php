<?php
require 'config.php';
$u = require_login('admin');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = $db->prepare("SELECT s.*, st.full_name FROM submissions s JOIN users st ON st.id = s.student_id WHERE s.id=?");
$q->execute([$id]);
$rec = $q->fetch();
if (!$rec) { http_response_code(404); exit('Record not found.'); }
if ($rec['status'] !== 'Pending') { flash('Only Pending records can be rejected.', 'err'); redirect('dashboard.php'); }

$reason = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $reason = trim($_POST['reason'] ?? '');
    if (mb_strlen($reason) < 5)        $error = 'Write a reason of at least 5 characters so the student knows what to fix.';
    elseif (mb_strlen($reason) > 500)  $error = 'The reason is too long. Keep it under 500 characters.';
    else {
        $st = $db->prepare("UPDATE submissions SET status='Rejected', reject_reason=?, reviewed_by=?, reviewed_at=? WHERE id=? AND status='Pending'");
        $st->execute([$reason, $u['id'], date('Y-m-d H:i:s'), $id]);
        if ($st->rowCount()) { audit($db, 'REJECTED', $id, $reason); flash('Record rejected. The student can now see your reason.'); }
        else flash('Record is not Pending any more.', 'err');
        redirect('dashboard.php');
    }
}
$title = 'Reject record'; $page = 'reject';
include 'header.php';
?>
<a class="back" href="dashboard.php">← Back to records</a>
<div class="panel form">
  <h1>Reject this record</h1>
  <p class="sub">Write why it is being rejected. The student will read this and can fix and resubmit.</p>

  <dl class="summary">
    <div><dt>Student</dt><dd><?= e($rec['full_name']) ?></dd></div>
    <div><dt>Subject</dt><dd><?= e($rec['subject_code']) ?></dd></div>
    <div><dt>Assessment</dt><dd><?= e($rec['assessment_title']) ?></dd></div>
    <div><dt>Date</dt><dd><?= e(date('j M Y', strtotime($rec['submission_date']))) ?></dd></div>
    <div><dt>Reference</dt><dd><code><?= e($rec['submission_ref']) ?></code></dd></div>
  </dl>

  <form method="post" novalidate><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <div class="field<?= $error ? ' has-err' : '' ?>">
      <label for="reason">Reason for rejection</label>
      <textarea id="reason" name="reason" rows="5" maxlength="500" required data-count="500" aria-describedby="reason-h<?= $error ? ' reason-e' : '' ?>"<?= $error ? ' aria-invalid="true"' : '' ?>><?= e($reason) ?></textarea>
      <p class="hint" id="reason-h">Be specific and polite.</p>
      <?php if ($error): ?><p class="err" id="reason-e"><?= e($error) ?></p><?php endif; ?>
      <div class="chips" aria-label="Quick reasons">
        <button type="button" class="btn ghost sm" data-chip="The subject code is incorrect.">Wrong subject code</button>
        <button type="button" class="btn ghost sm" data-chip="The submission date is incorrect.">Wrong date</button>
        <button type="button" class="btn ghost sm" data-chip="The submission reference does not match our records.">Reference mismatch</button>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn danger" data-busy="Rejecting…">Reject record</button>
      <a class="btn ghost" href="dashboard.php">Cancel</a>
    </div>
  </form>
</div>
<?php include 'footer.php'; ?>
