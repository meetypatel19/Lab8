<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';

$sql = "SELECT * FROM client_info";
$result = mysqli_query($conn, $sql);

echo '<div class="container mt-4">';
echo '<h2 class="mb-4">Client Records</h2>';

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        echo "<table class='table table-striped table-bordered'>";
        echo "<thead class='table-dark'><tr>
                <th>Client ID</th>
                <th>Email</th>
                <th>Address</th>
                <th>City</th>
                <th>Province</th>
                <th>Postal Code</th>
              </tr></thead><tbody>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row["client_id"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["address"] . "</td>";
            echo "<td>" . $row["city"] . "</td>";
            echo "<td>" . $row["province"] . "</td>";
            echo "<td>" . $row["postalcode"] . "</td>";
            echo "</tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No records found.</p>";
    }
} else {
    echo "<p>Error executing query: " . mysqli_error($conn) . "</p>";
}

echo '<div class="mt-4 text-center">';
echo '<a href="index.php" class="btn btn-secondary">Go Back to Form</a>';
echo '</div>';

echo '</div>';

require_once './includes/footer.php';
?>
