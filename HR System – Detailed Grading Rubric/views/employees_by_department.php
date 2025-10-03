<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<h2>Employees by Department</h2>

<?php
$departments = $conn->query("SELECT * FROM departments ORDER BY name");
while($dept = $departments->fetch_assoc()){
    echo "<h3>Department: {$dept['name']}</h3>";
    
    $emps = $conn->query("SELECT * FROM employees WHERE department_id={$dept['id']} ORDER BY name");
    if($emps->num_rows > 0){
        echo "<ul>";
        while($emp = $emps->fetch_assoc()){
            echo "<li>{$emp['name']} (Email: {$emp['email']}, Phone: {$emp['phone']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No employees in this department.</p>";
    }
}
?>

<a href="dashboard.php">Back to Dashboard</a>
