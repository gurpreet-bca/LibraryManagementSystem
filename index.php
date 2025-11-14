<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>📚 Library Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">📚 Library Management</a>
    <div>
      <a href="books.php" class="btn btn-outline-light me-2">Books</a>
      <a href="students.php" class="btn btn-outline-light me-2">Students</a>
      <a href="issue.php" class="btn btn-outline-light">Issue Book</a>
    </div>
  </div>
</nav>

<div class="container text-center">
  <h2 class="fw-bold mb-4">Welcome to the Library Dashboard</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow border-0">
        <div class="card-body">
          <i class="fa-solid fa-book fa-3x text-success mb-3"></i>
          <h5>Total Books</h5>
          <h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as count FROM books");
            echo $result->fetch_assoc()['count'];
            ?>
          </h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow border-0">
        <div class="card-body">
          <i class="fa-solid fa-user-graduate fa-3x text-primary mb-3"></i>
          <h5>Total Students</h5>
          <h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as count FROM students");
            echo $result->fetch_assoc()['count'];
            ?>
          </h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow border-0">
        <div class="card-body">
          <i class="fa-solid fa-hand-holding fa-3x text-warning mb-3"></i>
          <h5>Books Issued</h5>
          <h3>
            <?php
            $result = $conn->query("SELECT COUNT(*) as count FROM issued_books");
            echo $result->fetch_assoc()['count'];
            ?>
          </h3>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
