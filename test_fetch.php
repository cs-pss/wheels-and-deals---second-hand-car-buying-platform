<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
define("DB_HOST", "localhost");
define("DB_NAME", "car");
define("DB_USER", "postgres");
define("DB_PASS", "root");

// Connect to PostgreSQL
$conn = pg_connect("host=" . DB_HOST . " dbname=" . DB_NAME . " user=" . DB_USER . " password=" . DB_PASS);

// Check if connection was successful
if (!$conn) {
    die("Connection failed: " . pg_last_error());
} else {
    echo "✅ Database connected successfully!<br>";
}

// SQL query to fetch data from the car_purchases table
$query = "SELECT * FROM car_purchases";
$result = pg_query($conn, $query);

// Check if query execution was successful
if (!$result) {
    die("❌ Query failed: " . pg_last_error());
} else {
    echo "✅ Query executed successfully!<br>";
}

// Display fetched data
echo "<h3>Car Purchases List:</h3>";
while ($row = pg_fetch_assoc($result)) {
    echo "📌 Name: " . htmlspecialchars($row['name']) . " | Email: " . htmlspecialchars($row['email']) . " | Car: " . htmlspecialchars($row['car_name']) . "<br>";
}

// Close the connection
pg_close($conn);
?>
