<?php
require 'config.php';
$u = require_login('student');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$rec = get_own_record($db, $id, $u['id'], ['Pending', 'Rejected']);

// Check the owner and current status again in case the record changed after the form loaded.
$delete = $db->prepare("DELETE FROM submissions
                        WHERE id=? AND student_id=? AND status IN ('Pending', 'Rejected')");
$delete->execute([$id, $u['id']]);
if ($delete->rowCount() === 1) {
    audit($db, 'DELETE', $id, $rec['submission_ref']);
    flash('Record deleted.');
} else {
    flash('The record changed or is no longer available. Refresh the list and try again.', 'err');
}
redirect('dashboard.php');
