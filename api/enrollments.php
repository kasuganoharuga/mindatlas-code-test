<?php
require_once __DIR__ . '/../lib/Db.php';
require_once __DIR__ . '/../lib/Response.php';

$cfg = require __DIR__ . '/../config.php';
$db = new Db($cfg);
$pdo = $db->pdo();

$page = max(1,(int)($_GET['page']??1));
$size = min(100, max(1,(int)($_GET['pageSize']??20)));
$offset = ($page-1)*$size;

$sql = "SELECT e.id, CONCAT(u.first_name,' ',u.surname) as user_name,
               c.description as course, e.status, e.created_at
        FROM enrollments e
        JOIN users u ON e.user_id=u.id
        JOIN courses c ON e.course_id=c.id
        ORDER BY e.id DESC
        LIMIT :lim OFFSET :off";

$stmt=$pdo->prepare($sql);
$stmt->bindValue(':lim',$size,PDO::PARAM_INT);
$stmt->bindValue(':off',$offset,PDO::PARAM_INT);
$stmt->execute();

$data=$stmt->fetchAll();
$total=(int)$pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();

Response::json([
    'page'=>$page,
    'pageSize'=>$size,
    'total'=>$total,
    'rows'=>$data
]);
