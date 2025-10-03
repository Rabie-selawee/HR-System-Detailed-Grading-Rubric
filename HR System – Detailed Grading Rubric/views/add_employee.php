<?php
include __DIR__ . '/../auth.php'; 
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
</head>
<body>
<h2>Add New Employee</h2>
<form action="../controllers/add_employee.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <label>Phone:</label>
    <input type="text" name="phone"><br>

    <label>Salary:</label>
    <input type="number" step="0.01" name="salary"><br>
    
    <label>Department:</label>
<select name="department_id">
    <option value="">--Select Department--</option>
    <?php
$depts = $conn->query("SELECT * FROM departments ORDER BY name");
while($d = $depts->fetch_assoc()){
    echo "<option value='{$d['id']}'>{$d['name']}</option>";
}
?>
</select><br>

    <button type="submit">Add Employee</button>
</form>
<a href="view_employees.php">Back to Employee List</a>
</body>
</html>
