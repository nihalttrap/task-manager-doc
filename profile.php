<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit;
}
include "db_connect.php";

$userid = $_SESSION['userid'];
$msg = "";
$errors = [];

$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
$max_size = 2 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_photo'])) {
    $file = $_FILES['profile_photo'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "File upload error. Please try again.";
    } else {
        if ($file['size'] > $max_size) {
            $errors[] = "File size exceeds 2MB limit.";
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, $allowed_types)) {
            $errors[] = "Invalid file type. Allowed types: JPG, JPEG, PNG, GIF.";
        }

        if (empty($errors)) {
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_name = 'uploads/profile_' . $userid . '_' . uniqid() . '.' . $extension;

            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }

            if (move_uploaded_file($file['tmp_name'], $new_name)) {
                $stmt = $conn->prepare("UPDATE users SET profile_photo=? WHERE id=?");
                $stmt->bind_param("si", $new_name, $userid);
                if ($stmt->execute()) {
                    $_SESSION['profile_photo'] = $new_name;
                    $msg = "Profile photo updated successfully!";
                } else {
                    $errors[] = "Database update failed: " . htmlspecialchars($stmt->error);
                }
                $stmt->close();
            } else {
                $errors[] = "Failed to move uploaded file.";
            }
        }
    }
}

$stmt = $conn->prepare("SELECT name, email, profile_photo, join_date FROM users WHERE id=?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$stmt->bind_result($name, $email, $profile_photo, $join_date);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile - Task Manager</title>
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
        <li class="nav-item"><a href="tasks.php" class="nav-link">Tasks</a></li>
        <li class="nav-item"><a href="profile.php" class="nav-link active">Profile</a></li>
        <li class="nav-item"><a href="logout.php" class="btn btn-danger btn-sm ms-lg-2">Logout</a></li>
        <li class="nav-item d-flex align-items-center ms-lg-3 mt-3 mt-lg-0">
          <?php if (!empty($_SESSION['profile_photo']) && file_exists($_SESSION['profile_photo'])): ?>
            <img src="<?= htmlspecialchars($_SESSION['profile_photo']) ?>"
                 style="width:40px;height:40px;border-radius:50%;border:2px solid #fff;object-fit:cover;">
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
  <?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $error) echo htmlspecialchars($error) . "<br>"; ?>
    </div>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-4 text-center">
      <?php if ($profile_photo && file_exists($profile_photo)): ?>
        <img src="<?= htmlspecialchars($profile_photo) ?>" class="img-fluid rounded-circle mb-3"
             style="max-width: 200px; border: 3px solid #0d6efd;">
      <?php else: ?>
        <img src="https://via.placeholder.com/150" class="img-fluid rounded-circle mb-3">
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" novalidate>
        <div class="mb-3">
          <label for="profile_photo" class="form-label">Upload New Profile Photo (Max 2MB)</label>
          <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Photo</button>
      </form>
    </div>

    <div class="col-md-8">
      <h3><?= htmlspecialchars($name) ?></h3>
      <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
      <p><strong>Account Created:</strong> <?= date("F d, Y h:i A", strtotime($join_date)) ?></p>
      <a href="tasks.php" class="btn btn-success mt-2">Back to Dashboard</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
