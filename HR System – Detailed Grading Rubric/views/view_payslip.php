<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<h2>Employee Payslips</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Employee</th>
    <th>Month</th>
    <th>Basic Salary</th>
    <th>Generated On</th>
</tr>

<?php
$result = $conn->query("
    SELECT p.*, e.name 
    FROM payslips p
    JOIN employees e ON p.employee_id = e.id
    ORDER BY p.generated_on DESC
");

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['month']}</td>
            <td>{$row['basic_salary']}</td>
            <td>{$row['generated_on']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No payslips found!</td></tr>";
}
?>
</table>

<a href="dashboard.php">Back to Dashboard</a>
