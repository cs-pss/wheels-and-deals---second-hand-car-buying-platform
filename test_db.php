<?php
$conn = pg_connect("host=localhost dbname=car user=postgres password=root");

if ($conn) {
    echo "Database is connected!";
} else {
    echo "Database connection failed: " . pg_last_error();
}
?>
