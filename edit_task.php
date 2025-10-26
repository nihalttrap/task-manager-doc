<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit;
}

require_once "db_connect.php";

$userid = $_SESSION['userid'];
$errors = [];


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: tasks.php');
    exit;
}
$taskId = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT title, description, due_date FROM tasks WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $taskId, $userid);
$stmt->execute();
$stmt->bind_result($title, $description, $due_date);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: tasks.php');
    exit;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    if (empty($title) || empty($due_date)) {
        $errors[] = "Title and Due Date are required.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, due_date=? WHERE id=? AND user_id=?");
        $stmt->bind_param("sssii", $title, $description, $due_date, $taskId, $userid);
        if ($stmt->execute()) {
            header('Location: tasks.php');
            exit;
        } else {
            $errors[] = "Failed to update task. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Task - Task Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a href="tasks.php" class="navbar-brand">Task Manager</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
      aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
        <li class="nav-item"><a href="tasks.php" class="nav-link">Tasks</a></li>
        <li class="nav-item"><a href="edit_task.php?id=<?= $taskId ?>" class="nav-link active">Edit Task</a></li>
        <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
        <li class="nav-item"><a href="logout.php" class="btn btn-danger btn-sm ms-lg-2">Logout</a></li>
        <li class="nav-item d-flex align-items-center ms-lg-3 mt-3 mt-lg-0">
          <?php if (!empty($_SESSION['profile_photo']) && file_exists($_SESSION['profile_photo'])): ?>
            <img src="<?= htmlspecialchars($_SESSION['profile_photo']) ?>"
                 style="width:40px;height:40px;border-radius:50%;border:2px solid white;object-fit:cover;">
          <?php else: ?>
            <img src="https://via.placeholder.com/40" class="rounded-circle" alt="User">
          <?php endif; ?>
          <span class="text-white ms-2"><?= htmlspecialchars($_SESSION['username']) ?></span>
        </li>
      </ul>
    </div>
  </div>
</nav>


<div class="container mt-4">
  <h3>Edit Task</h3>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $err) echo htmlspecialchars($err) . "<br>"; ?>
    </div>
  <?php endif; ?>

  <form method="POST" id="editTaskForm">
    <div class="mb-3">
      <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
      <input type="text" name="title" id="title" class="form-control" required value="<?= htmlspecialchars($title) ?>" />
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" id="description" class="form-control"><?= htmlspecialchars($description) ?></textarea>
    </div>
    <div class="mb-3">
      <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
      <input type="date" name="due_date" id="due_date" class="form-control" required value="<?= htmlspecialchars($due_date) ?>" />
    </div>
    <button type="submit" class="btn btn-primary">Update Task</button>
    <a href="tasks.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('editTaskForm').onsubmit = function(e) {
  const title = document.getElementById('title').value.trim();
  const dueDate = document.getElementById('due_date').value;
  if (title === '' || dueDate === '') {
    alert('Please fill all required fields.');
    e.preventDefault();
  }
};
</script>
</body>
</html>
