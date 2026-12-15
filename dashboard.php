<?php
$pageTitle = 'Dashboard';
require 'header.php';
require_login();

$stmt = $db->prepare("SELECT s.*, p.name AS programme FROM students s LEFT JOIN programmes p ON p.id = s.programme_id WHERE s.id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();
$stmt->close();

$totalStudents = is_admin() ? $db->query("SELECT COUNT(*) c FROM students WHERE role='student'")->fetch_assoc()['c'] : null;

$stmt = $db->prepare("SELECT subject, message, created_at FROM enquiries WHERE student_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$enq = $stmt->get_result();
?>
<h2>Welcome, <?= e($me['full_name']) ?></h2>

<?php if (is_admin()): ?>
<div class="cards">
    <div class="card stat"><span class="num"><?= (int)$totalStudents ?></span><br>Registered students</div>
    <div class="card stat"><a class="btn" href="students.php">Manage Records</a></div>
</div>
<?php endif; ?>

<h3>My Profile</h3>
<div class="table-wrap">
<table class="details">
    <tr><th>Registration No.</th><td><?= e($me['reg_no']) ?></td></tr>
    <tr><th>Full Name</th><td><?= e($me['full_name']) ?></td></tr>
    <tr><th>Email</th><td><?= e($me['email']) ?></td></tr>
    <tr><th>Phone</th><td><?= e($me['phone']) ?></td></tr>
    <tr><th>Programme</th><td><?= e($me['programme']) ?></td></tr>
    <tr><th>Year of Study</th><td>Year <?= (int)$me['year_of_study'] ?></td></tr>
    <tr><th>Role</th><td><?= e(ucfirst($me['role'])) ?></td></tr>
    <tr><th>Registered</th><td><?= e($me['created_at']) ?></td></tr>
</table>
</div>
<p><a class="btn" href="edit_student.php?id=<?= (int)$me['id'] ?>">Edit My Details</a>
   <a class="btn btn-outline" href="enquiry.php">Send Enquiry</a></p>

<h3>Recent Enquiries</h3>
<div class="table-wrap">
<table>
    <thead><tr><th>Date</th><th>Subject</th><th>Message</th></tr></thead>
    <tbody>
    <?php if ($enq->num_rows === 0): ?>
        <tr><td colspan="3">No enquiries yet.</td></tr>
    <?php endif; ?>
    <?php while ($r = $enq->fetch_assoc()): ?>
        <tr><td><?= e($r['created_at']) ?></td><td><?= e($r['subject']) ?></td><td><?= e($r['message']) ?></td></tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
