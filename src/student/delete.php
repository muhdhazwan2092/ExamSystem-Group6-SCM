<?php
require 'config.php';
$u = require_login('student');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$rec = get_own_pending($db, $id, $u['id']);
$db->prepare("DELETE FROM submissions WHERE id=? AND student_id=? AND status='Pending'")->execute([$id,$u['id']]);
audit($db, 'DELETE', $id, $rec['submission_ref']); // audit trail guards against data loss disputes
flash('Record deleted.');
redirect('dashboard.php');
