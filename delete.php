<?php
$title = "Delete Record";
require_once './includes/header.php';
require_once './db/conn.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $sql = "DELETE FROM client_info WHERE client_id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Record deleted successfully!</h2>";
    } else {
        echo "<h2>Error deleting record: " . mysqli_error($conn) . "</h2>";
    }
} else {
    echo "<h2>No ID provided.</h2>";
}
?>

<div class="mt-3">
    <a href="viewrecords.php" class="btn btn-primary">Back to Records</a>
</div>

<?php require_once './includes/footer.php'; ?>
