<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
include 'header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = mysqli_real_escape_string($conn, $_POST['first_name'] ?? '');
    $last = mysqli_real_escape_string($conn, $_POST['last_name'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');

    $sql = "INSERT INTO patients (first_name, last_name, dob, gender, phone, email, address) VALUES ('$first', '$last', " . ($dob ? "'" . $dob . "'" : "NULL") . ", '$gender', '$phone', '$email', '$address')";
    if (mysqli_query($conn, $sql)) {
        $msg = 'Patient added successfully.';
    } else {
        $msg = 'Error: ' . mysqli_error($conn);
    }
}
?>

<div class="card">
  <div class="card-body">
    <h2>Add Patient</h2>
    <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-2"><label>First name</label><input class="form-control" name="first_name" required></div>
      <div class="mb-2"><label>Last name</label><input class="form-control" name="last_name" required></div>
      <div class="mb-2"><label>Date of birth</label><input type="date" class="form-control" name="dob"></div>
      <div class="mb-2"><label>Gender</label>
        <select class="form-control" name="gender">
          <option value="">Select</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>
      </div>
      <div class="mb-2"><label>Phone</label><input class="form-control" name="phone"></div>
      <div class="mb-2"><label>Email</label><input type="email" class="form-control" name="email"></div>
      <div class="mb-2"><label>Address</label><textarea class="form-control" name="address"></textarea></div>
      <button class="btn btn-primary" type="submit">Save</button>
      <a class="btn btn-secondary" href="dashboard.php">Back</a>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
