<?php
require 'config.php';
$u = require_login('student');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$rec = get_own_record($db, $id, $u['id'], ['Pending', 'Rejected']);
$isResub = $rec['status'] === 'Rejected';          // editing a rejected record = resubmitting it
$errors = []; $d = $rec;
$reviewer = '';
if ($isResub && $rec['reviewed_by']) {
    $q = $db->prepare("SELECT full_name FROM users WHERE id=?"); $q->execute([$rec['reviewed_by']]);
    $reviewer = $q->fetchColumn() ?: '';
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    [$d, $errors] = validate_submission($db, $_POST, $id);
    if (!$errors) {
        if ($isResub) {
            $db->prepare("UPDATE submissions SET subject_code=?,assessment_title=?,submission_date=?,submission_ref=?,
                          status='Pending', resubmit_count=resubmit_count+1,
                          reject_reason=NULL, reviewed_by=NULL, reviewed_at=NULL
                          WHERE id=? AND student_id=? AND status='Rejected'")
               ->execute([$d['subject_code'],$d['assessment_title'],$d['submission_date'],$d['submission_ref'],$id,$u['id']]);
            audit($db, 'RESUBMIT', $id, $d['submission_ref']);
            flash('Resubmitted. It is Pending again and the administrator will review it.');
        } else {
            $db->prepare("UPDATE submissions SET subject_code=?,assessment_title=?,submission_date=?,submission_ref=?
                          WHERE id=? AND student_id=? AND status='Pending'")
               ->execute([$d['subject_code'],$d['assessment_title'],$d['submission_date'],$d['submission_ref'],$id,$u['id']]);
            audit($db, 'UPDATE', $id, $d['submission_ref']);
            flash('Changes saved.');
        }
        redirect('dashboard.php');
    }
}
$title = $isResub ? 'Resubmit submission' : 'Update submission';
$action = $isResub ? 'Resubmit' : 'Update'; $page = 'edit';
include 'header.php';
include 'form_partial.php';
include 'footer.php';
