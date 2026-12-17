<?php
require 'config.php';
$u = require_login('student');

$id = (int)($_GET['id'] ?? 0);
$q = $db->prepare("SELECT * FROM submissions WHERE id=? AND student_id=?");
$q->execute([$id, $u['id']]);
$r = $q->fetch();
if (!$r) { http_response_code(403); exit('Access denied.'); }

audit($db, 'EXPORT', $id, $r['submission_ref']);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<title>Submission proof - <?= e($r['submission_ref']) ?></title>
<style>
  body{font-family:Arial,sans-serif;margin:40px;color:#000}
  h2{margin-bottom:4px} .sub{color:#555;margin-top:0}
  table{border-collapse:collapse;margin-top:20px}
  td{padding:8px 16px;border:1px solid #999}
  td:first-child{font-weight:bold;background:#f2f2f2}
  @media print{.noprint{display:none}}
</style></head>
<body>
<h2>Examination Submission Record</h2>
<p class="sub">Proof of submission</p>
<table>
  <tr><td>Student</td><td><?= e($u['full_name']) ?></td></tr>
  <tr><td>Subject code</td><td><?= e($r['subject_code']) ?></td></tr>
  <tr><td>Assessment title</td><td><?= e($r['assessment_title']) ?></td></tr>
  <tr><td>Submission date</td><td><?= e(date('j M Y', strtotime($r['submission_date']))) ?></td></tr>
  <tr><td>Reference</td><td><?= e($r['submission_ref']) ?></td></tr>
  <tr><td>Status</td><td><?= e($r['status']) ?></td></tr>
</table>
<p>Generated on <?= date('j M Y, H:i') ?></p>
<p class="noprint"><button onclick="window.print()">Save as PDF</button></p>
</body></html>
