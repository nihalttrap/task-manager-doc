<?php
session_start();
if (isset($_SESSION['userid'])) {
    header("Location: tasks.php");
    exit;
}

include "db_connect.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (empty($name) || empty($email) || empty($password) || empty($cpassword)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($password !== $cpassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hashed_pw = password_hash($password, PASSWORD_BCRYPT);
        $join_date = date('Y-m-d H:i:s');

        try {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, join_date) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_pw, $join_date);
            $stmt->execute();
            $stmt->close();

            echo "<script>alert('Registration successful! Please login now.'); window.location='login.php';</script>";
            exit;

        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) { 
                echo "<script>
                  alert('Email already exists. Please use another email or login.');
                  window.location.href = 'register.php';
                </script>";
                exit;
            }
             else {
                die("Database error: " . $e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Task Manager</a>
  </div>
</nav>
<div class="container mt-5">
  <div class="row justify-content-center"><div class="col-md-6">
    <div class="card p-4 shadow">
      <h2 class="text-center mb-3">Register</h2>
      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
      <?php endif; ?>
      <form method="POST">
        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <input type="password" name="password" class="form-control mb-3" placeholder="Password">
        <input type="password" name="cpassword" class="form-control mb-3" placeholder="Confirm Password">
        <button class="btn btn-primary w-100">Register</button>
        <a href="login.php" class="btn btn-link w-100 mt-2">Already have an account?</a>
      </form>
    </div>
  </div></div>
</div>
</body>
</html>