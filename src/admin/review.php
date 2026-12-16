<?php
require 'config.php';
$u = require_login('admin');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$decision = $_POST['decision'] ?? '';
$reason = trim($_POST['reason'] ?? '');
if (!in_array($decision, ['Accepted','Rejected'], true)) { http_response_code(400); exit('Invalid decision.'); }

// A rejection must always explain why, so the student knows what to fix
if ($decision === 'Rejected' && (mb_strlen($reason) < 5 || mb_strlen($reason) > 500)) {
    flash('Enter a rejection reason of 5 to 500 characters.', 'err'); redirect('dashboard.php');
}

// Status can only move Pending -> Accepted/Rejected
if ($decision === 'Rejected') {
    $st = $db->prepare("UPDATE submissions SET status='Rejected', reject_reason=?, reviewed_by=?, reviewed_at=? WHERE id=? AND status='Pending'");
    $st->execute([$reason, $u['id'], date('Y-m-d H:i:s'), $id]);
} else {
    $st = $db->prepare("UPDATE submissions SET status='Accepted', reviewed_by=?, reviewed_at=? WHERE id=? AND status='Pending'");
    $st->execute([$u['id'], date('Y-m-d H:i:s'), $id]);
}
if ($st->rowCount()) { audit($db, strtoupper($decision), $id, $decision === 'Rejected' ? $reason : ''); flash('Record ' . strtolower($decision) . '.'); }
else flash('Record is not Pending or does not exist.', 'err');
redirect('dashboard.php');
