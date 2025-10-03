<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$departments = $conn->query("SELECT * FROM departments ORDER BY id DESC");
?>

<h2>Departments</h2>
<a href="add_department.php">Add New Department</a>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Department Name</th>
    <th>Employees</th>
</tr>

<?php while($dept = $departments->fetch_assoc()) { 
    $dept_id = $dept['id'];
    $emps = $conn->query("SELECT name FROM employees WHERE department_id=$dept_id");
?>
<tr>
    <td><?php echo $dept['id']; ?></td>
    <td><?php echo $dept['name']; ?></td>
    <td>
        <?php
        while($emp = $emps->fetch_assoc()){
            echo $emp['name'] . "<br>";
        }
        ?>
    </td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
