<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<h2>Attendance Records</h2>
<table border="1" cellpadding="5">
<tr>
    <th>Employee</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php
$result = $conn->query("
    SELECT a.*, e.name 
    FROM attendance a 
    JOIN employees e ON a.employee_id = e.id
    ORDER BY a.attendance_date DESC, e.name
");

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['attendance_date']}</td>
        <td>{$row['status']}</td>
    </tr>";
}
?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
