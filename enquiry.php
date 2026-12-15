<?php
$pageTitle = 'Enquiries';
require 'header.php';
require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (strlen($subject) < 3 || strlen($subject) > 150) $errors[] = 'Subject must be 3-150 characters.';
    if (strlen($message) < 10 || strlen($message) > 2000) $errors[] = 'Message must be 10-2000 characters.';
    if (!$errors) {
        $stmt = $db->prepare("INSERT INTO enquiries (student_id, subject, message) VALUES (?,?,?)");
        $stmt->bind_param('iss', $_SESSION['user_id'], $subject, $message);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Your enquiry has been submitted.');
        redirect('enquiry.php');
    }
}

if (is_admin()) {
    $list = $db->query("SELECT e.created_at, s.full_name, e.subject, e.message FROM enquiries e JOIN students s ON s.id = e.student_id ORDER BY e.created_at DESC");
} else {
    $stmt = $db->prepare("SELECT created_at, subject, message FROM enquiries WHERE student_id = ? ORDER BY created_at DESC");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $list = $stmt->get_result();
}
?>
<?php if (!is_admin()): ?>
<div class="form-box">
    <h2>Submit an Enquiry</h2>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Subject <input type="text" name="subject" required></label>
        <label>Message <textarea name="message" rows="5" required></textarea></label>
        <button class="btn" type="submit">Submit</button>
    </form>
</div>
<?php endif; ?>

<h2><?= is_admin() ? 'All Student Enquiries' : 'My Enquiries' ?></h2>
<div class="table-wrap">
<table>
    <thead><tr><th>Date</th><?php if (is_admin()): ?><th>Student</th><?php endif; ?><th>Subject</th><th>Message</th></tr></thead>
    <tbody>
    <?php if ($list->num_rows === 0): ?><tr><td colspan="4">No enquiries.</td></tr><?php endif; ?>
    <?php while ($r = $list->fetch_assoc()): ?>
        <tr>
            <td><?= e($r['created_at']) ?></td>
            <?php if (is_admin()): ?><td><?= e($r['full_name']) ?></td><?php endif; ?>
            <td><?= e($r['subject']) ?></td>
            <td><?= e($r['message']) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
