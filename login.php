<?php
session_start();
if (isset($_SESSION['userid'])) {
    header('Location: tasks.php');
    exit;
}
include "db_connect.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, name, password, profile_photo FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $name, $hashed_pw, $photo);
    if ($stmt->fetch() && password_verify($password, $hashed_pw)) {
        $_SESSION['userid'] = $id;
        $_SESSION['username'] = $name;
        $_SESSION['profile_photo'] = $photo;
        header('Location: tasks.php');
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary"><div class="container"><a class="navbar-brand" href="#">Task Manager</a></div></nav>
<div class="container mt-5">
<div class="row justify-content-center"><div class="col-md-6"><div class="card p-4 shadow">
<h3 class="text-center mb-3">Login</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button class="btn btn-success w-100">Login</button>
<a href="register.php" class="btn btn-link w-100 mt-2">Create new account</a>
</form>
</div></div></div></div>
</body>
</html>