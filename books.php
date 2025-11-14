<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2 class="mb-4">📖 Manage Books</h2>

  <form method="POST" class="row g-2 mb-4">
    <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
    <div class="col-md-3"><input type="text" name="author" class="form-control" placeholder="Author" required></div>
    <div class="col-md-2"><input type="number" name="year" class="form-control" placeholder="Year"></div>
    <div class="col-md-2"><input type="text" name="isbn" class="form-control" placeholder="ISBN"></div>
    <div class="col-md-2"><button class="btn btn-success w-100" name="add">Add</button></div>
  </form>

  <?php
  if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO books (title, author, year, isbn) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $_POST['title'], $_POST['author'], $_POST['year'], $_POST['isbn']);
    $stmt->execute();
    echo "<div class='alert alert-success'>Book Added Successfully!</div>";
  }

  if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM books WHERE id=$id");
    echo "<div class='alert alert-danger'>Book Deleted!</div>";
  }

  $result = $conn->query("SELECT * FROM books");
  ?>

  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Title</th><th>Author</th><th>Year</th><th>ISBN</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['title'] ?></td>
          <td><?= $row['author'] ?></td>
          <td><?= $row['year'] ?></td>
          <td><?= $row['isbn'] ?></td>
          <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
