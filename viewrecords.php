<?php 
    $title = "View Records";
    require_once './includes/header.php';
    require_once './db/conn.php';     	
?>

<h1 style="color:red; font-weight:bold;">Testing!!</h1>

<?php
// Fetch all records from database
$sql = "SELECT * FROM client_info";
$result = mysqli_query($conn, $sql);

// Check if any rows exist
if (mysqli_num_rows($result) > 0) {

    echo "<table class='table table-bordered table-striped mt-3'>
            <thead class='table-dark'>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Province</th>
                    <th>Postal Code</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>";
    
    while ($row = mysqli_fetch_assoc($result)) {

        $id = $row['client_id'];

        echo "<tr>
                <td>{$row['client_id']}</td>
                <td>{$row['email']}</td>
                <td>{$row['address']}</td>
                <td>{$row['city']}</td>
                <td>{$row['province']}</td>
                <td>{$row['postalcode']}</td>
                <td>
                    <a href='delete.php?id=$id'
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Delete this record?');\">
                        Delete
                    </a>
                </td>
              </tr>";
    }

    echo "</tbody></table>";
}
else {
    echo "<p>No Records Found!</p>";
}
?>

<?php require_once './includes/footer.php'; ?>
