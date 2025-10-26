<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit;
}

include "db_connect.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: tasks.php');
    exit;
}

$userid = $_SESSION['userid'];
$taskId = (int)$_GET['id'];

$stmt = $conn->prepare("UPDATE tasks SET status='complete' WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $taskId, $userid);
$stmt->execute();
$stmt->close();

header('Location: tasks.php');
exit;