<?php
// 1. Database Credentials
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = "root";     // Default XAMPP password is empty
$dbname = "crud_operation"; // CHANGE THIS to your database name

// 2. Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Select data from your table
$sql = "SELECT * FROM crud"; // CHANGE THIS to your table name
$result = $conn->query($sql);

echo "<h2>Data from my Database:</h2>";


//else {
  //  echo "0 results found in the table.";
//}

//$conn->close();
?>