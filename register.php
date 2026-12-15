<?php
$pageTitle = 'Register';
require 'header.php';
if (is_logged_in()) redirect('dashboard.php');

$errors = [];
$old = ['reg_no' => '', 'full_name' => '', 'email' => '', 'phone' => '', 'programme_id' => '', 'year_of_study' => '1'];
$progs = $db->query("SELECT id, name FROM programmes ORDER BY name")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $_) $old[$k] = trim($_POST[$k] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!preg_match('/^[A-Za-z0-9\/\-]{4,30}$/', $old['reg_no'])) $errors[] = 'Registration number must be 4-30 letters, digits, / or -.';
    if (strlen($old['full_name']) < 3 || strlen($old['full_name']) > 100) $errors[] = 'Full name must be 3-100 characters.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+\- ]{7,20}$/', $old['phone'])) $errors[] = 'Enter a valid phone number.';
    if (!ctype_digit($old['programme_id'])) $errors[] = 'Select a programme.';
    if (!in_array($old['year_of_study'], ['1','2','3','4','5'], true)) $errors[] = 'Select a valid year of study.';

    // Password rules, one message each
    if (strlen($password) < 8)                $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $password)) $errors[] = 'Password must contain at least one letter.';
    if (!preg_match('/\d/', $password))       $errors[] = 'Password must contain at least one digit.';
    if ($password !== $confirm)               $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $db->prepare("SELECT id FROM students WHERE email = ? OR reg_no = ?");
        $stmt->bind_param('ss', $old['email'], $old['reg_no']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $errors[] = 'Email or registration number already registered.';
        $stmt->close();
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pid = (int)$old['programme_id']; $yr = (int)$old['year_of_study'];
        $stmt = $db->prepare("INSERT INTO students (reg_no, full_name, email, phone, programme_id, year_of_study, password_hash) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssiis', $old['reg_no'], $old['full_name'], $old['email'], $old['phone'], $pid, $yr, $hash);
        $stmt->execute();
        $stmt->close();
        flash('success', 'Registration successful. You can now log in.');
        redirect('login.php');
    }
}
?>
<div class="form-box">
    <h2>Student Registration</h2>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Registration Number
            <input type="text" name="reg_no" value="<?= e($old['reg_no']) ?>" required></label>
        <label>Full Name
            <input type="text" name="full_name" value="<?= e($old['full_name']) ?>" required></label>
        <label>Email
            <input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
        <label>Phone
            <input type="tel" name="phone" value="<?= e($old['phone']) ?>" required></label>
        <label>Programme
            <select name="programme_id" required>
                <option value="">-- Select --</option>
                <?php foreach ($progs as $p): ?>
                    <option value="<?= (int)$p['id'] ?>" <?= $old['programme_id'] == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
                <?php endforeach; ?>
            </select></label>
        <label>Year of Study
            <select name="year_of_study">
                <?php for ($y = 1; $y <= 5; $y++): ?>
                    <option value="<?= $y ?>" <?= $old['year_of_study'] == $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                <?php endfor; ?>
            </select></label>
        <label>Password
            <input type="password" name="password" id="password" required minlength="8"
                   pattern="(?=.*[A-Za-z])(?=.*\d).{8,}"
                   title="At least 8 characters, with letters and digits"
                   autocomplete="new-password"></label>
        <label>Confirm Password
            <input type="password" name="confirm" id="confirm" required minlength="8"
                   autocomplete="new-password"></label>
        <label style="font-weight:normal">
            <input type="checkbox" style="width:auto" onclick="
                var p=document.getElementById('password'), c=document.getElementById('confirm');
                p.type = c.type = this.checked ? 'text' : 'password';">
            Show passwords</label>
        <button class="btn" type="submit">Register</button>
    </form>
</div>
<?php require 'footer.php'; ?>