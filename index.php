<?php
require 'data.php';
require 'Student.php';
require 'SchoolClass.php';
require 'School.php';

$school = new School(DATA);

$selectedClass = isset($_GET['class']) ? $_GET['class'] : null;
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Osztálynapló - Ács Vanda</h2>
<nav>
    <a href="index.php">Teljes iskola</a>
    <?php foreach ($school->getClasses() as $class): ?>
        <a href="?class=<?= $class->getName(); ?>">
            <?= $class->getName(); ?>
        </a>
    <?php endforeach; ?>
</nav>
<div>
<?php
if ($selectedClass) {
    $classes = [$school->getClass($selectedClass)];
} else {
    $classes = $school->getClasses();
}

foreach ($classes as $class):
    if ($class == null) continue;
?>
    <h3><?= $class->getName(); ?></h3>

    <ul>
        <?php foreach ($class->getStudents() as $student): ?>
            <li>
                <b><?= $student->getFullName(); ?></b>
                (<?= $student->getGender() == 'male' ? 'fiú' : 'lány'; ?>)

                <ul>
                    <?php foreach ($student->getGrades() as $subject => $grades): ?>
                        <li>
                            <?= $subject ?>:
                            <?= count($grades) > 0 ? implode(', ', $grades) : 'nincs jegy'; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

<?php endforeach; ?>
</div>

</body>
</html>
