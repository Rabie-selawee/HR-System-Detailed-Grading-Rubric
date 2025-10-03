<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

$month = date('m');
$year = date('Y');

if(isset($_GET['month'])){
    $monthYear = $_GET['month']; 
    list($year, $month) = explode('-', $monthYear);
}
?>

<h2>Monthly Attendance Report</h2>

<form method="GET">
    <label>Select Month:</label>
    <input type="month" name="month" value="<?php echo "$year-$month"; ?>">
    <button type="submit">Filter</button>
</form>

<?php
$departments = $conn->query("SELECT * FROM departments ORDER BY name");

while($dept = $departments->fetch_assoc()){
    echo "<h3>Department: {$dept['name']}</h3>";

    $emps = $conn->query("SELECT * FROM employees WHERE department_id={$dept['id']} ORDER BY name");

    echo "<table border='1' cellpadding='5'>
    <tr>
        <th>Employee</th>
        <th>Present Days</th>
        <th>Absent Days</th>
    </tr>";

    while($emp = $emps->fetch_assoc()){
        $emp_id = $emp['id'];

        $present = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE employee_id=$emp_id AND status='Present' AND MONTH(attendance_date)=$month AND YEAR(attendance_date)=$year")->fetch_assoc()['cnt'];
        $absent = $conn->query("SELECT COUNT(*) AS cnt FROM attendance WHERE employee_id=$emp_id AND status='Absent' AND MONTH(attendance_date)=$month AND YEAR(attendance_date)=$year")->fetch_assoc()['cnt'];

        echo "<tr>
            <td>{$emp['name']}</td>
            <td>$present</td>
            <td>$absent</td>
        </tr>";
    }

    echo "</table><br>";
}
?>

<a href="dashboard.php">Back to Dashboard</a>
