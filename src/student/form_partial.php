<?php
function fld($name, $label, $d, $errors, $hint, $extra = '', $type = 'text') {
    $err = $errors[$name] ?? null; $id = $name;
    $desc = $id.'-h' . ($err ? ' '.$id.'-e' : '');
    echo '<div class="field'.($err?' has-err':'').'"><label for="'.$id.'">'.e($label).'</label>';
    echo '<input id="'.$id.'" name="'.$name.'" type="'.$type.'" value="'.e($d[$name]).'" required aria-describedby="'.$desc.'"'.($err?' aria-invalid="true"':'').' '.$extra.'>';
    echo '<p class="hint" id="'.$id.'-h">'.e($hint).'</p>';
    if ($err) echo '<p class="err" id="'.$id.'-e">'.e($err).'</p>';
    echo '</div>';
}
?>
<a class="back" href="dashboard.php">← Back to records</a>
<div class="panel form">
  <h1><?= $action === 'Add' ? 'Add a submission' : ($action === 'Resubmit' ? 'Resubmit your submission' : 'Edit submission') ?></h1>
  <?php if ($action === 'Resubmit'): ?>
  <div class="callout">
    <b>Rejected<?= !empty($reviewer) ? ' by ' . e($reviewer) : '' ?><?= !empty($rec['reviewed_at']) ? ' on ' . e(date('j M Y', strtotime($rec['reviewed_at']))) : '' ?></b>
    <p><b>Reason:</b> <?= nl2br(e($rec['reject_reason'] ?: 'No reason was recorded.')) ?></p>
    <p class="hint">Fix the details below, then resubmit. The record becomes Pending again.</p>
  </div>
  <?php else: ?>
  <p class="sub">Enter the details of your examination submission. You do not need to upload any files.</p>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="inline-err" role="alert" tabindex="-1" id="err-sum"><?= count($errors) === 1 ? 'One field needs attention.' : count($errors) . ' fields need attention.' ?> Fix them below, then save again.</div>
  <?php endif; ?>
  <form method="post" novalidate><?= csrf_field() ?>
    <?php if ($action !== 'Add'): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
    <div class="grid2">
      <?php fld('subject_code','Subject code',$d,$errors,'Example: CSC301','placeholder="CSC301" maxlength="8" autocomplete="off" data-upper'); ?>
      <?php fld('submission_date','Submission date',$d,$errors,'The day you submitted the exam.','', 'date'); ?>
    </div>
    <?php fld('assessment_title','Assessment title',$d,$errors,'For example: Final examination, Semester 1.','maxlength="150" data-count="150"'); ?>
    <div class="field<?= isset($errors['submission_ref']) ? ' has-err' : '' ?>">
      <label for="submission_ref">Submission reference</label>
      <div class="pw"><input id="submission_ref" name="submission_ref" value="<?= e($d['submission_ref']) ?>" required placeholder="SUB-2026-001" maxlength="30" autocomplete="off" aria-describedby="submission_ref-h<?= isset($errors['submission_ref']) ? ' submission_ref-e' : '' ?>"<?= isset($errors['submission_ref']) ? ' aria-invalid="true"' : '' ?>>
      <button type="button" class="btn ghost sm" data-gen-ref>Suggest one</button></div>
      <p class="hint" id="submission_ref-h">Must be unique. Letters, digits and hyphens only.</p>
      <?php if (isset($errors['submission_ref'])): ?><p class="err" id="submission_ref-e"><?= e($errors['submission_ref']) ?></p><?php endif; ?>
    </div>
    <div class="form-actions">
      <button class="btn" data-busy="Saving…"><?= $action === 'Add' ? 'Add submission' : ($action === 'Resubmit' ? 'Resubmit for review' : 'Save changes') ?></button>
      <a class="btn ghost" href="dashboard.php">Cancel</a>
    </div>
  </form>
</div>
