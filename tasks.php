<?php
session_start();
if(!isset($_SESSION['userid'])){ header('Location: login.php'); exit;}
include "db_connect.php";
$uid=$_SESSION['userid'];
$res=$conn->query("SELECT * FROM tasks WHERE user_id=$uid ORDER BY due_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Task Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <li class="nav-item">
          <a href="tasks.php" class="nav-link active">Tasks</a>
        </li>
        <li class="nav-item">
          <a href="profile.php" class="nav-link">Profile</a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="btn btn-danger btn-sm ms-lg-2">Logout</a>
        </li>
        
        <li class="nav-item d-flex align-items-center ms-lg-3 mt-3 mt-lg-0">
          <?php if (!empty($_SESSION['profile_photo']) && file_exists($_SESSION['profile_photo'])): ?>
            <img src="<?= htmlspecialchars($_SESSION['profile_photo']) ?>" alt="User"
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
  <h3>Your Tasks</h3>
  <a href="add_task.php" class="btn btn-primary mb-3">Add Task</a>

  <table class="table table-striped table-bordered align-middle">
    <thead class="table-primary">
      <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Due Date</th>
        <th>Status</th>
        <th class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if($res->num_rows>0): while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
        <td><?= htmlspecialchars($r['due_date']) ?></td>
        <td>
          <?= $r['status']=='complete'
              ? '<span class="badge bg-success">Completed</span>'
              : '<span class="badge bg-warning text-dark">Pending</span>' ?>
        </td>
        <td class="text-center">
          <div class="d-flex justify-content-center gap-2">
            <?php if($r['status']=='pending'): ?>
              <a href="complete_task.php?id=<?= $r['id'] ?>" class="btn btn-success btn-sm">Complete</a>
            <?php endif; ?>
            <a href="edit_task.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete_task.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this task?');" class="btn btn-danger btn-sm">Delete</a>
          </div>
        </td>
      </tr>
      <?php endwhile; else: ?>
      <tr>
        <td colspan="5" class="text-center text-muted">No tasks added yet!</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
