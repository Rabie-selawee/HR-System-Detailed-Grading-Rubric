<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';
?>

<h2>Leave Requests</h2>
<table border="1" cellpadding="5">
<tr>
    <th>Employee</th>
    <th>Date</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$requests = $conn->query("
    SELECT l.*, e.name 
    FROM leaves l
    JOIN employees e ON l.employee_id = e.id
    ORDER BY l.leave_date DESC
");

while($row = $requests->fetch_assoc()){
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['leave_date']}</td>
        <td>{$row['reason']}</td>
        <td>{$row['status']}</td>
        <td>";

    if($row['status'] == 'Pending'){
        echo "<a href='../controllers/approve_leave.php?id={$row['id']}&action=approve'>Approve</a> | 
              <a href='../controllers/approve_leave.php?id={$row['id']}&action=reject'>Reject</a>";
    }

    echo "</td></tr>";
}
?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
