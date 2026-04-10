<?php
include 'config.php';

$result = mysqli_query($conn, "SELECT * FROM employees");
?>

<h2>Employees</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Position</th>
    <th>Salary</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['position']; ?></td>
    <td><?= $row['salary']; ?></td>
</tr>
<?php } ?>

</table>