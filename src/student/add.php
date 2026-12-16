<?php
require 'config.php';
$u = require_login('student');
$errors = []; $d = ['subject_code'=>'','assessment_title'=>'','submission_date'=>date('Y-m-d'),'submission_ref'=>''];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    [$d, $errors] = validate_submission($db, $_POST);
    if (!$errors) {
        $db->prepare("INSERT INTO submissions(student_id,subject_code,assessment_title,submission_date,submission_ref,status,created_at)
                      VALUES(?,?,?,?,?,'Pending',?)")
           ->execute([$u['id'],$d['subject_code'],$d['assessment_title'],$d['submission_date'],$d['submission_ref'],date('Y-m-d H:i:s')]);
        audit($db, 'ADD', (int)$db->lastInsertId(), $d['submission_ref']);
        flash('Record added. It stays Pending until an administrator reviews it.'); redirect('dashboard.php');
    }
}
$title = 'Add submission'; $action = 'Add'; $page = 'add'; include 'header.php';
include 'form_partial.php';
include 'footer.php';
