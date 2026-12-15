<?php
$pageTitle = 'Student Records';
require 'header.php';
require_admin();

$q = trim($_GET['q'] ?? '');
$prog = $_GET['programme'] ?? '';
$progs = $db->query("SELECT id, name FROM programmes ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$sql = "SELECT s.id, s.reg_no, s.full_name, s.email, s.phone, s.year_of_study, p.name AS programme
        FROM students s LEFT JOIN programmes p ON p.id = s.programme_id WHERE s.role = 'student'";
$types = ''; $params = [];
if ($q !== '') {
    $sql .= " AND (s.full_name LIKE ? OR s.reg_no LIKE ? OR s.email LIKE ?)";
    $like = "%$q%";
    $types .= 'sss'; array_push($params, $like, $like, $like);
}
if ($prog !== '' && ctype_digit($prog)) {
    $sql .= " AND s.programme_id = ?";
    $types .= 'i'; $params[] = (int)$prog;
}
$sql .= " ORDER BY s.full_name";

$stmt = $db->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$rows = $stmt->get_result();
?>
<h2>Student Records</h2>

<form method="get" class="search-bar">
    <input type="text" name="q" placeholder="Search name, reg. no. or email" value="<?= e($q) ?>">
    <select name="programme">
        <option value="">All programmes</option>
        <?php foreach ($progs as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= $prog == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Search</button>
    <a class="btn btn-outline" href="students.php">Reset</a>
</form>

<p class="muted"><?= (int)$rows->num_rows ?> record(s) found.</p>
<div class="table-wrap">
<table>
    <thead>
        <tr><th>#</th><th>Reg. No.</th><th>Name</th><th>Email</th><th>Phone</th><th>Programme</th><th>Year</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if ($rows->num_rows === 0): ?>
        <tr><td colspan="8">No matching records.</td></tr>
    <?php endif; ?>
    <?php $i = 1; while ($r = $rows->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= e($r['reg_no']) ?></td>
            <td><?= e($r['full_name']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e($r['phone']) ?></td>
            <td><?= e($r['programme']) ?></td>
            <td><?= (int)$r['year_of_study'] ?></td>
            <td class="actions">
                <a class="btn btn-sm" href="edit_student.php?id=<?= (int)$r['id'] ?>">Edit</a>
                <form method="post" action="delete_student.php" onsubmit="return confirm('Delete this student record permanently?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
