<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit;
}
include "db_connect.php";

$userid = $_SESSION['userid'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    if (empty($title) || empty($due_date)) {
        $errors[] = "Title and Due Date are required.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $userid, $title, $description, $due_date);
        if ($stmt->execute()) {
            header("Location: tasks.php");
            exit;
        } else {
            $errors[] = "Failed to add task. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Task - Task Manager</title>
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
        <li class="nav-item"><a href="add_task.php" class="nav-link active">Add Task</a></li>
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
  <h3>Add New Task</h3>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $err) echo htmlspecialchars($err) . "<br>"; ?>
    </div>
  <?php endif; ?>

  <form method="POST" id="addTaskForm">
    <div class="mb-3">
      <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
      <input type="text" name="title" id="title" class="form-control"
             value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required />
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" id="description" class="form-control"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
      <input type="date" name="due_date" id="due_date" class="form-control"
             value="<?= htmlspecialchars($_POST['due_date'] ?? '') ?>" required />
    </div>

    <button type="submit" class="btn btn-primary">Add Task</button>
    <a href="tasks.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('addTaskForm').onsubmit = function(e) {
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
