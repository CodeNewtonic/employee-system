<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$position = $_POST['position'];
$salary = $_POST['salary'];

$sql = "INSERT INTO employees (name, email, position, salary)
        VALUES ('$name', '$email', '$position', '$salary')";

if (mysqli_query($conn, $sql)) {
    echo "Employee added successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>