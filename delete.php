<?php
require_once './includes/header.php';
require_once './db/conn.php';
?>

<div class="container mt-5">
  <h2 class="mb-4 text-center text-danger">Delete a Record</h2>

  <form method="post" action="">
    <div class="mb-3">
      <label for="client_id" class="form-label">Enter Client ID to Delete</label>
      <input type="number" class="form-control" id="client_id" name="client_id" required>
    </div>
    <button type="submit" name="delete" class="btn btn-danger w-100">Delete Record</button>
  </form>


  <div class="mt-3 text-center">
    <a href="index.php" class="btn btn-secondary">Back to Form</a>
  </div>
</div>

<?php
// When the form is submitted
if (isset($_POST['delete'])) {
    $id = $_POST['client_id'];


    $stmt = mysqli_prepare($conn, "DELETE FROM client_info WHERE client_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<script>alert('Record deleted successfully!');</script>";
        } else {
            echo "<script>alert('No record found with that Client ID.');</script>";
        }
    } else {
        echo "<script>alert('Error deleting record.');</script>";
    }

    mysqli_stmt_close($stmt);
}

require_once './includes/footer.php';
?>
