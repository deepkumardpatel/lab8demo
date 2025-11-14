<?php 
    $title = "Receive";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>

<h1 style="color:red;">Testing!!</h1>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create variables for user inputs
    $email       = $_POST['email']        ?? '';
    $address     = $_POST['Address']      ?? '';
    $city        = $_POST['City']         ?? '';
    $province    = $_POST['Province']     ?? '';
    $postal_code = $_POST['Postal_code']  ?? '';

    // Show them in one line like prof's slide
    echo "<p>"
        . htmlspecialchars($email) . " "
        . htmlspecialchars($address) . " "
        . htmlspecialchars($city) . " "
        . htmlspecialchars($province) . " "
        . htmlspecialchars($postal_code)
        . "</p>";

    // Escape for SQL
    $email_sql       = mysqli_real_escape_string($conn, $email);
    $address_sql     = mysqli_real_escape_string($conn, $address);
    $city_sql        = mysqli_real_escape_string($conn, $city);
    $province_sql    = mysqli_real_escape_string($conn, $province);
    $postal_code_sql = mysqli_real_escape_string($conn, $postal_code);

    // Insert query
    $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
            VALUES ('$email_sql', '$address_sql', '$city_sql', '$province_sql', '$postal_code_sql')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>Record added successfully!</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<?php require_once './includes/footer.php'; ?>
