<?php
require_once 'config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); die('Method not allowed.'); }
csrf_check();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { flash('error', 'Invalid student ID.'); redirect('students.php'); }
if ($id === (int)$_SESSION['user_id']) { flash('error', 'You cannot delete your own account.'); redirect('students.php'); }

$stmt = $db->prepare("DELETE FROM students WHERE id = ? AND role = 'student'");
$stmt->bind_param('i', $id);
$stmt->execute();
flash($stmt->affected_rows ? 'success' : 'error', $stmt->affected_rows ? 'Student record deleted.' : 'Record not found.');
$stmt->close();
redirect('students.php');
