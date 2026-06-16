<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
include 'db.php';
include 'header.php';

$res = mysqli_query($conn, "SELECT * FROM doctors ORDER BY id DESC");
?>

<div class="card">
  <div class="card-body">
    <h2>Doctors List</h2>
    <a class="btn btn-secondary mb-2" href="dashboard.php">Back</a>
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Email</th></tr></thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['specialty']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
