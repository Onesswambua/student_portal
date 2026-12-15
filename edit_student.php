<?php
$pageTitle = 'Edit Student';
require 'header.php';
require_login();

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('Invalid student ID.'); }
// Authorisation: admins may edit anyone; students only themselves
if (!is_admin() && $id !== (int)$_SESSION['user_id']) { http_response_code(403); die('Access denied.'); }

$stmt = $db->prepare("SELECT id, reg_no, full_name, email, phone, programme_id, year_of_study FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$s) { http_response_code(404); die('Student not found.'); }

$progs = $db->query("SELECT id, name FROM programmes ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pid   = $_POST['programme_id'] ?? '';
    $yr    = $_POST['year_of_study'] ?? '';
    $newpw = $_POST['password'] ?? '';

    if (strlen($name) < 3 || strlen($name) > 100) $errors[] = 'Full name must be 3-100 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+\- ]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';
    if (!ctype_digit((string)$pid)) $errors[] = 'Select a programme.';
    if (!in_array($yr, ['1','2','3','4','5'], true)) $errors[] = 'Select a valid year.';
    if ($newpw !== '' && (strlen($newpw) < 8 || !preg_match('/[A-Za-z]/', $newpw) || !preg_match('/\d/', $newpw))) $errors[] = 'New password must be 8+ characters with letters and digits.';

    if (!$errors) {
        $stmt = $db->prepare("SELECT id FROM students WHERE email = ? AND id <> ?");
        $stmt->bind_param('si', $email, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows) $errors[] = 'That email is used by another account.';
        $stmt->close();
    }

    if (!$errors) {
        $pidI = (int)$pid; $yrI = (int)$yr;
        if ($newpw !== '') {
            $hash = password_hash($newpw, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE students SET full_name=?, email=?, phone=?, programme_id=?, year_of_study=?, password_hash=? WHERE id=?");
            $stmt->bind_param('sssiisi', $name, $email, $phone, $pidI, $yrI, $hash, $id);
        } else {
            $stmt = $db->prepare("UPDATE students SET full_name=?, email=?, phone=?, programme_id=?, year_of_study=? WHERE id=?");
            $stmt->bind_param('sssiii', $name, $email, $phone, $pidI, $yrI, $id);
        }
        $stmt->execute();
        $stmt->close();
        if ($id === (int)$_SESSION['user_id']) $_SESSION['name'] = $name;
        flash('success', 'Student information updated.');
        redirect(is_admin() ? 'students.php' : 'dashboard.php');
    }
    $s = array_merge($s, ['full_name' => $name, 'email' => $email, 'phone' => $phone, 'programme_id' => $pid, 'year_of_study' => $yr]);
}
?>
<div class="form-box">
    <h2>Update Student Information</h2>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
        <label>Registration Number <input type="text" value="<?= e($s['reg_no']) ?>" disabled></label>
        <label>Full Name <input type="text" name="full_name" value="<?= e($s['full_name']) ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= e($s['email']) ?>" required></label>
        <label>Phone <input type="tel" name="phone" value="<?= e($s['phone']) ?>" required></label>
        <label>Programme
            <select name="programme_id">
                <?php foreach ($progs as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $s['programme_id'] == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Year of Study
            <select name="year_of_study">
                <?php for ($y = 1; $y <= 5; $y++): ?>
                    <option value="<?= $y ?>" <?= $s['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                <?php endfor; ?>
            </select></label>
        <label>New Password <small>(leave blank to keep current)</small>
            <input type="password" name="password" autocomplete="new-password"></label>
        <button class="btn" type="submit">Save Changes</button>
        <a class="btn btn-outline" href="<?= is_admin() ? 'students.php' : 'dashboard.php' ?>">Cancel</a>
    </form>
</div>
<?php require 'footer.php'; ?>
