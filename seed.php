<?php
$cfg = require __DIR__ . '/config.php';
require __DIR__ . '/lib/Db.php';

$db = new Db($cfg);
$pdo = $db->pdo();

$courses = [
    'Workplace Safety','Data Privacy','Accessibility','Advanced Excel',
    'Project Management','Agile Fundamentals','Cybersecurity','Communication',
    'Time Management','First Aid','Customer Service','Conflict Resolution'
];

$pdo->exec("DELETE FROM enrollments; DELETE FROM users; DELETE FROM courses;");

$insUser = $pdo->prepare("INSERT INTO users(first_name, surname) VALUES(?,?)");
for ($i=0;$i<50;$i++) {
    $insUser->execute(["User{$i}", "Test"]);
}

$insCourse = $pdo->prepare("INSERT INTO courses(description) VALUES(?)");
foreach ($courses as $c) $insCourse->execute([$c]);

$statuses = ['not started','in progress','completed'];
$insEn = $pdo->prepare("INSERT IGNORE INTO enrollments(user_id, course_id, status) VALUES(?,?,?)");

for ($i=0;$i<200;$i++) {
    $u = rand(1,50);
    $c = rand(1,count($courses));
    $s = $statuses[array_rand($statuses)];
    $insEn->execute([$u,$c,$s]);
}
echo "Seeded successfully.\n";
