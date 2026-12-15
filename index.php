<?php
$pageTitle = 'Home';
require 'header.php';
$progs = $db->query("SELECT name, duration_years FROM programmes ORDER BY name");
?>
<section class="hero">
    <h1>Welcome to the Department of Computer Science</h1>
    <p>We prepare students for careers in software engineering, data science and information systems through practical, industry-focused teaching.</p>
    <?php if (!is_logged_in()): ?>
        <a class="btn" href="register.php">Register Now</a>
        <a class="btn btn-outline" href="login.php">Student Login</a>
    <?php else: ?>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
    <?php endif; ?>
</section>

<section class="cards">
    <div class="card"><h3>About Us</h3><p>A vibrant department with experienced lecturers, modern computer laboratories and active research groups.</p></div>
    <div class="card"><h3>Our Mission</h3><p>To deliver quality education that produces skilled, ethical and innovative graduates.</p></div>
    <div class="card"><h3>Contact</h3><p>Email: info@department.example<br>Phone: +254 700 000 000<br>Office hours: Mon&ndash;Fri, 8am&ndash;5pm</p></div>
</section>

<h2>Academic Programmes</h2>
<div class="table-wrap">
<table>
    <thead><tr><th>#</th><th>Programme</th><th>Duration</th></tr></thead>
    <tbody>
    <?php $i = 1; while ($p = $progs->fetch_assoc()): ?>
        <tr><td><?= $i++ ?></td><td><?= e($p['name']) ?></td><td><?= (int)$p['duration_years'] ?> years</td></tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php require 'footer.php'; ?>
