<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include 'db.php';
include 'header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $desc = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);

    $sql = "INSERT INTO services (name, description, price) VALUES ('$name', '$desc', '$price')";
    if (mysqli_query($conn, $sql)) { $msg = 'Service added.'; } else { $msg = 'Error: ' . mysqli_error($conn); }
}
?>

<div class="card">
  <div class="card-body">
    <h2>Add Service</h2>
    <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-2"><label>Name</label><input class="form-control" name="name" required></div>
      <div class="mb-2"><label>Description</label><textarea class="form-control" name="description"></textarea></div>
      <div class="mb-2"><label>Price</label><input class="form-control" name="price" type="number" step="0.01"></div>
      <button class="btn btn-primary" type="submit">Save</button>
      <a class="btn btn-secondary" href="dashboard.php">Back</a>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
