<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employees List</title>
</head>
<body>
<h2>Employees</h2>
<a href="add_employee.php">Add New Employee</a>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Salary</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['salary']; ?></td>
        <td>
            <a href="edit_employee.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="../controllers/delete_employee.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
