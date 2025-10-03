<?php
include __DIR__ . '/../auth.php';
include '../config/db.php';

if(!isset($_GET['id'])) exit("No ID specified");

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if(!$employee) exit("Employee not found");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];
    $department_id = $_POST['department_id']; 

    $stmt = $conn->prepare("
        UPDATE employees 
        SET name=?, email=?, phone=?, salary=?, department_id=? 
        WHERE id=?
    ");
    $stmt->bind_param("sssiii", $name, $email, $phone, $salary, $department_id, $id);

    if($stmt->execute()){
        header("Location: view_employees.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
</head>
<body>
<h2>Edit Employee</h2>
<form method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $employee['name']; ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $employee['email']; ?>" required><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $employee['phone']; ?>"><br>

    <label>Salary:</label>
    <input type="number" step="0.01" name="salary" value="<?php echo $employee['salary']; ?>"><br>

<label>Department:</label>
<select name="department_id">
    <option value="">--Select Department--</option>
    <?php
    $depts = $conn->query("SELECT * FROM departments ORDER BY name");
    while($d = $depts->fetch_assoc()){
        $selected = ($employee['department_id']==$d['id']) ? "selected" : "";
        echo "<option value='{$d['id']}' $selected>{$d['name']}</option>";
    }
    ?>
</select><br>


    <button type="submit">Update Employee</button>
</form>
<a href="view_employees.php">Back to Employee List</a>
</body>
</html>
