<!DOCTYPE html>
<html>
<head>
    <title>Employee System</title>
</head>
<body>

<h2>Add Employee</h2>

<form method="POST" action="insert.php">
    <input type="text" name="name" placeholder="Enter name" required><br><br>
    <input type="email" name="email" placeholder="Enter email" required><br><br>
    <input type="text" name="position" placeholder="Enter position" required><br><br>
    <input type="number" name="salary" placeholder="Enter salary" step="0.01" required><br><br>

    <button type="submit">Add Employee</button>
</form>

<br>
<a href="view.php">View Employees</a>

</body>
</html>