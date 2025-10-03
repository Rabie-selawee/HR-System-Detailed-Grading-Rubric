<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<h2>Add New Department</h2>
<form action="../controllers/add_department.php" method="POST">
    <label>Department Name:</label>
    <input type="text" name="name" required><br>
    <button type="submit">Add Department</button>
</form>
<a href="view_departments.php">Back to Departments</a>
